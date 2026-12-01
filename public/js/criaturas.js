(() => {
  const raiz = document.querySelector('.bestiario');
  if (!raiz) return;

  const formulario = raiz.querySelector('.bestiario-filtros');
  const busca = raiz.querySelector('#busca-criatura');
  const categoria = raiz.querySelector('#grupo-criatura');
  const status = raiz.querySelector('#resultado-criaturas');
  const vazio = raiz.querySelector('#criaturas-vazio');
  const grupos = [...raiz.querySelectorAll('[data-grupo]')];
  const normalizar = texto => texto.normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLocaleLowerCase('pt-BR');
  const verbetes = grupos.flatMap(grupo => [...grupo.querySelectorAll('.criatura')].map(elemento => ({
    elemento,
    grupo: grupo.dataset.grupo,
    texto: normalizar(elemento.textContent),
  })));

  function filtrar() {
    const termos = normalizar(busca.value).trim().split(/\s+/).filter(Boolean);
    let visiveis = 0;
    for (const verbete of verbetes) {
      const mostrar = (!categoria.value || categoria.value === verbete.grupo)
        && termos.every(termo => verbete.texto.includes(termo));
      verbete.elemento.hidden = !mostrar;
      if (mostrar) visiveis++;
    }
    for (const grupo of grupos) {
      grupo.hidden = ![...grupo.querySelectorAll('.criatura')].some(verbete => !verbete.hidden);
    }
    status.textContent = `${visiveis} de ${verbetes.length} verbetes`;
    vazio.hidden = visiveis > 0;
  }

  function limpar() {
    busca.value = '';
    categoria.value = '';
    filtrar();
  }

  // Um atalho sempre revela seu destino, mesmo quando a busca o ocultou.
  function revelarDestino() {
    const destino = document.getElementById(location.hash.slice(1));
    if (destino && raiz.contains(destino) && (destino.matches('.criatura, [data-grupo]'))) {
      limpar();
      destino.scrollIntoView({ block: 'start' });
    }
  }

  formulario.addEventListener('submit', evento => evento.preventDefault());
  busca.addEventListener('input', filtrar);
  categoria.addEventListener('change', filtrar);
  raiz.querySelector('#limpar-criaturas').addEventListener('click', () => {
    limpar();
    busca.focus();
  });
  raiz.addEventListener('click', evento => {
    const atalho = evento.target.closest('a[href^="#"]');
    if (atalho) limpar();
  });
  window.addEventListener('hashchange', revelarDestino);
  formulario.hidden = false;
  revelarDestino();
})();
