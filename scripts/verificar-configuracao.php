<?php

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require dirname(__DIR__) . '/app/inicio.php';
acao('entrega.verificar_configuracao');
$pendencias = 0;
function verificar(string $nome, bool $ok, string $detalhe): void
{
    global $pendencias;
    $pendencias += $ok ? 0 : 1;
    echo ($ok ? '[OK] ' : '[PENDENTE] ') . $nome . ': ' . $detalhe . PHP_EOL;
}

verificar('PHP', version_compare(PHP_VERSION, '8.1', '>='), PHP_VERSION);
foreach (['pdo_mysql', 'mbstring', 'curl', 'fileinfo'] as $extensao) {
    verificar($extensao, extension_loaded($extensao), extension_loaded($extensao) ? 'habilitada' : 'habilite no php.ini');
}
try {
    $versao = (string) banco()->query('SELECT VERSION()')->fetchColumn();
    verificar('SGBD exigido', !str_contains(strtolower($versao), 'mariadb'), $versao);
    $tabelas = (int) banco()->query('SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = DATABASE() AND table_type = \'BASE TABLE\'')->fetchColumn();
    verificar('Tabelas', $tabelas === 8, (string) $tabelas);
} catch (Throwable $erro) {
    verificar('Banco', false, 'Confira DB_HOST, DB_PORT, DB_NAME, DB_USER e DB_PASSWORD. Credenciais omitidas.');
}
$url = config('APP_URL');
verificar('Endereço público', filter_var($url, FILTER_VALIDATE_URL) !== false && str_starts_with($url, 'https://') && !in_array(strtolower((string) parse_url($url, PHP_URL_HOST)), ['localhost', '127.0.0.1', '::1'], true), 'Use a URL HTTPS da hospedagem em APP_URL. Este teste não comprova a publicação.');
verificar('Remetente', filter_var(config('MAIL_FROM'), FILTER_VALIDATE_EMAIL) !== false, 'MAIL_FROM deve ser autorizado pelo provedor.');
verificar('Destinatário', filter_var(config('CONTACT_TO'), FILTER_VALIDATE_EMAIL) !== false, 'CONTACT_TO recebe o formulário de contato.');
$transporte = config('MAIL_TRANSPORT', 'mail');
verificar('Transporte de e-mail', in_array($transporte, ['mail', 'smtp'], true), 'MAIL_TRANSPORT deve ser mail ou smtp.');
if ($transporte === 'smtp') {
    verificar('SMTP no cURL', extension_loaded('curl') && in_array('smtps', curl_version()['protocols'], true), 'Requer suporte SMTP/TLS no cURL do PHP.');
    verificar('Usuário SMTP', enderecoEmailValido(config('SMTP_USER')), 'Para Gmail, use seu endereço completo.');
    verificar('Senha SMTP', config('SMTP_PASSWORD') !== '', 'Use senha de app; valor omitido.');
    verificar('TLS SMTP', in_array([config('SMTP_PORT', '465'), config('SMTP_SECURITY', 'ssl')], [['465', 'ssl'], ['587', 'starttls']], true), '465/ssl ou 587/starttls.');
} else {
    verificar('mail()', function_exists('mail'), 'É necessário testar o recebimento real de contato e recuperação.');
}
verificar('Chave Gemini', trim(config('GEMINI_KEY')) !== '', 'Chave mantida em segredo; teste a sugestão na página de uma obra.');
verificar('Modelo Gemini', preg_match('/^[a-z0-9.-]+$/D', config('GEMINI_MODEL')) === 1, 'Use um modelo habilitado na sua conta com generateContent.');
$pasta = pastaPrivada();
verificar('Diretório privado', is_dir($pasta) && is_writable($pasta), 'Fotos e logs precisam de escrita fora de public/.');
echo PHP_EOL . 'Diagnóstico local, sem envio de e-mail ou chamadas à LLM. Configuração não comprova funcionamento externo.' . PHP_EOL;
resultado($pendencias === 0 ? 'configuracao_local_ok' : 'configuracao_pendente');
exit($pendencias === 0 ? 0 : 1);
