<?php

declare(strict_types=1);

require __DIR__ . '/../app/inicio.php';
require __DIR__ . '/../app/layout.php';

$paginas = [
    'inicio' => ['H.P. Lovecraft', 'Conheça o autor e explore o catálogo de horror cósmico.'],
    'obras' => ['Catálogo de obras', 'Contos, novelas e fragmentos de H.P. Lovecraft.'],
    'colecoes' => ['Coleções', 'Seleções de obras de horror cósmico para orientar suas leituras.'],
    'criaturas' => ['Deuses e criaturas', 'Explore 26 deuses, criaturas e presenças de Lovecraft, com descrições, lugares e referências para leitura.'],
    'influencia' => ['Influência cultural', 'O legado de Lovecraft em filmes, séries, jogos e literatura.'],
    'termos' => ['Termos, privacidade e plágio', 'Regras de uso, dados pessoais e créditos do projeto.'],
    'contato' => ['Fale conosco', 'Envie uma mensagem para a equipe do Arquivo Lovecraft.'],
];

$pagina = array_key_exists('p', $_GET) ? entrada($_GET, 'p') : 'inicio';
if (!isset($paginas[$pagina])) {
    acao('publico.pagina_inexistente');
    http_response_code(404);
    cabecalho('Página não encontrada', 'A página solicitada não foi encontrada.', 'index.php', false);
    echo '<p><a href="index.php">Voltar ao início</a></p>';
    rodape();
    exit;
}

acao('publico.' . $pagina);
$erro = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($pagina !== 'contato') {
        http_response_code(405);
        header('Allow: GET, HEAD');
        exit;
    }

    acao('contato.enviar');
    validarFormulario();
    $nome = texto($_POST, 'nome');
    $email = texto($_POST, 'email');
    $mensagem = texto($_POST, 'mensagem');

    if (tamanho($nome) < 2 || tamanho($nome) > 100 || strlen($email) > 254 ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) || tamanho($mensagem) < 10 || tamanho($mensagem) > 2000) {
        http_response_code(422);
        resultado('validacao_invalida');
        $erro = 'Informe nome, e-mail válido e uma mensagem de 10 a 2.000 caracteres.';
    } elseif (!limitarSessao('contato', 30)) {
        http_response_code(429);
        resultado('limite_de_envio');
        $erro = 'Aguarde um pouco antes de enviar outra mensagem.';
    } elseif (!enviarEmail(config('CONTACT_TO'), 'Contato do Arquivo Lovecraft', "Nome: {$nome}\nE-mail: {$email}\n\n{$mensagem}", $email)) {
        http_response_code(503);
        resultado('email_indisponivel');
        $erro = 'O envio de e-mail está indisponível. Tente novamente mais tarde.';
    } else {
        enviarFlash('Sua mensagem foi enviada.');
        redirecionar('index.php?p=contato');
    }
}

[$titulo, $descricao] = $paginas[$pagina];
$obras = [];
if ($pagina === 'obras') {
    $categorias = consultar('SELECT id, nome FROM categorias ORDER BY nome')->fetchAll();
    $categoria = idValido($_GET['categoria'] ?? null);
    $sql = 'SELECT o.*, c.nome AS categoria FROM obras o JOIN categorias c ON c.id = o.categoria_id';
    $obras = $categoria === null
        ? consultar($sql . ' ORDER BY o.titulo')->fetchAll()
        : consultar($sql . ' WHERE c.id = ? ORDER BY o.titulo', [$categoria])->fetchAll();
}

if ($pagina === 'colecoes') {
    $colecoes = consultar('SELECT id, nome, descricao FROM colecoes ORDER BY nome')->fetchAll();
    $porColecao = [];
    $vinculos = consultar(
        'SELECT co.colecao_id, o.*, c.nome AS categoria FROM colecao_obras co
         JOIN obras o ON o.id = co.obra_id JOIN categorias c ON c.id = o.categoria_id ORDER BY o.titulo'
    );
    foreach ($vinculos as $obra) {
        $porColecao[$obra['colecao_id']][] = $obra;
    }
}

cabecalho($titulo, $descricao, $pagina === 'inicio' ? 'index.php' : 'index.php?p=' . $pagina);
switch ($pagina):
    case 'inicio':
        require __DIR__ . '/../app/inicio_publico.php';
        break;
    case 'obras':
        ?>
<section>
  <p class="sobretitulo">Literatura nas fronteiras da razão</p>
  <h2>Catálogo de obras</h2>
  <p class="intro-pagina">Entre documentos esquecidos, cidades antigas e sonhos impossíveis, encontre sua próxima leitura.</p>
  <form method="get" class="acoes filtro-catalogo">
    <input type="hidden" name="p" value="obras">
    <label for="categoria">Categoria</label>
    <select name="categoria" id="categoria">
      <option value="">Todas</option>
      <?php foreach ($categorias as $item): ?>
      <option value="<?= escapar($item['id']) ?>" <?= (int) $item['id'] === $categoria ? 'selected' : '' ?>><?= escapar($item['nome']) ?></option>
      <?php endforeach; ?>
    </select>
    <button>Filtrar</button>
    <span class="contagem"><?= count($obras) ?> obra(s) no acervo</span>
  </form>
  <?php cardsObras($obras); ?>
