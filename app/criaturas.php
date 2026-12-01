<?php

declare(strict_types=1);

$gruposCriaturas = require __DIR__ . '/dados_criaturas.php';
$totalCriaturas = array_sum(array_map(static fn(array $grupo): int => count($grupo['verbetes']), $gruposCriaturas));
$obrasPorTitulo = [];
foreach (consultar('SELECT id, titulo FROM obras') as $item) {
    $obrasPorTitulo[$item['titulo']] = $item['id'];
}
?>
<section class="bestiario" id="bestiario">
  <p class="bestiario-sobretitulo">Arquivo de seres e presenças</p>
  <h2>Deuses e criaturas do horror cósmico</h2>
  <p class="bestiario-abertura">Sob o oceano, nas ruínas de uma cidade polar ou além dos caminhos dos sonhos: conheça as presenças que tornam o universo de H.P. Lovecraft tão inquietante.</p>
  <p>Explore <?= $totalCriaturas ?> verbetes em quatro percursos, com características, lugares, contexto e indicações de leitura. As descrições revelam elementos dos enredos.</p>

  <nav class="bestiario-indice" aria-label="Percursos do bestiário">
    <ul>
      <?php foreach ($gruposCriaturas as $chave => $grupo): ?>
      <li><a href="#grupo-<?= escapar($chave) ?>"><?= escapar($grupo['titulo']) ?> <span><?= count($grupo['verbetes']) ?> verbetes</span></a></li>
      <?php endforeach; ?>
    </ul>
  </nav>

  <aside class="bestiario-nota" aria-labelledby="como-ler-bestiario">
    <h3 id="como-ler-bestiario">Como ler este arquivo</h3>
    <p>Os grupos abaixo organizam a navegação; não representam uma hierarquia definitiva de poder. Uma entidade cultuada, uma civilização extraterrestre e um animal dos sonhos podem cumprir papéis muito diferentes nas histórias.</p>
    <p>Os verbetes partem dos textos de Lovecraft e indicam suas referências. Termos e títulos podem variar entre traduções. Cada link de referência abre o texto original em inglês; quando a obra está no nosso catálogo, há também um atalho para seus detalhes.</p>
  </aside>

  <form class="bestiario-filtros" role="search" hidden>
    <div>
      <label for="busca-criatura">Buscar no bestiário</label>
      <input type="search" id="busca-criatura" placeholder="Nome, lugar ou tema: Cthulhu, sonhos, Antártida…" aria-controls="verbetes-criaturas" aria-describedby="resultado-criaturas">
    </div>
    <div>
      <label for="grupo-criatura">Tipo de presença</label>
      <select id="grupo-criatura" aria-controls="verbetes-criaturas">
        <option value="">Todos os percursos</option>
        <?php foreach ($gruposCriaturas as $chave => $grupo): ?>
        <option value="<?= escapar($chave) ?>"><?= escapar($grupo['titulo']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <button type="button" class="secundario" id="limpar-criaturas">Limpar filtros</button>
    <p id="resultado-criaturas" role="status" aria-live="polite"><?= $totalCriaturas ?> de <?= $totalCriaturas ?> verbetes</p>
  </form>

  <div id="verbetes-criaturas">
    <?php foreach ($gruposCriaturas as $chave => $grupo): ?>
    <div class="bestiario-grupo" id="grupo-<?= escapar($chave) ?>" data-grupo="<?= escapar($chave) ?>">
      <h3><?= escapar($grupo['titulo']) ?></h3>
      <p class="bestiario-introducao"><?= escapar($grupo['introducao']) ?></p>
      <div class="bestiario-grade">
        <?php foreach ($grupo['verbetes'] as [$slug, $nome, $epiteto, $local, $resumo, $contexto, $obra, $referencia, $imagem]): ?>
        <article class="criatura" id="criatura-<?= escapar($slug) ?>">
          <?php if ($imagem !== null): ?>
          <figure class="criatura-arte">
            <img loading="lazy" decoding="async" width="768" height="768" src="img/<?= escapar($imagem) ?>" alt="Representação artística de <?= escapar($nome) ?>">
            <figcaption>Representação artística</figcaption>
          </figure>
          <?php endif; ?>
          <div class="criatura-conteudo">
            <h4><a href="#criatura-<?= escapar($slug) ?>"><?= escapar($nome) ?></a></h4>
            <p class="criatura-epiteto"><?= escapar($epiteto) ?></p>
            <p><?= escapar($resumo) ?></p>
            <p><?= escapar($contexto) ?></p>
            <dl>
              <dt>Lugares e associações</dt><dd><?= escapar($local) ?></dd>
              <dt>Leitura de referência</dt><dd><?= escapar($obra) ?></dd>
            </dl>
            <p class="acoes criatura-links">
              <?php if (isset($obrasPorTitulo[$obra])): ?>
              <a class="botao secundario" href="detalhe.php?id=<?= escapar($obrasPorTitulo[$obra]) ?>">Ver obra no catálogo</a>
              <?php endif; ?>
              <a href="https://www.hplovecraft.com/writings/texts/fiction/<?= escapar($referencia) ?>.aspx" target="_blank" rel="noopener noreferrer" aria-label="Ler <?= escapar($obra) ?> em inglês, referência de <?= escapar($nome) ?> (nova aba)">Texto original ↗</a>
            </p>
          </div>
        </article>
        <?php endforeach; ?>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
  <p id="criaturas-vazio" class="bestiario-nota" hidden>Nenhum verbete corresponde à busca. Tente outro nome, lugar ou tema, ou limpe os filtros para explorar o arquivo completo.</p>

  <div class="bestiario-leituras">
    <h3>Escolha seu primeiro encontro</h3>
    <ul>
      <li><strong>Cultos e sinais nos sonhos:</strong> comece por <a href="#criatura-cthulhu">Cthulhu</a> e prossiga para <a href="#criatura-yog-sothoth">Yog-Sothoth</a>.</li>
      <li><strong>Ciência e civilizações perdidas:</strong> conheça os <a href="#criatura-antigos">Antigos</a>, os <a href="#criatura-mi-go">Mi-Go</a> e a <a href="#criatura-grande-raca">Grande Raça de Yith</a>.</li>
      <li><strong>Viagens por mundos oníricos:</strong> siga os <a href="#criatura-zoogs">zoogs</a> pela floresta e descubra as relações entre <a href="#criatura-guls">guls</a> e <a href="#criatura-night-gaunts">night-gaunts</a>.</li>
      <li><strong>O estranho invade o cotidiano:</strong> visite a fazenda de <a href="#criatura-cor">A Cor que Caiu do Espaço</a> e o quarto assombrado por <a href="#criatura-brown-jenkin">Brown Jenkin</a>.</li>
    </ul>
    <p class="acoes"><a class="botao" href="index.php?p=obras">Explorar as obras</a><a class="botao secundario" href="index.php?p=colecoes">Encontrar uma coleção</a><a href="#bestiario">Voltar ao início do bestiário ↑</a></p>
  </div>

  <div class="bestiario-perguntas">
    <h3>Para compreender as referências</h3>
    <details><summary>Todos esses seres são deuses?</summary><p>Não. O arquivo reúne entidades cultuadas, espécies inteligentes, animais dos sonhos e manifestações cuja natureza permanece incerta. Os Antigos, por exemplo, possuem uma história de construção e pesquisa; os shoggoths foram criados para executar tarefas.</p></details>
    <details><summary>Por que algumas descrições deixam perguntas em aberto?</summary><p>Muitos encontros chegam ao leitor por cartas, sonhos, depoimentos ou manuscritos incompletos. As descrições respeitam essas lacunas: a criatura de Dagon e a presença da Cor, por exemplo, não recebem uma explicação científica definitiva.</p></details>
    <details><summary>O fragmento Azathoth descreve a entidade?</summary><p>O texto do catálogo acompanha o desejo de um homem de ultrapassar a rotina e alcançar o desconhecido. A descrição da entidade aparece em outras narrativas, como A Busca Onírica por Kadath Desconhecida e Sonhos na Casa da Bruxa.</p></details>
    <details><summary>Onde posso conferir as informações?</summary><p>Cada verbete possui um link para sua leitura de referência no H. P. Lovecraft Archive. Consulte também o <a href="https://www.hplovecraft.com/writings/texts/" target="_blank" rel="noopener noreferrer">índice de textos originais em inglês (nova aba)</a>. As descrições deste arquivo são resumos editoriais em português.</p></details>
  </div>
</section>
<script src="js/criaturas.js" defer></script>
