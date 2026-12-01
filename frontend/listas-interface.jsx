// Componentes da área do leitor; as requisições permanecem no cliente principal.
import React, { useState } from 'react';
import { Link, useNavigate, useParams } from 'react-router-dom';

export const estados = { quero_ler: 'Quero ler', lendo: 'Lendo', lido: 'Lido' };
const quantidade = (valor, singular, plural) => `${valor} ${Number(valor) === 1 ? singular : plural}`;
const capa = obra => /^[a-z0-9_-]+\.(?:jpg|jpeg|png|webp)$/i.test(obra.imagem ?? '') ? `img/${obra.imagem}` : 'img/lovecraft.jpg';
const Icone = ({ nome }) => <svg className="icone" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true"><use href={`vendor/lucide.svg#${nome}`} /></svg>;
const Vazio = ({ titulo, children }) => <div className="leitura-vazio"><Icone nome="book-open" /><h3>{titulo}</h3>{children}</div>;
const Progresso = ({ lidos, total }) => <div className="leitura-progresso"><div><span>Progresso de leitura</span><strong>{total ? Math.round(lidos / total * 100) : 0}%</strong></div><progress value={lidos} max={total || 1} aria-label={`${lidos} de ${total} itens lidos`} /></div>;
export const Avisos = ({ erro, mensagem }) => <>{erro && <p className="erro" role="alert">{erro}</p>}{mensagem && <p className="mensagem" role="status">{mensagem}</p>}</>;

