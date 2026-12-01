<?php

declare(strict_types=1);

require __DIR__ . '/../app/inicio.php';
require __DIR__ . '/../app/layout.php';

acao('painel.acessar');
exigirConta();
if (!administrador()) {
    http_response_code(403);
    resultado('acesso_negado');
    cabecalho('Painel', 'Área de administração.', 'painel.php', false);
    echo '<p>Esta área é reservada à administração.</p>';
    rodape();
    exit;
}

$grupos = [
    'categorias' => ['titulo' => 'Categorias', 'campos' => ['nome' => ['Nome', 80]]],
    'colecoes' => ['titulo' => 'Coleções', 'campos' => ['nome' => ['Nome', 100], 'descricao' => ['Descrição', 500]]],
    'obras' => ['titulo' => 'Obras', 'campos' => [
        'titulo' => ['Título', 150], 'sinopse' => ['Sinopse', 3000], 'ano' => ['Ano de publicação', 0],
        'categoria_id' => ['Categoria', 0], 'imagem' => ['Imagem de capa', 0],
    ]],
    'vinculos' => ['titulo' => 'Obras nas coleções', 'campos' => []],
];

$grupo = entrada($_GET, 'grupo') ?: 'categorias';
if (!isset($grupos[$grupo])) {
    acao('painel.pagina_inexistente');
    http_response_code(404);
    exit('Grupo não encontrado.');
}

acao('painel.' . $grupo . '.listar');
$pagina = 'painel.php?grupo=' . $grupo;
$editar = idValido($_GET['editar'] ?? null);
$campos = $grupos[$grupo]['campos'];
$categorias = $grupo === 'obras' ? consultar('SELECT id, nome FROM categorias ORDER BY nome')->fetchAll() : [];
$imagens = array_map('basename', glob(__DIR__ . '/img/capa_*.jpg'));
$dados = [];
$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $operacao = entrada($_POST, 'operacao');
    if (!in_array($operacao, ['salvar', 'excluir'], true)) {
        http_response_code(400);
        resultado('acao_invalida');
        exit('Operação inválida.');
    }

    acao('painel.' . $grupo . '.' . $operacao);
    validarFormulario();
    $editar = idValido($_POST['id'] ?? null);

    try {
        if ($grupo === 'vinculos') {
            $colecaoId = idValido($_POST['colecao_id'] ?? null);
            $obraId = idValido($_POST['obra_id'] ?? null);
            if ($colecaoId === null || $obraId === null) {
                throw new InvalidArgumentException('Selecione a coleção e a obra.');
            }

            if ($operacao === 'salvar') {
                consultar('INSERT INTO colecao_obras (colecao_id, obra_id) VALUES (?, ?)', [$colecaoId, $obraId]);
            } else {
                consultar('DELETE FROM colecao_obras WHERE colecao_id = ? AND obra_id = ?', [$colecaoId, $obraId]);
            }
        } elseif ($operacao === 'excluir') {
            if ($editar === null) {
                throw new InvalidArgumentException('Registro inválido.');
            }

            if (consultar("DELETE FROM {$grupo} WHERE id = ?", [$editar])->rowCount() === 0) {
                throw new InvalidArgumentException('Registro não encontrado.');
            }
        } else {
            foreach ($campos as $campo => [$rotulo, $limite]) {
                $dados[$campo] = texto($_POST, $campo);
            }

            foreach ($campos as $campo => [$rotulo, $limite]) {
                if ($limite > 0 && (tamanho($dados[$campo]) < 2 || tamanho($dados[$campo]) > $limite)) {
                    throw new InvalidArgumentException("Preencha o campo {$rotulo} com 2 a {$limite} caracteres.");
                }
            }

            if ($grupo === 'obras') {
                $ano = idValido($dados['ano']);
                $idsCategorias = array_map('intval', array_column($categorias, 'id'));
                if ($ano === null || $ano < 1800 || $ano > (int) date('Y') ||
                    !in_array(idValido($dados['categoria_id']), $idsCategorias, true) ||
                    ($dados['imagem'] !== '' && !in_array($dados['imagem'], $imagens, true))) {
                    throw new InvalidArgumentException('Confira ano, categoria e imagem da obra.');
                }

                $dados['imagem'] = $dados['imagem'] === '' ? null : $dados['imagem'];
            }

            // Tabela e colunas vêm exclusivamente do mapa de grupos acima.
            $colunas = array_keys($campos);
            $valores = array_values($dados);
            if (entrada($_POST, 'id') !== '') {
                if ($editar === null || !consultar("SELECT 1 FROM {$grupo} WHERE id = ?", [$editar])->fetchColumn()) {
                    throw new InvalidArgumentException('Registro não encontrado.');
                }

                $atribuicoes = implode(', ', array_map(fn ($campo) => $campo . ' = ?', $colunas));
                consultar("UPDATE {$grupo} SET {$atribuicoes} WHERE id = ?", [...$valores, $editar]);
            } else {
                $marcadores = implode(', ', array_fill(0, count($colunas), '?'));
                $nomes = implode(', ', $colunas);
                consultar("INSERT INTO {$grupo} ({$nomes}) VALUES ({$marcadores})", $valores);
            }
        }

        enviarFlash($operacao === 'excluir' ? 'Registro removido.' : 'Registro salvo.');
        redirecionar($pagina);
    } catch (InvalidArgumentException $e) {
        $erro = $e->getMessage();
    } catch (PDOException $e) {
        $erro = match ((int) ($e->errorInfo[1] ?? 0)) {
            1062 => 'Esse nome ou vínculo já existe.',
            1451 => 'Esse registro ainda é utilizado. Remova ou altere os vínculos antes de excluí-lo.',
            1452 => 'O registro escolhido não existe mais.',
            default => throw $e,
        };
    }
}

