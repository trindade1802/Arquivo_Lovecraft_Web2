<?php

declare(strict_types=1);

$destaques = consultar('SELECT o.*, c.nome AS categoria FROM obras o JOIN categorias c ON c.id = o.categoria_id ORDER BY o.id LIMIT 4')->fetchAll();
$totalObras = (int) consultar('SELECT COUNT(*) FROM obras')->fetchColumn();
$totalColecoes = (int) consultar('SELECT COUNT(*) FROM colecoes')->fetchColumn();
?>
<section class="hero">
  <div class="hero-arte" aria-hidden="true"><img src="img/criaturas/cthulhu.webp" width="768" height="768" fetchpriority="high" alt=""></div>
  <div class="hero-texto">
    <p class="sobretitulo">Um acervo para explorar o inexplicável</p>
    <h2>Há coisas que <br>não deveriam ser <br><em>despertadas.</em></h2>
    <p class="introducao">Entre as brumas da Nova Inglaterra e os abismos do cosmos, descubra as histórias, os seres e o legado de H.P. Lovecraft.</p>
    <p class="acoes"><a class="botao" href="index.php?p=obras"><?= icone('book-open') ?> Explorar o acervo</a><a class="botao secundario" href="index.php?p=criaturas"><?= icone('eye') ?> Conhecer o bestiário</a></p>
  </div>
  <span class="hero-nota">R’lyeh · Uma cartografia do impossível</span>
</section>
<div class="fita-acervo"><span><?= icone('book-open') ?> <?= $totalObras ?> obras no catálogo</span><span><?= icone('library') ?> <?= $totalColecoes ?> coleções de leitura</span><span><?= icone('feather') ?> Um universo a descobrir</span></div>

<section class="secao-aberta">
  <div class="cabecalho-secao"><div><p class="sobretitulo">As portas do arquivo</p><h2>Por onde deseja começar?</h2></div><p class="intro-pagina">Cada descoberta abre um novo caminho.</p></div>
  <div class="portais">
    <a class="portal" href="index.php?p=obras"><img src="img/criaturas/antigos.webp" width="768" height="768" loading="lazy" alt=""><?= icone('book-open') ?><h3>As obras</h3><p>Contos, novelas e fragmentos que atravessam as fronteiras da razão.</p></a>
    <a class="portal" href="index.php?p=colecoes"><img src="img/criaturas/cor.webp" width="768" height="768" loading="lazy" alt=""><?= icone('library') ?><h3>As coleções</h3><p>Percursos temáticos para encontrar sua próxima leitura.</p></a>
    <a class="portal" href="index.php?p=criaturas"><img src="img/criaturas/yog-sothoth.webp" width="768" height="768" loading="lazy" alt=""><?= icone('orbit') ?><h3>O bestiário</h3><p>Entidades, civilizações e presenças além do mundo conhecido.</p></a>
  </div>
</section>

<section class="secao-aberta">
  <div class="cabecalho-secao"><div><p class="sobretitulo">Das estantes do arquivo</p><h2>Encontros com o desconhecido</h2></div><a href="index.php?p=obras">Ver todas as obras</a></div>
  <?php cardsObras($destaques); ?>
</section>

<section class="sobre-autor">
  <figure><img src="img/lovecraft2.jpg" width="400" height="500" loading="lazy" alt="Retrato de Howard Phillips Lovecraft"><figcaption>Howard Phillips Lovecraft · 1890–1937</figcaption></figure>
  <div><p class="sobretitulo">O homem por trás dos mitos</p><h2>Um olhar para além<br>da condição humana.</h2>
    <p>Nascido em Providence, H.P. Lovecraft construiu um universo em que a humanidade ocupa um lugar ínfimo diante do desconhecido. Sua ficção combina horror, fantasia e ciência em histórias de descobertas inquietantes.</p>
    <p>Na Nova Inglaterra de seus contos, cidades antigas, bibliotecas e paisagens isoladas escondem sinais de uma realidade muito anterior à nossa. O medo nasce tanto do encontro com uma criatura quanto daquilo que esse encontro revela.</p>
    <p>Conheça as narrativas, explore suas conexões e organize seus próprios percursos de leitura pelo arquivo.</p>
    <p class="assinatura">Providence, sonhos e outras imensidões.</p>
    <a href="index.php?p=influencia">Conhecer seu legado cultural</a>
  </div>
</section>

<section class="secao-video"><div><p class="sobretitulo">Uma pausa no arquivo</p><h2>Imagens do<br>inquietante.</h2><p>Assista ao vídeo do projeto e continue sua exploração pelo universo de Lovecraft.</p></div><video controls preload="none" poster="img/criaturas/cthulhu.webp"><source src="media/video_lovecraft.mp4" type="video/mp4">Seu navegador não suporta o elemento de vídeo.</video></section>
