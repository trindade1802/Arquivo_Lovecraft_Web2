<?php

declare(strict_types=1);

require __DIR__ . '/../app/inicio.php';
require __DIR__ . '/../app/layout.php';

acao('obras.detalhar');
$id = idValido($_GET['id'] ?? null);
$obra = $id === null ? false : consultar(
    'SELECT o.*, c.nome AS categoria FROM obras o JOIN categorias c ON c.id = o.categoria_id WHERE o.id = ?',
    [$id]
)->fetch();

if (!$obra) {
    http_response_code(404);
    cabecalho('Obra não encontrada', 'A obra solicitada não foi encontrada.', 'index.php?p=obras', false);
    echo '<p><a href="index.php?p=obras">Voltar ao catálogo</a></p>';
    rodape();
    exit;
}

$capa = arte($obra['imagem']);
cabecalho($obra['titulo'], $obra['sinopse'], 'detalhe.php?id=' . $id, true, $capa, 'book');
?>
<section class="detalhe">
  <div class="detalhe-capa"><img src="<?= escapar($capa) ?>" alt="Capa ou ilustração de <?= escapar($obra['titulo']) ?>"></div>
  <div>
    <p class="sobretitulo">Das estantes do arquivo</p>
    <div class="metadados"><span><?= escapar($obra['categoria']) ?></span><span><?= escapar($obra['ano']) ?></span><span>H.P. Lovecraft</span></div>
    <h2><?= escapar($obra['titulo']) ?></h2>
    <p class="sinopse"><?= escapar($obra['sinopse']) ?></p>
    <?php if (usuarioId() !== null): ?>
    <p class="acoes">
      <a class="botao" href="lista.php#/adicionar/<?= escapar($id) ?>"><?= icone('bookmark') ?> Adicionar à lista</a>
      <button class="secundario" id="sugestao" type="button" data-id="<?= escapar($id) ?>" data-csrf="<?= escapar(csrf()) ?>">Pedir sugestão de leitura à IA</button>
    </p>
    <p id="retorno-sugestao" role="status"></p>
    <script src="js/sugestao.js" defer></script>
    <?php else: ?>
    <p class="acoes"><a class="botao" href="conta.php?modo=login">Entrar para salvar a obra</a></p>
    <?php endif; ?>
    <p class="detalhe-rodape"><a href="index.php?p=obras"><?= icone('library') ?> Voltar ao catálogo</a></p>
  </div>
</section>
<?php rodape(); ?>