export function criarPaginas({ api, useDados, useOperacao }) {
    function MinhasListas() {
        const { dados, erro } = useDados('listar');
        const operacao = useOperacao();
        const navegar = useNavigate();
        const [busca, setBusca] = useState('');
        const [criando, setCriando] = useState(false);
        const listas = dados?.listas ?? [];
        const filtradas = listas.filter(lista => lista.nome.toLocaleLowerCase('pt-BR').includes(busca.trim().toLocaleLowerCase('pt-BR')));
        async function criar(evento) {
            evento.preventDefault();
            const nome = new FormData(evento.currentTarget).get('nome');
            operacao.executar(async () => {
                const { id } = await api('criar', { dados: { nome } });
                navegar(`/listas/${id}`);
            });
        }
        return <>
            <div className="leitor-titulo"><div><p className="sobretitulo">Sua biblioteca particular</p><h2>Histórias para<br />cada descoberta.</h2><p className="intro-pagina">Reúna suas próximas leituras, acompanhe o progresso e retome de onde parou.</p></div><button onClick={() => setCriando(true)}><Icone nome="library" /> Nova lista</button></div>
            <Avisos erro={erro || operacao.erro} />
            {criando && <div className="leitor-painel painel-criar"><h3>Um novo percurso de leitura</h3><form className="form-linha" onSubmit={criar}><label htmlFor="nome-nova-lista">Nome da lista<input id="nome-nova-lista" name="nome" placeholder="Ex.: Primeiros encontros com o desconhecido" minLength={2} maxLength={100} autoFocus required /></label><button disabled={operacao.ocupado}>{operacao.ocupado ? 'Criando…' : 'Criar lista'}</button><button type="button" className="secundario" disabled={operacao.ocupado} onClick={() => setCriando(false)}>Cancelar</button></form></div>}
            <div className="leitor-estatisticas" aria-label="Resumo da biblioteca"><div><Icone nome="library" /><strong>{listas.length}</strong><span>Listas de leitura</span></div><div><Icone nome="book-open" /><strong>{listas.reduce((total, item) => total + Number(item.total), 0)}</strong><span>Obras nas listas</span></div><div><Icone nome="bookmark" /><strong>{listas.reduce((total, item) => total + Number(item.lidos), 0)}</strong><span>Itens lidos</span></div></div>
            {!dados && !erro && <p role="status">Organizando suas estantes…</p>}
            {dados && listas.length > 0 && <><div className="leitor-ferramentas"><h3>Suas estantes</h3><label className="busca-listas"><Icone nome="search" /><span className="somente-leitor">Buscar uma lista</span><input type="search" value={busca} onChange={evento => setBusca(evento.target.value)} placeholder="Buscar uma lista" /></label></div><div className="estantes-grade">{filtradas.map(lista => <Link className="estante-card" key={lista.id} to={`/listas/${lista.id}`}><div className="estante-capas">{lista.capas?.length ? lista.capas.map((imagem, indice) => <img key={indice} src={imagem} alt="" loading="lazy" />) : <Icone nome="book-open" />}</div><div className="estante-conteudo"><p className="sobretitulo">Lista pessoal</p><h4>{lista.nome}</h4><p>{quantidade(lista.total, 'obra guardada', 'obras guardadas')} · {Number(lista.lendo)} em leitura</p><Progresso lidos={Number(lista.lidos)} total={Number(lista.total)} /><span className="estante-abrir">Explorar esta lista</span></div></Link>)}</div>{filtradas.length === 0 && <Vazio titulo="Nenhuma lista encontrada"><p>Tente outro nome ou <button className="botao-texto" onClick={() => setBusca('')}>limpe a busca</button>.</p></Vazio>}</>}
            {dados && listas.length === 0 && <Vazio titulo="Sua próxima história começa aqui."><p>Crie uma lista para guardar obras que deseja ler. Você poderá mudar o estado de cada leitura a qualquer momento.</p><button onClick={() => setCriando(true)}>Criar minha primeira lista</button><p><a href="index.php?p=obras">Conhecer as obras do catálogo</a></p></Vazio>}
        </>;
    }

    function DetalheLista() {
        const { listaId } = useParams();
        const detalhe = useDados('detalhar', listaId);
        const catalogo = useDados('catalogo');
        const operacao = useOperacao();
        const navegar = useNavigate();
        const [filtro, setFiltro] = useState('');
        const [busca, setBusca] = useState('');
        function alterar(acao, campos) {
            operacao.executar(async () => {
                await api(acao, { dados: { lista_id: listaId, ...campos } });
                if (acao === 'excluir') navegar('/');
                else detalhe.recarregar();
                return { estado: 'Estado de leitura atualizado.', renomear: 'Nome da lista atualizado.', adicionar: 'Obra adicionada à lista.', remover: 'Obra removida da lista.' }[acao];
            });
        }
        function enviar(evento, acao, campo) {
            evento.preventDefault();
            alterar(acao, { [campo]: new FormData(evento.currentTarget).get(campo) });
        }
        const { lista, itens = [] } = detalhe.dados ?? {};
        const disponiveis = catalogo.dados?.obras.filter(obra => !itens.some(item => String(item.id) === String(obra.id))) ?? [];
        const contagem = Object.fromEntries(Object.keys(estados).map(estado => [estado, itens.filter(item => item.estado === estado).length]));
        const visiveis = itens.filter(obra => (!filtro || obra.estado === filtro) && obra.titulo.toLocaleLowerCase('pt-BR').includes(busca.trim().toLocaleLowerCase('pt-BR')));
        return <>
            <Link className="leitor-voltar" to="/">Todas as minhas listas</Link>
            <Avisos erro={detalhe.erro || catalogo.erro || operacao.erro} mensagem={operacao.mensagem} />
            {!lista && !detalhe.erro && <p role="status">Abrindo sua lista…</p>}
            {lista && <>
                <div className="leitor-titulo"><div><p className="sobretitulo">Um percurso da sua biblioteca</p><h2>{lista.nome}</h2><p className="intro-pagina">{quantidade(itens.length, 'obra selecionada', 'obras selecionadas')} para explorar no seu ritmo.</p></div><div className="progresso-destaque"><Progresso lidos={contagem.lido} total={itens.length} /><span>{contagem.lido} de {itens.length} itens lidos</span></div></div>
                <div className="lista-organizacao"><div className="leitor-painel"><h3><Icone nome="book-open" /> Adicionar uma obra</h3>{disponiveis.length > 0 ? <form className="form-linha" onSubmit={evento => enviar(evento, 'adicionar', 'obra_id')}><label htmlFor="selecionar-obra">Escolha no catálogo<select id="selecionar-obra" name="obra_id" defaultValue="" required disabled={operacao.ocupado}><option value="">Selecione uma obra</option>{disponiveis.map(obra => <option key={obra.id} value={obra.id}>{obra.titulo}</option>)}</select></label><button disabled={operacao.ocupado}>Adicionar</button></form> : <p>{catalogo.dados ? 'Todas as obras do catálogo já estão nesta lista.' : 'Carregando catálogo…'}</p>}</div><details className="leitor-painel lista-configuracoes"><summary>Organizar esta lista</summary><form key={lista.nome} className="campos" onSubmit={evento => enviar(evento, 'renomear', 'nome')}><label>Novo nome<input name="nome" defaultValue={lista.nome} minLength={2} maxLength={100} required /></label><button className="secundario" disabled={operacao.ocupado}>Salvar nome</button></form><div className="lista-excluir"><p>Excluir a lista também remove os itens salvos nela.</p><button className="botao-perigo" disabled={operacao.ocupado} onClick={() => { if (window.confirm('Excluir esta lista e todos os seus itens? Esta ação não pode ser desfeita.')) alterar('excluir'); }}>Excluir lista</button></div></details></div>
                {itens.length > 0 && <><div className="leitor-ferramentas"><div className="filtros-leitura" aria-label="Filtrar por estado de leitura">{[['', `Todas (${itens.length})`], ...Object.entries(estados).map(([valor, rotulo]) => [valor, `${rotulo} (${contagem[valor]})`])].map(([valor, rotulo]) => <button key={valor} className="secundario" aria-pressed={filtro === valor} onClick={() => setFiltro(valor)}>{rotulo}</button>)}</div><label className="busca-listas"><Icone nome="search" /><span className="somente-leitor">Buscar obra nesta lista</span><input type="search" placeholder="Buscar obra" value={busca} onChange={evento => setBusca(evento.target.value)} /></label></div><p className="resultado-leitura" role="status">{quantidade(visiveis.length, 'obra encontrada', 'obras encontradas')}</p><div className="itens-leitura">{visiveis.map(obra => <article className="item-leitura" key={obra.id}><a className="item-leitura-capa" href={`detalhe.php?id=${obra.id}`} aria-label={`Ver ${obra.titulo}`}><img src={capa(obra)} alt="" loading="lazy" /></a><div className="item-leitura-descricao"><p className="sobretitulo">{obra.categoria} · {obra.ano}</p><h3><a href={`detalhe.php?id=${obra.id}`}>{obra.titulo}</a></h3><span className={`estado-leitura estado-${obra.estado}`}>{estados[obra.estado]}</span></div><div className="item-leitura-controles"><label htmlFor={`estado-${obra.id}`}>Minha leitura<select id={`estado-${obra.id}`} value={obra.estado} disabled={operacao.ocupado} onChange={evento => alterar('estado', { obra_id: obra.id, estado: evento.target.value })}>{Object.entries(estados).map(([valor, rotulo]) => <option key={valor} value={valor}>{rotulo}</option>)}</select></label><button className="botao-texto remover-obra" disabled={operacao.ocupado} aria-label={`Remover ${obra.titulo} desta lista`} onClick={() => alterar('remover', { obra_id: obra.id })}>Remover da lista</button></div></article>)}</div>{visiveis.length === 0 && <Vazio titulo="Nenhuma obra neste recorte."><p>Experimente outro estado de leitura ou outro título.</p><button className="secundario" onClick={() => { setFiltro(''); setBusca(''); }}>Limpar filtros</button></Vazio>}</>}
                {itens.length === 0 && <Vazio titulo="Uma estante à espera de histórias."><p>Use a seleção acima para guardar sua primeira obra.</p><a href="index.php?p=obras">Explorar o catálogo</a></Vazio>}
            </>}
        </>;
    }

    function AdicionarAtalho() {
        const { obraId } = useParams();
        const listas = useDados('listar');
        const catalogo = useDados('catalogo');
        const operacao = useOperacao();
        const navegar = useNavigate();
        const obra = catalogo.dados?.obras.find(item => String(item.id) === obraId);
        function salvar(evento) {
            evento.preventDefault();
            const listaId = new FormData(evento.currentTarget).get('lista_id');
            operacao.executar(async () => {
                await api('adicionar', { dados: { lista_id: listaId, obra_id: obraId } });
                navegar(`/listas/${listaId}`);
            });
        }
        return <><Link className="leitor-voltar" to="/">Todas as minhas listas</Link><p className="sobretitulo">Reserve uma próxima leitura</p><h2>Um lugar na sua estante.</h2><Avisos erro={listas.erro || catalogo.erro || operacao.erro} />{!catalogo.dados && !catalogo.erro && <p role="status">Carregando obra…</p>}{catalogo.dados && !obra && <Vazio titulo="Obra não encontrada."><a href="index.php?p=obras">Voltar ao catálogo</a></Vazio>}{obra && <div className="adicionar-leitura"><figure><img src={capa(obra)} alt={`Capa de ${obra.titulo}`} /></figure><div><p className="sobretitulo">H.P. Lovecraft · {obra.ano}</p><h3>{obra.titulo}</h3><p>Escolha a lista em que deseja guardar esta obra. Ela será adicionada como “Quero ler”.</p>{listas.dados?.listas.length === 0 && <p><Link to="/">Crie sua primeira lista</Link> para começar.</p>}{listas.dados?.listas.length > 0 && <form className="campos" onSubmit={salvar}><label htmlFor="selecionar-lista">Guardar em<select id="selecionar-lista" name="lista_id" required defaultValue=""><option value="">Selecione uma lista</option>{listas.dados.listas.map(lista => <option key={lista.id} value={lista.id}>{lista.nome}</option>)}</select></label><button disabled={operacao.ocupado}>{operacao.ocupado ? 'Salvando…' : 'Adicionar à minha lista'}</button></form>}</div></div>}</>;
    }
    return { MinhasListas, DetalheLista, AdicionarAtalho };
}
