(() => {
  const formulario = document.querySelector('[data-form-foto]');
  if (!formulario) return;
  const entrada = formulario.querySelector('input[type=file]');
  const previa = document.querySelector('[data-foto-previa]');
  const inicial = document.querySelector('[data-avatar-inicial]');
  const status = document.getElementById('foto-previa-status');
  const fotoOriginal = previa.getAttribute('src');
  let enderecoTemporario;

  function restaurar() {
    if (enderecoTemporario) URL.revokeObjectURL(enderecoTemporario);
    enderecoTemporario = undefined;
    if (fotoOriginal) previa.src = fotoOriginal;
    else previa.removeAttribute('src');
    previa.hidden = !fotoOriginal;
    inicial.hidden = Boolean(fotoOriginal);
  }

  entrada.addEventListener('change', () => {
    restaurar();
    status.textContent = '';
    const arquivo = entrada.files[0];
    if (!arquivo) return;
    if (!['image/jpeg', 'image/png', 'image/webp'].includes(arquivo.type) || arquivo.size > 2 * 1024 * 1024) {
      status.textContent = 'Escolha uma imagem JPG, PNG ou WebP de até 2 MB.';
      entrada.value = '';
      return;
    }
    enderecoTemporario = URL.createObjectURL(arquivo);
    previa.src = enderecoTemporario;
    previa.hidden = false;
    inicial.hidden = true;
    status.textContent = `Prévia de ${arquivo.name}. A alteração será aplicada ao clicar em “Salvar foto”.`;
  });
  previa.addEventListener('error', () => {
    if (!enderecoTemporario) return;
    restaurar();
    entrada.value = '';
    status.textContent = 'Não foi possível abrir a imagem. Escolha outro arquivo.';
  });
  window.addEventListener('pagehide', () => { if (enderecoTemporario) URL.revokeObjectURL(enderecoTemporario); });
})();
