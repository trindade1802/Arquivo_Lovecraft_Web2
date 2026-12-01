<?php

declare(strict_types=1);

function icone(string $nome): string
{
    return '<svg class="icone" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><use href="vendor/lucide.svg#' . escapar($nome) . '"></use></svg>';
}

function cabecalho(
    string $titulo,
    string $descricao,
    string $pagina,
    bool $publica = true,
    string $imagem = 'img/lovecraft.jpg',
    string $tipo = 'website'
): void {
    $flash = $_SESSION['flash'] ?? '';
    unset($_SESSION['flash']);
    $arquivoPagina = basename((string) parse_url($pagina, PHP_URL_PATH));
    parse_str((string) parse_url($pagina, PHP_URL_QUERY), $parametrosPagina);
    $secao = $arquivoPagina === 'index.php' ? ($parametrosPagina['p'] ?? 'inicio') : str_replace('.php', '', $arquivoPagina);
    $navegacao = [
        'inicio' => ['Início', 'index.php'],
        'obras' => ['Obras', 'index.php?p=obras'],
        'colecoes' => ['Coleções', 'index.php?p=colecoes'],
        'criaturas' => ['Bestiário', 'index.php?p=criaturas'],
        'influencia' => ['Influência', 'index.php?p=influencia'],
    ];
    $ativo = $secao === 'detalhe' ? 'obras' : $secao;
    ?>
<!DOCTYPE html>
<html lang="pt-BR" prefix="og: https://ogp.me/ns#">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= escapar($titulo) ?> | Arquivo Lovecraft</title>
  <meta name="description" content="<?= escapar($descricao) ?>">
  <?php if ($publica): ?>
  <meta name="plagiarism" content="Projeto acadêmico. Consulte os créditos e a política de plágio.">
  <meta property="og:title" content="<?= escapar($titulo) ?> | Arquivo Lovecraft">
  <meta property="og:description" content="<?= escapar($descricao) ?>">
  <meta property="og:type" content="<?= escapar($tipo) ?>">
  <meta property="og:image" content="<?= escapar(urlAbsoluta($imagem)) ?>">
  <meta property="og:url" content="<?= escapar(urlAbsoluta($pagina)) ?>">
  <meta property="og:locale" content="pt_BR">
  <?php else: ?>
  <meta name="robots" content="noindex">
  <?php endif; ?>
  <meta name="theme-color" content="#101b1b">
  <link rel="preload" href="vendor/cormorant-garamond-latin-600-normal.woff2" as="font" type="font/woff2" crossorigin>
  <link rel="stylesheet" href="css/arquivo.css">
  <script src="js/interface.js" defer></script>
</head>
<body class="pagina-<?= escapar(is_string($secao) ? $secao : 'inicio') ?>">
<a class="pular-conteudo" href="#conteudo">Pular para o conteúdo</a>
<header id="topo" class="cabecalho-site" tabindex="-1">
  <div class="faixa-editorial"><span>Literatura &amp; horror cósmico</span><span>Providence · Arkham · Além</span></div>
  <div class="barra-navegacao">
  <h1 class="marca"><a href="index.php"><span class="marca-selo"><?= icone('orbit') ?></span><span>Arquivo <strong>Lovecraft</strong><small>Cartografias do desconhecido</small></span></a></h1>
  <button class="menu-toggle secundario" type="button" aria-expanded="false" aria-controls="navegacao-site" aria-label="Abrir menu de navegação" hidden><?= icone('menu') ?><span>Menu</span></button>
  <nav id="navegacao-site" class="navegacao-site" aria-label="Navegação principal">
    <ul>
      <?php foreach ($navegacao as $chave => [$rotulo, $endereco]): ?>
      <li><a href="<?= escapar($endereco) ?>" <?= $ativo === $chave ? 'aria-current="page"' : '' ?>><?= escapar($rotulo) ?></a></li>
      <?php endforeach; ?>
      <?php if (usuarioId() === null): ?>
      <li class="nav-conta"><a href="conta.php?modo=login" <?= $secao === 'conta' ? 'aria-current="page"' : '' ?>><?= icone('user-round') ?> Área do leitor</a></li>
      <?php else: ?>
      <li><a href="lista.php" <?= $secao === 'lista' ? 'aria-current="page"' : '' ?>>Minhas listas</a></li>
      <li class="nav-conta"><a href="conta.php" <?= $secao === 'conta' ? 'aria-current="page"' : '' ?>><?= icone('user-round') ?> Minha conta</a></li>
      <?php if ($_SESSION['papel'] === 'admin'): ?>
      <li><a href="painel.php">Painel</a></li>
      <?php endif; ?>
      <?php endif; ?>
    </ul>
  </nav>
  </div>
</header>
<main id="conteudo" tabindex="-1">
  <?php if ($secao !== 'inicio'): ?>
  <nav class="trilha" aria-label="Localização"><a href="index.php"><?= icone('house') ?> Início</a><span aria-hidden="true">/</span><span><?= escapar($titulo) ?></span></nav>
  <?php endif; ?>
  <?php if ($flash !== ''): ?>
  <p class="mensagem" role="status"><?= escapar($flash) ?></p>
  <?php endif; ?>
    <?php
}

function rodape(): void
{
    ?>
</main>
<footer class="rodape-site">
  <div class="rodape-grade">
    <div><a class="rodape-marca" href="index.php"><?= icone('orbit') ?> Arquivo Lovecraft</a><p>Um convite à literatura que habita<br>as fronteiras do que conhecemos.</p></div>
    <nav aria-label="Explorar o arquivo"><h2>Explorar</h2><a href="index.php?p=obras">Catálogo de obras</a><a href="index.php?p=colecoes">Coleções de leitura</a><a href="index.php?p=criaturas">Deuses e criaturas</a></nav>
    <nav aria-label="Sobre o arquivo"><h2>O arquivo</h2><a href="index.php?p=influencia">Influência cultural</a><a href="index.php?p=contato">Fale conosco</a><a href="index.php?p=termos">Termos, privacidade e plágio</a></nav>
    <div class="rodape-selo" aria-hidden="true"><?= icone('orbit') ?><span>O desconhecido<br>nos aguarda.</span></div>
  </div>
  <div class="rodape-creditos"><span>Projeto acadêmico · Desenvolvimento Web 2</span><span>Entre a literatura e o inexplicável.</span></div>
</footer>
<button type="button" id="voltar-topo" class="voltar-topo" aria-label="Voltar ao topo da página" title="Voltar ao topo" hidden>
  <?= icone('arrow-up') ?>
  <span>Topo</span>
</button>
<script src="js/voltar-topo.js" defer></script>
</body>
</html>
    <?php
}

function cardsObras(array $obras): void
{
    if ($obras === []) {
        echo '<p>Nenhuma obra encontrada.</p>';
        return;
    }
    ?>
    <div class="grade">
      <?php foreach ($obras as $obra): ?>
      <article class="cartao">
        <a href="detalhe.php?id=<?= escapar($obra['id']) ?>">
          <div class="cartao-capa"><img loading="lazy" src="<?= escapar(arte($obra['imagem'])) ?>" alt=""><span class="cartao-categoria"><?= escapar($obra['categoria']) ?></span></div>
          <strong><?= escapar($obra['titulo']) ?></strong>
        </a>
        <p>H.P. Lovecraft <span>· <?= escapar($obra['ano']) ?></span></p>
      </article>
      <?php endforeach; ?>
    </div>
    <?php
}