</section>
<?php
        break;
    case 'colecoes':
        ?>
<section>
  <p class="sobretitulo">Percursos pelo desconhecido</p>
  <h2>Uma leitura leva a outra.</h2>
  <p>Encontre sua próxima leitura por tema, atmosfera ou tipo de descoberta. Uma mesma obra pode fazer parte de diferentes percursos.</p>
  <?php if ($colecoes): ?>
  <nav aria-label="Explorar coleções" class="indice-colecoes">
    <p><strong><?= count($colecoes) ?> coleções para explorar</strong></p>
    <ul>
      <?php foreach ($colecoes as $colecao): ?>
      <li><a href="#colecao-<?= escapar($colecao['id']) ?>"><?= escapar($colecao['nome']) ?> <span>(<?= count($porColecao[$colecao['id']] ?? []) ?> obras)</span></a></li>
      <?php endforeach; ?>
    </ul>
  </nav>
  <?php endif; ?>
  <?php if (!$colecoes): ?><p>Nenhuma coleção cadastrada.</p><?php endif; ?>
  <?php foreach ($colecoes as $colecao): ?>
  <article class="grupo" id="colecao-<?= escapar($colecao['id']) ?>">
    <h3><?= escapar($colecao['nome']) ?> <small>(<?= count($porColecao[$colecao['id']] ?? []) ?> obras)</small></h3>
    <p><?= escapar($colecao['descricao']) ?></p>
    <?php cardsObras($porColecao[$colecao['id']] ?? []); ?>
  </article>
  <?php endforeach; ?>
</section>
<?php
        break;
    case 'criaturas':
        require __DIR__ . '/../app/criaturas.php';
        break;
    case 'influencia':
        require __DIR__ . '/../app/influencia.php';
        break;
    case 'termos':
        ?>
<section>
  <h2>Termos de serviço, privacidade e política de plágio</h2>
  <h3>Uso do site</h3>
  <p>O Arquivo Lovecraft é um projeto acadêmico para consultar obras e manter listas de leitura. Use a conta somente em seu nome e envie apenas fotos que você tenha autorização para usar.</p>
  <h3>Dados da conta</h3>
  <p>O cadastro guarda nome, e-mail, senha em forma de hash e o momento do aceite dos termos. A foto é opcional e fica em arquivo privado. Guardamos suas listas e registramos horário, ação, resultado e, quando houver, ID da conta nos logs de operação. A recuperação usa um link temporário enviado ao seu e-mail.</p>
  <p>O formulário de contato encaminha nome, e-mail e mensagem à equipe do projeto. Você pode trocar sua foto na conta, excluir suas listas e solicitar acesso, correção ou exclusão dos dados da conta pelo <a href="index.php?p=contato">Fale conosco</a>. Ao solicitar uma sugestão com IA, o serviço recebe apenas dados bibliográficos da obra.</p>
  <h3>Política de plágio e créditos</h3>
  <p>Cite autor e fonte ao reutilizar materiais. O catálogo identifica H.P. Lovecraft como autor das obras. Títulos, fotos, capas e mídia reaproveitados do projeto de Web 1 pertencem aos respectivos titulares. Consulte também a <a href="https://www.hplovecraft.com/writings/fiction/">bibliografia de Lovecraft</a> e as referências na página de <a href="index.php?p=influencia">influência cultural</a>. A equipe recebe pedidos de correção de créditos ou remoção pelo formulário de contato.</p>
</section>
<?php
        break;
    case 'contato':
        ?>
<section>
  <h2>Fale conosco</h2>
  <?php if ($erro !== ''): ?><p class="erro" role="alert"><?= escapar($erro) ?></p><?php endif; ?>
  <form method="post" class="campos">
    <?= campoCsrf() ?>
    <label>Nome <input name="nome" autocomplete="name" required minlength="2" maxlength="100" value="<?= escapar(entrada($_POST, 'nome')) ?>"></label>
    <label>E-mail <input name="email" type="email" autocomplete="email" required maxlength="254" value="<?= escapar(entrada($_POST, 'email')) ?>"></label>
    <label>Mensagem <textarea name="mensagem" required minlength="10" maxlength="2000" rows="5"><?= escapar(entrada($_POST, 'mensagem')) ?></textarea></label>
    <button>Enviar mensagem</button>
  </form>
</section>
<?php
        break;
endswitch;

rodape();
