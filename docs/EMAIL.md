# E-mail pelo Gmail via PHP

O formulário de contato e a recuperação usam a mesma função `enviarEmail()`. O transporte SMTP é implementado em PHP com a extensão nativa cURL, sem Composer ou bibliotecas PHP externas. Não exige registrar domínio ou criar caixa na Locaweb. A hospedagem precisa permitir conexões externas ao SMTP do Google.

1. Na conta Gmail escolhida, habilite a verificação em duas etapas.
2. Crie uma senha de app em https://myaccount.google.com/apppasswords. A opção pode não estar disponível em contas com determinadas políticas. Use um nome como Arquivo Lovecraft. Nunca use a senha normal da conta.
3. No `config.ini` privado de produção, mantenha as credenciais de banco e Gemini e preencha:

```ini
MAIL_TRANSPORT = "smtp"
MAIL_FROM = "seu-endereco@gmail.com"
CONTACT_TO = "destinatario@gmail.com"
SMTP_HOST = "smtp.gmail.com"
SMTP_PORT = "465"
SMTP_SECURITY = "ssl"
SMTP_USER = "seu-endereco@gmail.com"
SMTP_PASSWORD = "SENHA_DE_APP_SEM_ESPACOS"
```

4. Transfira a configuração por um canal HTTPS/FTPS/SFTP, para a pasta privada acima de `public_html`. Nunca inclua esse arquivo no Git ou ZIP de entrega. Não desative a validação de certificados.
5. Envie uma mensagem pelo contato e confirme a chegada, inclusive no spam. Cadastre uma conta com um endereço real, solicite recuperação e teste o link: uma única utilização, validade de 30 minutos e acesso com a senha nova. Uma resposta de sucesso do SMTP comprova aceitação pelo servidor; a entrega exige conferir a caixa de entrada.

Se a porta 465 estiver bloqueada, teste `SMTP_PORT="587"` e `SMTP_SECURITY="starttls"`. As duas opções exigem TLS antes da autenticação; não há fallback para conexão sem criptografia. Falhas registram apenas os códigos técnicos, sem senha, conteúdo ou link de recuperação. O destinatário não é escolhido livremente pelo visitante: o contato envia apenas para `CONTACT_TO` e a recuperação apenas para o endereço cadastrado.

O Gmail pessoal tem limites e esta configuração é destinada ao volume pequeno da demonstração acadêmica. Não use para campanhas ou envio em massa. O transporte anterior pode ser mantido com `MAIL_TRANSPORT="mail"`, desde que o provedor autorize o remetente.

Referências: [senhas de app do Google](https://support.google.com/accounts/answer/185833), [SMTP do Gmail](https://developers.google.com/workspace/gmail/imap/imap-smtp), [opções do cURL no PHP](https://www.php.net/manual/en/function.curl-setopt.php).
