(() => {
  const botao = document.getElementById('voltar-topo');
  const topo = document.getElementById('topo');
  if (!botao || !topo) return;

  function atualizarVisibilidade() {
    botao.hidden = window.scrollY < 320;
  }

  botao.addEventListener('click', () => {
    topo.focus({ preventScroll: true });
    window.scrollTo({
      top: 0,
      behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'instant' : 'smooth',
    });
  });

  window.addEventListener('scroll', atualizarVisibilidade, { passive: true });
  window.addEventListener('pageshow', atualizarVisibilidade);
  atualizarVisibilidade();
})();
