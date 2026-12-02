<?php

declare(strict_types=1);

namespace SmtpTest;

// Simula somente a fronteira cURL: não abre conexões nem envia mensagens.
function config(string $key, string $default = ''): string { return $GLOBALS['settings'][$key] ?? $default; }
function curl_init(string $url): object { $GLOBALS['smtp_url'] = $url; return new \stdClass(); }
function curl_setopt_array($handle, array $options): bool { $GLOBALS['smtp_options'] = $options; return true; }
function curl_exec($handle): string|false
{
    $GLOBALS['smtp_calls']++;
    $read = $GLOBALS['smtp_options'][CURLOPT_READFUNCTION];
    $GLOBALS['smtp_payload'] = '';
    while (($chunk = $read($handle, null, 17)) !== '') { $GLOBALS['smtp_payload'] .= $chunk; }
    return $GLOBALS['smtp_status'] === 250 ? '' : false;
}
function curl_getinfo($handle, int $key): int { return $GLOBALS['smtp_status']; }
function curl_errno($handle): int { return 67; }
function curl_version(): array { return ['protocols' => ['smtp', 'smtps']]; }
function error_log(string $message): bool { $GLOBALS['smtp_error'] = $message; return true; }

$source = file_get_contents(dirname(__DIR__) . '/app/email.php');
$source = str_replace(['<?php', 'declare(strict_types=1);'], '', $source);
eval('namespace SmtpTest;' . $source);

function check(bool $ok, string $message): void
{
    if (!$ok) { throw new \RuntimeException($message); }
}

$GLOBALS['settings'] = [
    'MAIL_TRANSPORT' => 'smtp', 'MAIL_FROM' => 'arquivo@example.com',
    'SMTP_HOST' => 'smtp.gmail.com', 'SMTP_PORT' => '465', 'SMTP_SECURITY' => 'ssl',
    'SMTP_USER' => 'arquivo@example.com', 'SMTP_PASSWORD' => 'senha-ficticia-de-teste',
];
$GLOBALS['smtp_status'] = 250;
$GLOBALS['smtp_calls'] = 0;
$body = "Recuperação de senha: ação, coração.\n.Linha com ponto\nhttps://example.com/?token=teste";
check(enviarEmail('reader@example.com', 'Recuperação de senha', $body, 'reply@example.com'), 'Envio aceito');
$options = $GLOBALS['smtp_options'];
check($GLOBALS['smtp_url'] === 'smtps://smtp.gmail.com:465', 'TLS implícito');
check($options[CURLOPT_SSL_VERIFYPEER] === true && $options[CURLOPT_SSL_VERIFYHOST] === 2, 'Certificados verificados');
check($options[CURLOPT_USE_SSL] === CURLUSESSL_ALL, 'TLS obrigatório');
check($options[CURLOPT_MAIL_FROM] === '<arquivo@example.com>' && $options[CURLOPT_MAIL_RCPT] === ['<reader@example.com>'], 'Envelope e destinatário');
[$headers, $encoded] = explode("\r\n\r\n", $GLOBALS['smtp_payload'], 2);
check(base64_decode($encoded, true) === $body, 'UTF-8 e corpo preservados entre os blocos de leitura');
check(str_contains($headers, 'Reply-To: <reply@example.com>') && str_contains($headers, 'Subject: =?UTF-8?B?'), 'Resposta e assunto MIME');

$GLOBALS['settings']['SMTP_PORT'] = '587';
$GLOBALS['settings']['SMTP_SECURITY'] = 'starttls';
check(enviarEmail('reader@example.com', 'Contato', 'Mensagem'), 'STARTTLS aceito');
check($GLOBALS['smtp_url'] === 'smtp://smtp.gmail.com:587' && $GLOBALS['smtp_options'][CURLOPT_USE_SSL] === CURLUSESSL_ALL, 'STARTTLS obrigatório');
$GLOBALS['smtp_status'] = 535;
check(!enviarEmail('reader@example.com', 'Contato', 'Mensagem'), 'Rejeição de autenticação não vira sucesso');
check(!str_contains($GLOBALS['smtp_error'], 'senha-ficticia') && !str_contains($GLOBALS['smtp_error'], 'reader@'), 'Log sem credenciais ou destinatário');
$calls = $GLOBALS['smtp_calls'];
check(!enviarEmail("reader@example.com\r\nBcc: other@example.com", 'Contato', 'Mensagem'), 'Bloqueio de injeção de cabeçalho');
$GLOBALS['settings']['SMTP_PASSWORD'] = '';
check(!enviarEmail('reader@example.com', 'Contato', 'Mensagem'), 'Sem senha não conecta');
$GLOBALS['settings']['SMTP_PASSWORD'] = 'teste';
$GLOBALS['settings']['SMTP_SECURITY'] = 'none';
check(!enviarEmail('reader@example.com', 'Contato', 'Mensagem'), 'Sem fallback para SMTP sem TLS');
check($GLOBALS['smtp_calls'] === $calls, 'Configurações inválidas não abrem conexão');
echo "OK: envelope, UTF-8, leitura em blocos, TLS/STARTTLS, rejeição SMTP, validação e logs sem segredos. Nenhum e-mail enviado.\n";
