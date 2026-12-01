(() => {
  const botao = document.querySelector('.menu-toggle');
  const menu = document.getElementById('navegacao-site');
  if (!botao || !menu) return;
  document.documentElement.classList.add('js');
  botao.hidden = false;
  function definirMenu(aberto) {
    menu.classList.toggle('aberto', aberto);
    botao.setAttribute('aria-expanded', String(aberto));
    botao.setAttribute('aria-label', aberto ? 'Fechar menu de navegação' : 'Abrir menu de navegação');
    botao.querySelector('use').setAttribute('href', `vendor/lucide.svg#${aberto ? 'x' : 'menu'}`);
  }
  botao.addEventListener('click', () => definirMenu(botao.getAttribute('aria-expanded') !== 'true'));
  menu.addEventListener('click', evento => { if (evento.target.closest('a')) definirMenu(false); });
  document.addEventListener('keydown', evento => {
    if (evento.key === 'Escape' && botao.getAttribute('aria-expanded') === 'true') {
      definirMenu(false);
      botao.focus();
    }
  });
  window.matchMedia('(min-width: 1101px)').addEventListener('change', () => definirMenu(false));
})();
