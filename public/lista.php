<?php

declare(strict_types=1);

require __DIR__ . '/../app/inicio.php';
require __DIR__ . '/../app/layout.php';

acao('listas.abrir');
exigirConta();
cabecalho('Minhas listas', 'Organize suas leituras.', 'lista.php', false);
?>
<section id="listas-app" tabindex="-1" data-csrf="<?= escapar(csrf()) ?>">
  <h2>Minhas listas</h2>
  <p>Carregando suas listas…</p>
  <noscript><p>Ative o JavaScript para gerenciar suas listas de leitura.</p></noscript>
</section>
<script src="js/listas.bundle.js" defer></script>
<?php rodape(); ?>