if ($erro !== '') {
    http_response_code(422);
    resultado('validacao_invalida');
}

if ($grupo === 'vinculos') {
    $colecoes = consultar('SELECT id, nome FROM colecoes ORDER BY nome')->fetchAll();
    $obras = consultar('SELECT id, titulo FROM obras ORDER BY titulo')->fetchAll();
    $registros = consultar(
        'SELECT co.*, c.nome, o.titulo FROM colecao_obras co JOIN colecoes c ON c.id = co.colecao_id
         JOIN obras o ON o.id = co.obra_id ORDER BY c.nome, o.titulo'
    )->fetchAll();
} else {
    $ordenar = $grupo === 'obras' ? 'titulo' : 'nome';
    $registros = consultar("SELECT * FROM {$grupo} ORDER BY {$ordenar}")->fetchAll();
    if ($editar !== null && $dados === []) {
        $dados = consultar("SELECT * FROM {$grupo} WHERE id = ?", [$editar])->fetch() ?: [];
        if (!$dados && $erro === '') {
            http_response_code(404);
            resultado('registro_inexistente');
            $erro = 'Registro não encontrado.';
        }
    }
}

$titulo = $grupos[$grupo]['titulo'];
cabecalho('Painel · ' . $titulo, 'Administração do catálogo.', $pagina, false);
?>
<section>
  <h2>Painel · <?= escapar($titulo) ?></h2>
  <nav aria-label="Seções do painel"><ul>
  <?php foreach ($grupos as $chave => $item): ?>
    <li><a href="painel.php?grupo=<?= escapar($chave) ?>" <?= $chave === $grupo ? 'aria-current="page"' : '' ?>><?= escapar($item['titulo']) ?></a></li>
  <?php endforeach; ?>
  </ul></nav>
  <?php if ($erro !== ''): ?><p class="erro" role="alert"><?= escapar($erro) ?></p><?php endif; ?>
  <form action="<?= escapar($pagina) ?>" method="post" class="campos">
    <?= campoCsrf() ?>
    <?php if ($grupo === 'vinculos'): ?>
      <label>Coleção <select name="colecao_id" required>
        <option value="">Selecione</option>
        <?php foreach ($colecoes as $colecao): ?>
        <option value="<?= escapar($colecao['id']) ?>"><?= escapar($colecao['nome']) ?></option>
        <?php endforeach; ?>
      </select></label>
      <label>Obra <select name="obra_id" required>
        <option value="">Selecione</option>
        <?php foreach ($obras as $obra): ?>
        <option value="<?= escapar($obra['id']) ?>"><?= escapar($obra['titulo']) ?></option>
        <?php endforeach; ?>
      </select></label>
    <?php else: ?>
      <input type="hidden" name="id" value="<?= escapar($editar) ?>">
      <?php foreach ($campos as $campo => [$rotulo, $limite]): ?>
      <label><?= escapar($rotulo) ?>
        <?php if ($campo === 'categoria_id'): ?>
        <select name="categoria_id" required>
          <option value="">Selecione</option>
          <?php foreach ($categorias as $categoria): ?>
          <option value="<?= escapar($categoria['id']) ?>" <?= (int) ($dados[$campo] ?? 0) === (int) $categoria['id'] ? 'selected' : '' ?>><?= escapar($categoria['nome']) ?></option>
          <?php endforeach; ?>
        </select>
        <?php elseif ($campo === 'imagem'): ?>
        <select name="imagem">
          <option value="">Imagem padrão</option>
          <?php foreach ($imagens as $imagem): ?>
          <option <?= ($dados[$campo] ?? '') === $imagem ? 'selected' : '' ?>><?= escapar($imagem) ?></option>
          <?php endforeach; ?>
        </select>
        <?php elseif ($campo === 'ano'): ?>
        <input name="ano" type="number" min="1800" max="<?= date('Y') ?>" required value="<?= escapar($dados[$campo] ?? '') ?>">
        <?php elseif ($campo === 'descricao' || $campo === 'sinopse'): ?>
        <textarea name="<?= escapar($campo) ?>" required minlength="2" maxlength="<?= escapar($limite) ?>" rows="4"><?= escapar($dados[$campo] ?? '') ?></textarea>
        <?php else: ?>
        <input name="<?= escapar($campo) ?>" required minlength="2" maxlength="<?= escapar($limite) ?>" value="<?= escapar($dados[$campo] ?? '') ?>">
        <?php endif; ?>
      </label>
      <?php endforeach; ?>
    <?php endif; ?>
    <div class="acoes">
      <button name="operacao" value="salvar"><?= $editar !== null ? 'Salvar edição' : ($grupo === 'vinculos' ? 'Vincular obra' : 'Cadastrar') ?></button>
      <?php if ($editar !== null): ?><a href="<?= escapar($pagina) ?>">Cancelar edição</a><?php endif; ?>
    </div>
  </form>
