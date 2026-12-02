# Publicação e entrega

## Banco na hospedagem

Use um serviço com **MySQL**, PHP 8.1+ e suporte a `mail()`; o MySQL do XAMPP pode ser MariaDB. Na instalação local deste projeto há uma instância MySQL 8.4 separada, na porta 3307. Ela não aparece automaticamente no phpMyAdmin padrão do XAMPP.

1. No painel da hospedagem, abra **MySQL Databases**, crie o banco e um usuário com acesso a ele. Anote host, porta, nome completo do banco e usuário (alguns provedores acrescentam prefixos).
2. Entre no phpMyAdmin da hospedagem, selecione o banco vazio e use **Importar** com o `banco.sql` da raiz. O catálogo de demonstração tem 8 tabelas e não inclui contas pessoais.
3. Confirme as 8 tabelas, 12 obras e 12 coleções. Não importe por cima de um banco com dados: faça backup primeiro.
4. No servidor, crie `config.ini` a partir de `config.example.ini` e preencha as cinco opções `DB_*`. Não publique esse arquivo no Git.

Se exportar outra cópia pelo phpMyAdmin, escolha SQL e confirme que não contém usuários reais, fotos, tokens ou logs antes de incluí-la na entrega pública. Para uma demonstração nova, prefira o SQL sanitizado fornecido.

## Arquivos e endereço

Mantenha `app/`, `config.ini` e `var/` fora da pasta pública. A raiz do domínio deve apontar para `public/`. Se a hospedagem usar `public_html/` fixa, coloque nela apenas o conteúdo de `public/`, com `app/` e `config.ini` imediatamente acima. Não envie a raiz inteira para `public_html`.

Preencha `APP_URL` com a URL HTTPS completa, sem barra final. Em `var/`, o PHP precisa conseguir gravar logs e fotos. Crie sua conta pela interface; para promover sua própria conta, siga o SQL administrativo do README.

## Gemini

Crie uma chave em [Google AI Studio](https://aistudio.google.com/api-keys), selecione um projeto e confira os modelos e a cota disponíveis na conta. Coloque a chave **apenas no `config.ini` privado do servidor**, em `GEMINI_KEY`; nunca em JavaScript, Git, ZIP ou captura de tela. Ajuste `GEMINI_MODEL` para um modelo que aceite `generateContent`. A disponibilidade e a cota variam por conta.

Com uma conta conectada no site, abra uma obra e use **Pedir sugestão de leitura à IA**. Confirme uma resposta real e a ação `llm.sugerir_leitura` no log. Não use resposta fixa como substituição do consumo de LLM exigido.

## E-mail

No painel da hospedagem, configure o serviço de e-mail e um remetente autorizado. Preencha `MAIL_FROM` com esse endereço e `CONTACT_TO` com a caixa de destino. O projeto envia pelo `mail()` nativo do PHP, sem biblioteca PHP adicional.

Envie uma mensagem de contato de teste para sua própria caixa e confirme o recebimento, inclusive em spam. Depois crie uma conta com um endereço seu, peça a recuperação e teste o link recebido. Ele expira em 30 minutos e só pode ser usado uma vez. Não basta obter mensagem de sucesso: confirme a entrega nas duas situações. Se o provedor não oferecer transporte para `mail()`, use uma hospedagem que ofereça ou configure o transporte PHP conforme o suporte do provedor.

## Verificação e ZIP

Na raiz, execute:

```powershell
C:\xampp\php\php.exe scripts/verificar-configuracao.php
npm run build
python scripts/gerar-entrega.py
```

O diagnóstico não exibe segredos, não envia mensagens e não chama a LLM. Um resultado OK de configuração ainda precisa dos testes reais na hospedagem. O ZIP de revisão é criado em `output/entrega/`, excluindo arquivos privados e dependências de desenvolvimento, e é recusado se atingir 20.000.000 bytes.

Preencha as duas URLs reais no README. Execute `python scripts/gerar-entrega.py --final` para gerar o pacote final. Essa opção verifica o preenchimento dos endereços; não valida automaticamente a hospedagem, recebimento de e-mail, aceitação acadêmica ou envio ao Moodle.

No GitHub/GitLab, confirme que o repositório está público e acessível sem login. No Moodle, envie **um único ZIP** com README e SQL na raiz e confira a confirmação de envio. Guarde os comprovantes de publicação e os testes de e-mail e LLM para a apresentação.

## Autoria e regra acadêmica

Conforme esclarecido pelo responsável pelo trabalho nesta conversa, a restrição se refere a projetos prontos. Este projeto tem implementação específica em PHP/PDO e React, sem pacote pronto de loja ou framework PHP. Houve assistência de IA no desenvolvimento, na revisão, no conteúdo e nas ilustrações; isso está declarado em `CREDITOS.md`. As dependências estão descritas no README e em `package.json`. Essa declaração não substitui uma eventual orientação diferente do professor.


## Verificação na hospedagem em 02/12/2026

O endereço https://hplovecraft-wiki1.websiteseguro.com respondeu por HTTPS. Foram aprovados login, listas (criar, detalhar, renomear, excluir), adição e remoção de obras, estados de leitura, isolamento entre leitores, bloqueio de CSRF inválido e bloqueio do painel para leitor comum. Upload, visualização autenticada e remoção de foto PNG também passaram. Foram verificadas as validações de cadastro e contato e as tags Open Graph/plagiarism em 11 páginas públicas. A sugestão Gemini retornou HTTP 200 pela hospedagem e a ação foi observada no log privado. As contas e listas descartáveis utilizadas foram removidas.

O contato foi enviado pelo PHP da Locaweb via SMTP autenticado do Gmail e o usuário confirmou o recebimento na caixa de entrada em 02/12/2026. Não foi necessário registrar domínio de e-mail. A recuperação também foi concluída: o usuário abriu o link recebido, definiu uma senha nova e confirmou o login. A verificação no banco confirmou a invalidação da senha anterior, o incremento da versão de sessão e o consumo do token. A conta temporária foi removida ao finalizar os testes. A configuração permanece fora da pasta pública, Git e ZIP. Veja [a configuração de e-mail](EMAIL.md). O certificado do domínio personalizado também continua pendente.
