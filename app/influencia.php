<?php

declare(strict_types=1);
$grupos = require __DIR__ . '/dados_influencia.php';
$total = array_sum(array_map(static fn(array $grupo): int => count($grupo['itens']), $grupos));
?>
<section class="influencia-abertura">
  <div><p class="sobretitulo">Ecos que atravessam o tempo</p><h2>O desconhecido<br>não termina<br><em>na última página.</em></h2><p class="intro-pagina">Do cinema aos mundos jogáveis, das novas vozes da literatura às histórias contadas em grupo: explore <?= $total ?> encontros com o legado de Lovecraft.</p></div>
  <figure><img src="img/influencia/color-out-of-space.webp" width="960" height="720" alt="Material de divulgação de Color Out of Space"><figcaption>Color Out of Space · ACE Pictures</figcaption></figure>
</section>
<nav class="influencia-indice" aria-label="Explorar influência por mídia"><ul>
<?php foreach ($grupos as $chave => $grupo): ?><li><a href="#influencia-<?= escapar($chave) ?>"><?= escapar($grupo['titulo']) ?><span><?= count($grupo['itens']) ?> exemplos</span></a></li><?php endforeach; ?>
</ul></nav>
<aside class="influencia-nota"><strong>Nem toda conexão é uma adaptação.</strong><p>Os selos indicam como cada exemplo dialoga com Lovecraft. “Aproximação” e “afinidade” representam uma leitura editorial de temas e atmosfera; não afirmam, por si só, uma inspiração declarada pelos criadores.</p></aside>
<?php foreach ($grupos as $chave => $grupo): ?>
<section class="influencia-grupo" id="influencia-<?= escapar($chave) ?>">
  <div class="cabecalho-secao"><div><p class="sobretitulo">O legado em outras linguagens</p><h3><?= escapar($grupo['titulo']) ?></h3></div></div><p class="intro-pagina"><?= escapar($grupo['introducao']) ?></p>
  <div class="influencia-grade">
  <?php foreach ($grupo['itens'] as [$slug, $titulo, $meta, $relacao, $texto, $fonte, $credito, $capa]): ?>
    <article class="influencia-card">
      <figure class="influencia-imagem <?= $capa ? 'imagem-capa' : '' ?>"><img src="img/influencia/<?= escapar($slug) ?>.webp" loading="lazy" decoding="async" alt="<?= escapar($credito . ': ' . $titulo) ?>"><figcaption><?= escapar($credito) ?></figcaption></figure>
      <div class="influencia-conteudo"><span class="etiqueta"><?= escapar($relacao) ?></span><h4><?= escapar($titulo) ?></h4><p class="influencia-meta"><?= escapar($meta) ?></p><p><?= escapar($texto) ?></p><a href="<?= escapar($fonte) ?>" target="_blank" rel="noopener noreferrer" aria-label="Referência de <?= escapar($titulo) ?> (nova aba)">Consultar referência</a></div>
    </article>
  <?php endforeach; ?>
  </div>
</section>
<?php endforeach; ?>
<section class="influencia-creditos"><p class="sobretitulo">Continue a investigação</p><h3>Volte às histórias que abriram essas portas.</h3><p>As leituras do arquivo ajudam a reconhecer motivos, diferenças e reinvenções nas outras mídias.</p><p class="acoes"><a class="botao" href="index.php?p=obras"><?= icone('book-open') ?> Explorar as obras</a><a class="botao secundario" href="index.php?p=colecoes">Escolher uma coleção</a></p><details><summary>Sobre imagens e referências</summary><p>As imagens de divulgação, capas e cenas são apresentadas para identificação e comentário das obras e pertencem aos titulares indicados em cada card. As gravuras de Providence e The Call of Ktulu são interpretações temáticas do arquivo. As referências levam a editoras, produtoras, criadores ou páginas de divulgação. Para correções de crédito ou pedidos de remoção, utilize o <a href="index.php?p=contato">formulário de contato</a>.</p></details></section>
