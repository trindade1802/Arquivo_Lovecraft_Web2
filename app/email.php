<?php

declare(strict_types=1);

function enderecoEmailValido(string $email): bool
{
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false && !preg_match('/[\r\n<>]/', $email);
}

function mensagemSmtp(string $remetente, string $destino, string $assunto, string $mensagem, ?string $responder): string
{
    $headers = [
        'Date: ' . gmdate(DATE_RFC2822),
        'From: <' . $remetente . '>',
        'To: <' . $destino . '>',
        'Subject: ' . mb_encode_mimeheader(str_replace(["\r", "\n"], '', $assunto), 'UTF-8', 'B', "\r\n"),
        'Message-ID: <' . bin2hex(random_bytes(16)) . '@' . substr(strrchr($remetente, '@'), 1) . '>',
        'MIME-Version: 1.0',
        'Content-Type: text/plain; charset=UTF-8',
        'Content-Transfer-Encoding: base64',
    ];
    if ($responder !== null && enderecoEmailValido($responder)) {
        $headers[] = 'Reply-To: <' . $responder . '>';
    }

    return implode("\r\n", $headers) . "\r\n\r\n" . chunk_split(base64_encode($mensagem), 76, "\r\n");
}

function enviarSmtp(string $remetente, string $destino, string $assunto, string $mensagem, ?string $responder): bool
{
    $host = config('SMTP_HOST', 'smtp.gmail.com');
    $porta = config('SMTP_PORT', '465');
    $seguranca = config('SMTP_SECURITY', 'ssl');
    $usuario = config('SMTP_USER');
    $senha = config('SMTP_PASSWORD');
    $protocolo = $seguranca === 'ssl' ? 'smtps' : 'smtp';
    if (!extension_loaded('curl') || !in_array($protocolo, curl_version()['protocols'], true) ||
        !preg_match('/^[a-z0-9](?:[a-z0-9.-]*[a-z0-9])?$/iD', $host) ||
        !in_array([$porta, $seguranca], [['465', 'ssl'], ['587', 'starttls']], true) ||
        !enderecoEmailValido($usuario) || $senha === '') {
        return false;
    }

    $conteudo = mensagemSmtp($remetente, $destino, $assunto, $mensagem, $responder);
    $posicao = 0;
    $curl = curl_init($protocolo . '://' . $host . ':' . $porta);
    curl_setopt_array($curl, [
        CURLOPT_PROTOCOLS => CURLPROTO_SMTP | CURLPROTO_SMTPS,
        CURLOPT_USERNAME => $usuario,
        CURLOPT_PASSWORD => $senha,
        CURLOPT_USE_SSL => CURLUSESSL_ALL,
        CURLOPT_SSL_VERIFYPEER => true,
        CURLOPT_SSL_VERIFYHOST => 2,
        CURLOPT_CONNECTTIMEOUT => 8,
        CURLOPT_TIMEOUT => 25,
        CURLOPT_MAIL_FROM => '<' . $remetente . '>',
        CURLOPT_MAIL_RCPT => ['<' . $destino . '>'],
        CURLOPT_UPLOAD => true,
        CURLOPT_INFILESIZE => strlen($conteudo),
        CURLOPT_READFUNCTION => static function ($handle, $stream, int $tamanho) use ($conteudo, &$posicao): string {
            $parte = substr($conteudo, $posicao, $tamanho);
            $posicao += strlen($parte);
            return $parte;
        },
        CURLOPT_RETURNTRANSFER => true,
    ]);
    $resultado = curl_exec($curl);
    $status = (int) curl_getinfo($curl, CURLINFO_RESPONSE_CODE);
    $sucesso = $resultado !== false && $status === 250;
    if (!$sucesso) {
        // Somente códigos técnicos; nunca registrar credenciais ou corpo da mensagem.
        error_log('Web2: falha SMTP; curl=' . curl_errno($curl) . '; status=' . $status);
    }

    return $sucesso;
}

function enviarEmail(string $destino, string $assunto, string $mensagem, ?string $responder = null): bool
{
    $remetente = config('MAIL_FROM');
    if (!enderecoEmailValido($remetente) || !enderecoEmailValido($destino)) {
        return false;
    }
    $transporte = config('MAIL_TRANSPORT', 'mail');
    if ($transporte === 'smtp') {
        return enviarSmtp($remetente, $destino, $assunto, $mensagem, $responder);
    }
    if ($transporte !== 'mail') {
        return false;
    }

    $headers = [
        'From' => $remetente,
        'Return-Path' => $remetente,
        'MIME-Version' => '1.0',
        'Content-Type' => 'text/plain; charset=UTF-8',
    ];
    if ($responder !== null && enderecoEmailValido($responder)) {
        $headers['Reply-To'] = $responder;
    }
    // O Postfix da Locaweb exige o remetente também no envelope da mensagem.
    if (PHP_OS_FAMILY !== 'Windows') {
        return @mail($destino, $assunto, $mensagem, $headers, '-r' . escapeshellarg($remetente));
    }

    return @mail($destino, $assunto, $mensagem, $headers);
}
