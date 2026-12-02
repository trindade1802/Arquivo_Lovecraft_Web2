<?php

declare(strict_types=1);

require_once __DIR__ . '/banco.php';

function config(string $chave, string $padrao = ''): string
{
    static $valores;
    if ($valores === null) {
        $arquivo = dirname(__DIR__) . '/config.ini';
        $valores = is_file($arquivo) ? parse_ini_file($arquivo, false, INI_SCANNER_RAW) : [];
    }

    $ambiente = getenv('WEB2_' . $chave);
    return $ambiente === false ? (string) ($valores[$chave] ?? $padrao) : $ambiente;
}

function pastaPrivada(): string
{
    return rtrim(config('DATA_DIR', dirname(__DIR__) . '/var'), '/\\');
}

function guardarLog(string $acao, string $resultado, int $status, ?int $usuarioId): void
{
    $pasta = pastaPrivada();
    if ((!is_dir($pasta) && !@mkdir($pasta, 0700, true)) && !is_dir($pasta)) {
        error_log('Web2: sem acesso ao diretório de log.');
        return;
    }

    $linha = json_encode([
        'data' => gmdate(DATE_ATOM),
        'acao' => $acao,
        'resultado' => $resultado,
        'status' => $status,
        'usuario_id' => $usuarioId,
    ], JSON_THROW_ON_ERROR) . PHP_EOL;

    if (@file_put_contents($pasta . '/acoes.log', $linha, FILE_APPEND | LOCK_EX) !== strlen($linha)) {
        error_log('Web2: falha ao gravar log.');
    }
}

function acao(string $nome): void
{
    $GLOBALS['acao_web2'] = $nome;
}

function resultado(string $nome): void
{
    $GLOBALS['resultado_web2'] = $nome;
}

