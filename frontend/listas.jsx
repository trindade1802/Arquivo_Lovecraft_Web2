import React, { useEffect, useRef, useState } from 'react';
import { createRoot } from 'react-dom/client';
import { HashRouter, Link, Route, Routes, useLocation } from 'react-router-dom';

import { criarPaginas } from './listas-interface.jsx';

const app = document.querySelector('#listas-app');

async function api(acao, { consulta = {}, dados, signal } = {}) {
    const parametros = new URLSearchParams({ acao, ...consulta });
    const opcoes = dados === undefined ? {} : {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': app.dataset.csrf },
        body: JSON.stringify(dados)
    };
    const resposta = await fetch(`api.php?${parametros}`, { ...opcoes, signal });
    if (resposta.status === 401) {
        window.location.assign('conta.php?modo=login');
        throw new Error('Entre na sua conta para continuar.');
    }

    const retorno = await resposta.json();
    if (!resposta.ok) throw new Error(retorno.erro ?? 'Não foi possível concluir a ação.');
    return retorno;
}

function useDados(acao, listaId) {
    const [dados, setDados] = useState(null);
    const [erro, setErro] = useState('');
    const [versao, setVersao] = useState(0);

    const ultimaConsulta = useRef(null);
    useEffect(() => {
        const chave = `${acao}:${listaId ?? ''}`;
        if (ultimaConsulta.current !== chave) { setDados(null); ultimaConsulta.current = chave; }
        const pedido = new AbortController();
        setErro('');
        api(acao, {
            consulta: listaId ? { lista_id: listaId } : {},
            signal: pedido.signal
        })
            .then(setDados)
            .catch(falha => {
                if (!pedido.signal.aborted) setErro(falha.message);
            });
        return () => pedido.abort();
    }, [acao, listaId, versao]);

    return { dados, erro, recarregar: () => setVersao(atual => atual + 1) };
}

function useOperacao() {
    const [erro, setErro] = useState('');
    const [ocupado, setOcupado] = useState(false);
    const [mensagem, setMensagem] = useState('');

    async function executar(funcao) {
        setErro('');
        setMensagem('');
        setOcupado(true);
        try {
            setMensagem(await funcao() ?? '');
        } catch (falha) {
            setErro(falha.message);
        } finally {
            setOcupado(false);
        }
    }

    return { erro, ocupado, mensagem, executar };
}

const { MinhasListas, DetalheLista, AdicionarAtalho } = criarPaginas({ api, useDados, useOperacao });

function FocoDaPagina() {
    const { pathname } = useLocation();
    useEffect(() => {
        app.scrollIntoView({ block: 'start', behavior: 'instant' });
        app.focus({ preventScroll: true });
    }, [pathname]);
    return null;
}

createRoot(app).render(
    <HashRouter future={{ v7_startTransition: true, v7_relativeSplatPath: true }}>
        <FocoDaPagina />
        <Routes>
            <Route path="/" element={<MinhasListas />} />
            <Route path="/listas/:listaId" element={<DetalheLista />} />
            <Route path="/adicionar/:obraId" element={<AdicionarAtalho />} />
            <Route path="*" element={<p>Página não encontrada. <Link to="/">Voltar às listas</Link></p>} />
        </Routes>
    </HashRouter>
);
