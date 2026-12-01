<?php

declare(strict_types=1);

require __DIR__ . '/../app/inicio.php';
require __DIR__ . '/../app/layout.php';

function senhaValida(string $senha): bool
{
    return tamanho($senha) >= 10 && strlen($senha) <= 72 && !str_contains($senha, "\0");
}

function apagarFoto(?string $nome): void
{
    if ($nome !== null && preg_match('/^[a-f0-9]{32}\.(jpg|png|webp)$/D', $nome)) {
        $arquivo = pastaPrivada() . '/fotos/' . $nome;
        if (is_file($arquivo) && !@unlink($arquivo)) {
            error_log('Web2: não foi possível apagar uma foto antiga.');
        }
    }
}

function trocarFoto(int $id, ?string $nova): void
{
    $db = banco();
    $db->beginTransaction();
    try {
        $antiga = consultar('SELECT foto FROM usuarios WHERE id = ? FOR UPDATE', [$id])->fetchColumn();
        if ($antiga === false) {
            throw new RuntimeException('Conta não encontrada.');
        }

        consultar('UPDATE usuarios SET foto = ? WHERE id = ?', [$nova, $id]);
        $db->commit();
    } catch (Throwable $erro) {
        if ($db->inTransaction()) {
            $db->rollBack();
        }
        apagarFoto($nova);
        throw $erro;
    }

    apagarFoto($antiga);
}

function novaSenha(string $token, string $senha): bool
{
    $hash = hash('sha256', $token);
    $id = consultar(
        'SELECT usuario_id FROM recuperacoes_senha WHERE token_hash = ? AND expira_em > UTC_TIMESTAMP()',
        [$hash]
    )->fetchColumn();
    if ($id === false) {
        return false;
    }

    $db = banco();
    $db->beginTransaction();
    try {
        consultar('SELECT id FROM usuarios WHERE id = ? FOR UPDATE', [$id]);
        $usado = consultar(
            'DELETE FROM recuperacoes_senha WHERE token_hash = ? AND expira_em > UTC_TIMESTAMP()', [$hash]
        )->rowCount();
        if ($usado !== 1) {
            $db->rollBack();
            return false;
        }

        consultar(
            'UPDATE usuarios SET senha_hash = ?, versao_sessao = versao_sessao + 1 WHERE id = ?',
            [password_hash($senha, PASSWORD_DEFAULT), $id]
        );
        consultar('DELETE FROM recuperacoes_senha WHERE usuario_id = ?', [$id]);
        $db->commit();
        return true;
    } catch (Throwable $erro) {
        if ($db->inTransaction()) {
            $db->rollBack();
        }
        throw $erro;
    }
}

$modos = [
    'login' => 'Entrar',
    'cadastro' => 'Criar conta',
    'recuperar' => 'Recuperar senha',
    'redefinir' => 'Redefinir senha',
    'perfil' => 'Minha conta',
    'foto' => 'Foto',
    'sair' => 'Sair',
];
$modo = entrada($_GET, 'modo') ?: (usuarioId() === null ? 'login' : 'perfil');
if (!isset($modos[$modo])) {
    acao('conta.pagina_inexistente');
    http_response_code(404);
    exit('Página não encontrada.');
}