function escapar(string|int|null $valor): string
{
    return htmlspecialchars((string) $valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function entrada(array $origem, string $campo): string
{
    return is_string($origem[$campo] ?? null) ? $origem[$campo] : '';
}

function texto(array $origem, string $campo): string
{
    return trim(entrada($origem, $campo));
}

function idValido(mixed $valor): ?int
{
    if (!is_int($valor) && !is_string($valor)) {
        return null;
    }

    $id = filter_var($valor, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    return $id === false ? null : $id;
}

function usuarioId(): ?int
{
    return $_SESSION['usuario_id'] ?? null;
}

function administrador(): bool
{
    return usuarioId() !== null && ($_SESSION['papel'] ?? '') === 'admin';
}

function enviarFlash(string $mensagem): void
{
    $_SESSION['flash'] = $mensagem;
}

function redirecionar(string $destino): never
{
    header('Location: ' . $destino, true, 303);
    exit;
}

function exigirConta(): int
{
    if (usuarioId() === null) {
        resultado('login_necessario');
        enviarFlash('Entre na sua conta para abrir esta página.');
        redirecionar('conta.php?modo=login');
    }

    header('Cache-Control: no-store');
    return usuarioId();
}

function csrf(): string
{
    return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
}

function csrfValido(string $token): bool
{
    return hash_equals(csrf(), $token);
}

function campoCsrf(): string
{
    return '<input type="hidden" name="csrf" value="' . escapar(csrf()) . '">';
}

function validarFormulario(): void
{
    if (!csrfValido(entrada($_POST, 'csrf'))) {
        resultado('csrf_invalido');
        http_response_code(403);
        exit('Sessão do formulário expirada. Volte à página e tente novamente.');
    }
}

function urlAbsoluta(string $caminho): string
{
    $base = rtrim(config('APP_URL'), '/');
    return $base === '' ? $caminho : $base . '/' . $caminho;
}

function enviarEmail(string $destino, string $assunto, string $mensagem, ?string $responder = null): bool
{
    $remetente = config('MAIL_FROM');
    if (!filter_var($remetente, FILTER_VALIDATE_EMAIL) || !filter_var($destino, FILTER_VALIDATE_EMAIL)) {
        return false;
    }

    $headers = [
        'From' => $remetente,
        'Return-Path' => $remetente,
        'MIME-Version' => '1.0',
        'Content-Type' => 'text/plain; charset=UTF-8',
    ];
    if ($responder !== null && filter_var($responder, FILTER_VALIDATE_EMAIL)) {
        $headers['Reply-To'] = $responder;
    }

    // O Postfix da Locaweb exige o remetente também no envelope da mensagem.
    if (PHP_OS_FAMILY !== 'Windows') {
        return @mail($destino, $assunto, $mensagem, $headers, '-r' . escapeshellarg($remetente));
    }

    return @mail($destino, $assunto, $mensagem, $headers);
}

function limitarSessao(string $chave, int $segundos): bool
{
    $agora = time();
    if (($_SESSION['limites'][$chave] ?? 0) > $agora) {
        return false;
    }

    $_SESSION['limites'][$chave] = $agora + $segundos;
    return true;
}

function tamanho(string $texto): int
{
    return mb_strlen($texto, 'UTF-8');
}

function fotoUsuario(array $upload): ?string
{
    if (($upload['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    $temporario = $upload['tmp_name'] ?? '';
    if (
        ($upload['error'] ?? null) !== UPLOAD_ERR_OK ||
        !is_string($temporario) ||
        !is_uploaded_file($temporario) ||
        ($upload['size'] ?? 0) > 2 * 1024 * 1024
    ) {
        throw new InvalidArgumentException('Envie uma foto de até 2 MB.');
    }

    $imagem = @getimagesize($temporario);
    $extensoes = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    $extensao = $extensoes[$imagem['mime'] ?? ''] ?? null;
    if ($extensao === null || $imagem[0] > 4096 || $imagem[1] > 4096) {
        throw new InvalidArgumentException('Use JPG, PNG ou WebP com dimensões de até 4096 × 4096.');
    }

    $pasta = pastaPrivada() . '/fotos';
    if ((!is_dir($pasta) && !@mkdir($pasta, 0700, true)) && !is_dir($pasta)) {
        throw new RuntimeException('Não foi possível criar a pasta de fotos.');
    }

    $nome = bin2hex(random_bytes(16)) . '.' . $extensao;
    if (!move_uploaded_file($temporario, $pasta . '/' . $nome)) {
        throw new RuntimeException('Não foi possível gravar a foto.');
    }

    return $nome;
}

function arte(?string $imagem): string
{
    if ($imagem !== null && preg_match('/^[a-z0-9_]+\.jpg$/D', $imagem) && is_file(dirname($_SERVER['SCRIPT_FILENAME']) . '/img/' . $imagem)) {
        return 'img/' . $imagem;
    }

    return 'img/lovecraft.jpg';
}

header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: same-origin');
ini_set('session.use_strict_mode', '1');
session_start([
    'cookie_httponly' => true,
    'cookie_samesite' => 'Lax',
    'cookie_secure' => str_starts_with(config('APP_URL'), 'https://') || (
        !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'
    ),
]);

$GLOBALS['acao_web2'] = basename($_SERVER['SCRIPT_NAME'] ?? 'app');
$GLOBALS['usuario_web2'] = usuarioId();

set_exception_handler(function (Throwable $erro): void {
    resultado('erro_interno');
    http_response_code(500);
    error_log('Web2: ' . get_class($erro) . ' em ' . basename($erro->getFile()) . ':' . $erro->getLine());
    if (basename($_SERVER['SCRIPT_NAME'] ?? '') === 'api.php') {
        header('Content-Type: application/json; charset=UTF-8');
        echo '{"erro":"Erro interno ao executar a operação."}';
        return;
    }

    echo 'O sistema encontrou um erro. Tente novamente.';
});

register_shutdown_function(function (): void {
    $status = http_response_code() ?: 200;
    $ultimoErro = error_get_last();
    if (in_array($ultimoErro['type'] ?? 0, [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR], true)) {
        $status = 500;
    }

    $resultado = $GLOBALS['resultado_web2'] ?? ($status < 400 ? 'sucesso' : 'falha');
    guardarLog($GLOBALS['acao_web2'], $resultado, $status, $GLOBALS['usuario_web2']);
});

if (usuarioId() !== null) {
    $conta = consultar('SELECT papel, versao_sessao FROM usuarios WHERE id = ?', [usuarioId()])->fetch();
    if (!$conta || (int) $conta['versao_sessao'] !== ($_SESSION['versao_sessao'] ?? null)) {
        $_SESSION = [];
        session_regenerate_id(true);
        $GLOBALS['usuario_web2'] = null;
    } else {
        $_SESSION['papel'] = $conta['papel'];
    }
}