</section>
<section>
  <h2>Registros</h2>
  <?php if (!$registros): ?><p>Nenhum registro.</p><?php endif; ?>
  <?php foreach ($registros as $registro): ?>
  <div class="linha">
    <p><?= escapar($grupo === 'vinculos' ? $registro['nome'] . ' · ' . $registro['titulo'] : ($registro['nome'] ?? $registro['titulo'])) ?></p>
    <div class="acoes">
      <?php if ($grupo !== 'vinculos'): ?><a href="<?= escapar($pagina . '&editar=' . $registro['id']) ?>">Editar</a><?php endif; ?>
      <form action="<?= escapar($pagina) ?>" method="post" onsubmit="return confirm('Remover este registro?');">
        <?= campoCsrf() ?>
        <?php if ($grupo === 'vinculos'): ?>
        <input type="hidden" name="colecao_id" value="<?= escapar($registro['colecao_id']) ?>">
        <input type="hidden" name="obra_id" value="<?= escapar($registro['obra_id']) ?>">
        <?php else: ?>
        <input type="hidden" name="id" value="<?= escapar($registro['id']) ?>">
        <?php endif; ?>
        <button class="secundario" name="operacao" value="excluir">Remover</button>
      </form>
    </div>
  </div>
  <?php endforeach; ?>
</section>
<?php rodape(); ?>
