const botao = document.querySelector('#sugestao');
const retorno = document.querySelector('#retorno-sugestao');

botao.addEventListener('click', async () => {
    botao.disabled = true;
    retorno.textContent = 'Consultando a IA…';

    try {
        const resposta = await fetch('api.php?acao=sugestao', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-Token': botao.dataset.csrf
            },
            body: JSON.stringify({ obra_id: Number(botao.dataset.id) })
        });
        const dados = await resposta.json();
        retorno.textContent = resposta.ok ? dados.sugestao : dados.erro;
    } catch {
        retorno.textContent = 'Não foi possível obter a sugestão. Tente novamente.';
    } finally {
        botao.disabled = false;
    }
});