acao('conta.' . $modo);
header('Cache-Control: no-store');
header('Referrer-Policy: no-referrer');
$id = in_array($modo, ['perfil', 'foto', 'sair'], true) ? exigirConta() : usuarioId();
$metodo = $_SERVER['REQUEST_METHOD'];
if ($modo === 'foto') {
    if (!in_array($metodo, ['GET', 'HEAD'], true)) {
        http_response_code(405);
        header('Allow: GET, HEAD');
        exit;
    }

    $nome = consultar('SELECT foto FROM usuarios WHERE id = ?', [$id])->fetchColumn();
    if (!is_string($nome) || !preg_match('/^[a-f0-9]{32}\.(jpg|png|webp)$/D', $nome, $partes)) {
        http_response_code(404);
        exit;
    }

    $caminho = pastaPrivada() . '/fotos/' . $nome;
    if (!is_file($caminho)) {
        http_response_code(404);
        exit;
    }

    $tipos = ['jpg' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp'];
    header('Content-Type: ' . $tipos[$partes[1]]);
    if ($metodo === 'GET') {
        readfile($caminho);
    }
    exit;
}

if ($modo === 'sair' && $metodo !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit;
}

$erro = '';
$statusErro = 422;
$token = $metodo === 'POST' ? entrada($_POST, 'token') : entrada($_GET, 'token');
if ($metodo === 'POST') {
    validarFormulario();
    $email = strtolower(texto($_POST, 'email'));
    $nome = texto($_POST, 'nome');
    $senha = entrada($_POST, 'senha');
    $upload = is_array($_FILES['foto'] ?? null) ? $_FILES['foto'] : [];

    switch ($modo) {
        case 'cadastro':
            if (tamanho($nome) < 2 || tamanho($nome) > 100 || strlen($email) > 254 ||
                !filter_var($email, FILTER_VALIDATE_EMAIL) || !senhaValida($senha) ||
                entrada($_POST, 'aceite') !== '1') {
                $erro = 'Informe um nome e e-mail válidos, senha de 10 caracteres a 72 bytes e aceite os termos.';
                break;
            }

            $foto = null;
            try {
                $foto = fotoUsuario($upload);
                consultar('INSERT INTO usuarios (nome, email, senha_hash, foto) VALUES (?, ?, ?, ?)', [
                    $nome, $email, password_hash($senha, PASSWORD_DEFAULT), $foto,
                ]);
            } catch (InvalidArgumentException $e) {
                $erro = $e->getMessage();
                break;
            } catch (Throwable $e) {
                apagarFoto($foto);
                if ($e instanceof PDOException && ($e->errorInfo[1] ?? 0) === 1062) {
                    $erro = 'Esse e-mail já está cadastrado.';
                    break;
                }

                throw $e;
            }

            enviarFlash('Conta criada. Entre com seu e-mail e sua senha.');
            redirecionar('conta.php?modo=login');

        case 'login':
            $conta = filter_var($email, FILTER_VALIDATE_EMAIL) && strlen($email) <= 254
                ? consultar('SELECT id, senha_hash, papel, versao_sessao FROM usuarios WHERE email = ?', [$email])->fetch()
                : false;
            $hash = $conta['senha_hash'] ?? '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi';
            if (!limitarSessao('login', 1)) {
                $erro = 'Aguarde um instante antes de tentar novamente.';
                $statusErro = 429;
                break;
            }

            if (!senhaValida($senha) || !password_verify($senha, $hash) || !$conta) {
                $erro = 'E-mail ou senha inválidos.';
                $statusErro = 401;
                break;
            }

            session_regenerate_id(true);
            $_SESSION = [
                'usuario_id' => (int) $conta['id'],
                'papel' => $conta['papel'],
                'versao_sessao' => (int) $conta['versao_sessao'],
            ];
            $GLOBALS['usuario_web2'] = usuarioId();
            enviarFlash('Você entrou no Arquivo Lovecraft.');
            redirecionar('lista.php');

        case 'recuperar':
            if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 254) {
                $erro = 'Informe um e-mail válido.';
                break;
            }

            if (!limitarSessao('recuperar', 30)) {
                $erro = 'Aguarde um pouco antes de pedir outro link.';
                $statusErro = 429;
                break;
            }

            $base = config('APP_URL');
            if (!filter_var($base, FILTER_VALIDATE_URL) || !preg_match('~^https?://~i', $base)) {
                $erro = 'A recuperação está temporariamente indisponível.';
                $statusErro = 503;
                break;
            }

            $conta = consultar('SELECT id, email FROM usuarios WHERE email = ?', [$email])->fetch();
            if ($conta) {
                consultar('DELETE FROM recuperacoes_senha WHERE expira_em <= UTC_TIMESTAMP()');
                $novoToken = bin2hex(random_bytes(32));
                $hash = hash('sha256', $novoToken);
                consultar(
                    'INSERT INTO recuperacoes_senha (token_hash, usuario_id, expira_em)
                     VALUES (?, ?, UTC_TIMESTAMP() + INTERVAL 30 MINUTE)',
                    [$hash, $conta['id']]
                );
                $link = urlAbsoluta('conta.php?modo=redefinir&token=' . $novoToken);
                if (!enviarEmail($conta['email'], 'Recuperacao de senha do Arquivo Lovecraft', "Use este link em até 30 minutos:\n{$link}\n\nSe você não pediu a troca de senha, ignore este e-mail.")) {
                    consultar('DELETE FROM recuperacoes_senha WHERE token_hash = ?', [$hash]);
                    resultado('email_indisponivel');
                }
            }
            enviarFlash('Se houver uma conta com esse e-mail, você receberá um link de recuperação.');
            redirecionar('conta.php?modo=login');

        case 'redefinir':
            if (!preg_match('/^[0-9a-f]{64}$/D', $token) || !senhaValida($senha) ||
                $senha !== entrada($_POST, 'confirmacao')) {
                $erro = 'Confira o link e informe senhas iguais de 10 caracteres a 72 bytes.';
                break;
            }

            if (!novaSenha($token, $senha)) {
                $erro = 'Link inválido, expirado ou já utilizado. Solicite outro link.';
                break;
            }

            $_SESSION = [];
            session_regenerate_id(true);
            enviarFlash('Senha atualizada. Entre com sua nova senha.');
            redirecionar('conta.php?modo=login');

        case 'perfil':
            acao('conta.atualizar_foto');
            try {
                if (entrada($_POST, 'foto_acao') === 'remover') {
                    trocarFoto($id, null);
                    enviarFlash('Foto removida.');
                } else {
                    $novaFoto = fotoUsuario($upload);
                    if ($novaFoto === null) {
                        $erro = 'Selecione uma foto.';
                        break;
                    }

                    trocarFoto($id, $novaFoto);
                    enviarFlash('Foto atualizada.');
                }
            } catch (InvalidArgumentException $e) {
                $erro = $e->getMessage();
                break;
            }

            redirecionar('conta.php');

        case 'sair':
            $_SESSION = [];
            session_regenerate_id(true);
            enviarFlash('Você saiu da conta.');
            redirecionar('index.php');
    }
}

