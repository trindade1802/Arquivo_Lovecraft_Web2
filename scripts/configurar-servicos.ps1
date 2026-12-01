$ErrorActionPreference = 'Stop'
$projectRoot = Split-Path -Parent $PSScriptRoot
$configPath = Join-Path $projectRoot 'config.ini'
if (-not (Test-Path -LiteralPath $configPath)) {
    Copy-Item -LiteralPath (Join-Path $projectRoot 'config.example.ini') -Destination $configPath
}
$configText = [IO.File]::ReadAllText($configPath)
$originalText = $configText
Write-Host 'Configuração privada local. Enter mantém o valor existente. Não compartilhe config.ini.'
foreach ($entry in @(
    @('APP_URL', 'URL completa do site (HTTPS na hospedagem)'),
    @('MAIL_FROM', 'Remetente autorizado pelo provedor'),
    @('CONTACT_TO', 'E-mail que receberá o contato'),
    @('GEMINI_MODEL', 'Modelo Gemini habilitado na sua conta')
)) {
    $settingValue = Read-Host $entry[1]
    if ([string]::IsNullOrWhiteSpace($settingValue)) { continue }
    if ($settingValue -match '["\r\n]') { throw 'Valor inválido: não use aspas ou quebras de linha.' }
    if ($entry[0] -eq 'APP_URL' -and $settingValue -notmatch '^https?://[^\s]+$') { throw 'Use uma URL HTTP ou HTTPS.' }
    if ($entry[0] -in @('MAIL_FROM', 'CONTACT_TO') -and $settingValue -notmatch '^[^\s@]+@[^\s@]+\.[^\s@]+$') { throw 'E-mail inválido.' }
    if ($entry[0] -eq 'GEMINI_MODEL' -and $settingValue -notmatch '^[a-z0-9.-]+$') { throw 'Nome de modelo inválido.' }
    $settingLine = $entry[0] + ' = "' + $settingValue.Trim() + '"'
    $settingPattern = '(?m)^' + $entry[0] + '\s*=.*$'
    if ([regex]::IsMatch($configText, $settingPattern)) {
        $configText = [regex]::Replace($configText, $settingPattern, [System.Text.RegularExpressions.MatchEvaluator]{ param($match) $settingLine })
    } else { $configText += "`n" + $settingLine + "`n" }
}
$secureKey = Read-Host 'Chave Gemini (entrada oculta; Enter mantém a existente)' -AsSecureString
if ($secureKey.Length -gt 0) {
    $keyPointer = [Runtime.InteropServices.Marshal]::SecureStringToBSTR($secureKey)
    try {
        $keyText = [Runtime.InteropServices.Marshal]::PtrToStringBSTR($keyPointer)
        if ($keyText -notmatch '^[A-Za-z0-9_-]+$') { throw 'Formato de chave inválido.' }
        $keyLine = 'GEMINI_KEY = "' + $keyText + '"'
        if ([regex]::IsMatch($configText, '(?m)^GEMINI_KEY\s*=.*$')) {
            $configText = [regex]::Replace($configText, '(?m)^GEMINI_KEY\s*=.*$', [System.Text.RegularExpressions.MatchEvaluator]{ param($match) $keyLine })
        } else { $configText += "`n" + $keyLine + "`n" }
    } finally {
        [Runtime.InteropServices.Marshal]::ZeroFreeBSTR($keyPointer)
        $keyText = $null
        $keyLine = $null
        $secureKey.Dispose()
    }
}
if ($configText -ne $originalText) {
    $privatePath = Join-Path $projectRoot 'var'
    New-Item -ItemType Directory -Path $privatePath -Force | Out-Null
    [IO.File]::WriteAllText((Join-Path $privatePath ('config-backup-' + (Get-Date -Format 'yyyyMMdd-HHmmss') + '.ini')), $originalText)
    [IO.File]::WriteAllText($configPath, $configText)
    Write-Host 'config.ini atualizado. Backup privado em var/. Faça os testes reais pelo site.'
} else { Write-Host 'Nenhuma alteração.' }
$configText = $null
$originalText = $null