if ($erro !== '') {
    http_response_code($statusErro);
    resultado(match ($statusErro) {
        401 => 'credenciais_invalidas',
        429 => 'limite_de_envio',
        503 => 'indisponivel',
        default => 'validacao_invalida',
    });
}

if ($modo === 'perfil') {
    $perfil = consultar('SELECT nome, email, foto FROM usuarios WHERE id = ?', [$id])->fetch();
    $resumo = consultar(
        'SELECT COUNT(DISTINCT l.id) AS listas, COUNT(DISTINCT lo.obra_id) AS obras,
         COALESCE(SUM(CASE WHEN lo.estado = \'lido\' THEN 1 ELSE 0 END), 0) AS lidos
         FROM listas l LEFT JOIN lista_obras lo ON lo.lista_id = l.id WHERE l.usuario_id = ?', [$id]
    )->fetch();
}

$titulo = $modos[$modo];
cabecalho($titulo, $titulo . ' no Arquivo Lovecraft.', 'conta.php?modo=' . $modo, $modo !== 'perfil' && $modo !== 'redefinir');
?>
<section class="<?= $modo === 'perfil' ? 'conta-dashboard' : 'conta-autenticacao' ?>">
  <?php if ($modo !== 'perfil'): ?><p class="sobretitulo">Seu lugar no arquivo</p><h2><?= escapar($titulo) ?></h2><?php endif; ?>
  <?php if ($erro !== ''): ?><p class="erro" role="alert"><?= escapar($erro) ?></p><?php endif; ?>
  <?php if ($modo === 'perfil'): ?>
    <div class="leitor-titulo"><div><p class="sobretitulo">Área do leitor</p><h2>Seu refúgio<br>entre as páginas.</h2><p class="intro-pagina">Cuide do seu perfil e encontre o próximo caminho pela sua biblioteca.</p></div><a class="botao secundario" href="lista.php"><?= icone('library') ?> Minhas listas</a></div>
    <div class="conta-grade">
      <aside class="conta-identidade leitor-painel">
        <div class="conta-avatar" data-avatar>
          <img data-foto-previa <?= $perfil['foto'] !== null ? 'src="conta.php?modo=foto"' : 'hidden' ?> alt="Foto do seu perfil" width="120" height="120">
          <span data-avatar-inicial <?= $perfil['foto'] !== null ? 'hidden' : '' ?> aria-hidden="true"><?= escapar(mb_strtoupper(mb_substr($perfil['nome'], 0, 1))) ?></span>
        </div>
        <span class="etiqueta">Leitor do arquivo</span><h3><?= escapar($perfil['nome']) ?></h3>
        <dl class="conta-dados"><dt>Nome</dt><dd><?= escapar($perfil['nome']) ?></dd><dt>E-mail da conta</dt><dd><?= escapar($perfil['email']) ?></dd></dl>
        <form action="conta.php?modo=sair" method="post" class="conta-sair"><?= campoCsrf() ?><button class="secundario">Sair da conta</button></form>
      </aside>
      <div class="conta-conteudo">
        <div class="leitor-estatisticas" aria-label="Resumo das suas leituras"><div><?= icone('library') ?><strong><?= escapar($resumo['listas']) ?></strong><span>Listas de leitura</span></div><div><?= icone('book-open') ?><strong><?= escapar($resumo['obras']) ?></strong><span>Obras distintas</span></div><div><?= icone('bookmark') ?><strong><?= escapar($resumo['lidos']) ?></strong><span>Itens lidos</span></div></div>
        <div class="leitor-painel conta-foto"><p class="sobretitulo">Uma identidade para suas descobertas</p><h3>Foto de perfil</h3><p>Escolha uma imagem para acompanhar sua conta. Você poderá conferir a prévia antes de salvar.</p>
          <form method="post" enctype="multipart/form-data" class="campos" data-form-foto>
            <?= campoCsrf() ?>
            <label class="conta-upload">Selecionar uma foto<input type="file" name="foto" accept="image/jpeg,image/png,image/webp" required aria-describedby="foto-ajuda foto-previa-status"></label>
            <p id="foto-ajuda" class="ajuda-campo">JPG, PNG ou WebP · até 2 MB · até 4096 × 4096 pixels.</p>
            <p id="foto-previa-status" role="status" aria-live="polite"></p>
            <div class="acoes"><button>Salvar foto</button><?php if ($perfil['foto'] !== null): ?><button class="botao-texto remover-obra" name="foto_acao" value="remover" formnovalidate>Remover foto atual</button><?php endif; ?></div>
          </form>
        </div>
        <div class="conta-atalhos"><a class="leitor-painel" href="lista.php"><?= icone('bookmark') ?><h3>Retome suas leituras</h3><p>Organize listas, acompanhe o progresso e escolha a próxima história.</p><span>Abrir minha biblioteca</span></a><a class="leitor-painel" href="index.php?p=colecoes"><?= icone('orbit') ?><h3>Encontre outro percurso</h3><p>Explore seleções de obras por tema, atmosfera e tipo de descoberta.</p><span>Explorar coleções</span></a></div>
      </div>
    </div>
    <script src="js/conta.js" defer></script>
  <?php else: ?>
    <form method="post" action="conta.php?modo=<?= escapar($modo) ?>" enctype="multipart/form-data" class="campos">
      <?= campoCsrf() ?>
      <?php if ($modo === 'cadastro'): ?>
      <label>Nome <input name="nome" autocomplete="name" required minlength="2" maxlength="100" value="<?= escapar(entrada($_POST, 'nome')) ?>"></label>
      <?php endif; ?>
      <?php if ($modo !== 'redefinir'): ?>
      <label>E-mail <input name="email" type="email" autocomplete="email" required maxlength="254" value="<?= escapar(entrada($_POST, 'email')) ?>"></label>
      <?php endif; ?>
      <?php if ($modo === 'redefinir'): ?><input type="hidden" name="token" value="<?= escapar($token) ?>"><?php endif; ?>
      <?php if ($modo !== 'recuperar'): ?>
      <label>Senha <input name="senha" type="password" minlength="10" maxlength="72" autocomplete="<?= $modo === 'login' ? 'current-password' : 'new-password' ?>" required></label>
      <?php endif; ?>
      <?php if ($modo === 'redefinir'): ?>
      <label>Confirmar senha <input name="confirmacao" type="password" minlength="10" maxlength="72" autocomplete="new-password" required></label>
      <?php endif; ?>
      <?php if ($modo === 'cadastro'): ?>
      <label>Foto opcional <input type="file" name="foto" accept="image/jpeg,image/png,image/webp"></label>
      <label class="aceite"><input type="checkbox" name="aceite" value="1" required> Li os <a href="index.php?p=termos" target="_blank" rel="noopener noreferrer">termos e política de plágio</a>.</label>
      <?php endif; ?>
      <button><?= escapar($modo === 'recuperar' ? 'Enviar link' : $titulo) ?></button>
    </form>
    <p class="acoes">
      <?php if ($modo !== 'cadastro'): ?><a href="conta.php?modo=cadastro">Criar conta</a><?php endif; ?>
      <?php if ($modo === 'login' || $modo === 'redefinir'): ?><a href="conta.php?modo=recuperar">Esqueci minha senha</a><?php endif; ?>
      <?php if ($modo !== 'login'): ?><a href="conta.php?modo=login">Voltar ao login</a><?php endif; ?>
    </p>
  <?php endif; ?>
</section>
<?php rodape(); ?>
