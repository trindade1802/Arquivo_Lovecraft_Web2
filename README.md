# Arquivo Lovecraft

Aplicação de Desenvolvimento Web 2 baseada no site sobre H.P. Lovecraft criado para Web 1. O catálogo e as coleções são públicos. Com uma conta, cada leitor pode montar várias listas, salvar obras e acompanhar o progresso de leitura.

| Endereço exigido na entrega | Link |
| --- | --- |
| Aplicação hospedada | [Arquivo Lovecraft — aplicação na Locaweb](https://hplovecraft-wiki1.websiteseguro.com) |
| Repositório público no GitHub ou GitLab | [GitHub — trindade1802/Arquivo_Lovecraft_Web2](https://github.com/trindade1802/Arquivo_Lovecraft_Web2) |

## Instalação local com XAMPP

1. Descompacte o ZIP em uma pasta fora de `htdocs`. No XAMPP, inicie o serviço MySQL e o Apache para acessar [phpMyAdmin](http://localhost/phpmyadmin/).
2. Crie um banco MySQL vazio chamado `lovecraft_web2`, selecione-o e importe o `banco.sql` pela aba **Importar**. O arquivo foi exportado pelo `mysqldump` do MySQL 8.4 e contém 8 tabelas e dados de catálogo. O serviço chamado MySQL no XAMPP pode ser MariaDB; para seguir literalmente o requisito, use MySQL na hospedagem ou a instância local descrita abaixo.
3. Na raiz do projeto, copie `config.example.ini` para `config.ini`. Ajuste `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER` e `DB_PASSWORD`. Os valores de exemplo usam a instalação local com usuário `root` e senha vazia. Na hospedagem, use as credenciais fornecidas pelo painel.
4. Da raiz do projeto, rode o comando abaixo no terminal do Windows. Se o PHP já estiver no PATH, use `php -S localhost:8000 -t public`.

   ```bat
   C:\xampp\php\php.exe -S localhost:8000 -t public
   ```

5. Abra [http://localhost:8000](http://localhost:8000). Use PHP 8.1 ou superior com `pdo_mysql`, `mbstring` e `curl`. O JavaScript do React já está compilado. Para recompilar depois de editar `frontend/listas.jsx`, rode `npm ci` e `npm run build` com Node.js 18 ou superior.

## Identidade visual e recursos locais

A interface usa Cormorant Garamond e Inter (Fontsource), ícones Lucide e a folha `public/css/arquivo.css`. Fontes, ícones e respectivas licenças estão em `public/vendor/`, sem dependência de CDN. Depois de instalar as dependências, `npm run assets` recompõe esses recursos; `npm run build` recompila a área de listas em React. O menu se adapta a telas menores e o botão para voltar ao topo permanece no canto inferior direito.

## Administração do catálogo

O catálogo inicial inclui 12 coleções temáticas e 44 vínculos, abrangendo as 12 obras disponíveis. Para atualizar uma instalação anterior, execute `sql/ampliar_colecoes.sql` no banco da aplicação. O script acrescenta coleções e vínculos sem duplicá-los e atualiza as descrições das coleções de mesmo nome; obras e coleções adicionais são preservadas.

Crie uma conta no fluxo normal de cadastro. No phpMyAdmin, execute o comando abaixo com **o e-mail dessa conta**. O Painel aparecerá ao atualizar a página com a sessão ativa.

```sql
UPDATE usuarios SET papel = 'admin' WHERE email = 'SEU_EMAIL';
```

Use o painel para gerenciar categorias, coleções, obras e os vínculos de obras com as coleções. Uma categoria usada por alguma obra precisa ser desvinculada antes de ser removida. Remover uma coleção ou obra também remove os vínculos correspondentes.

## E-mail, Gemini e hospedagem

- Configure `APP_URL` com o endereço completo em HTTPS, incluindo a pasta do app se houver. Esse valor é usado no link de recuperação e nas tags Open Graph. Configure `MAIL_FROM` com um remetente autorizado e `CONTACT_TO` com o destinatário do contato. O envio é feito por PHP puro: `MAIL_TRANSPORT="mail"` usa o serviço nativo da hospedagem; `MAIL_TRANSPORT="smtp"` usa SMTP autenticado com TLS pela extensão cURL. Para Gmail, veja [a configuração SMTP](docs/EMAIL.md). Confirme o recebimento real de uma mensagem de contato e de um link de recuperação. [Envio nativo na Locaweb](https://www.locaweb.com.br/ajuda/wiki/como-enviar-e-mails-com-a-funcao-mail-do-php-hospedagem-de-sites/)
- Configure `GEMINI_KEY` no servidor. O modelo inicial é `gemini-3.1-flash-lite`. Você pode alterar `GEMINI_MODEL` para um modelo habilitado na sua conta que aceite `generateContent`. Entre no sistema, abra uma obra e clique em **Pedir sugestão de leitura à IA**. [Gemini API](https://ai.google.dev/gemini-api/docs)
- Publique apenas o conteúdo de `public/` na raiz pública do domínio. Se o servidor permitir configurar a raiz do domínio, aponte-a para `public/` e mantenha toda a estrutura. Caso a raiz já seja uma pasta fixa como `public_html/`, copie o conteúdo de `public/` para ela e coloque `app/` e `config.ini` na pasta imediatamente acima. Deixe a pasta `var/` (ou o caminho indicado em `DATA_DIR`) fora da raiz pública e com permissão de escrita para o PHP.
- Mantenha `config.ini`, `var/`, contas de teste, fotos, logs e chaves fora do repositório público e do ZIP. O projeto já inclui um `.gitignore` para os caminhos locais padrão. Use o `banco.sql` com catálogo de demonstração, sem dados de usuários.

## Requisitos e roteiro da apresentação

| Requisito | Onde demonstrar |
| --- | --- |
| Criação de conta, sessão, foto em arquivo e recuperação | **Entrar** → **Criar conta** → **Minha conta**. Depois, sair e usar **Esqueci minha senha**. |
| Duas listagens públicas e Get One dinâmico | **Obras** e **Coleções**. Clique em itens diferentes e mostre que todos abrem no mesmo `detalhe.php` pelo ID. |
| Dois cadastros simples | Painel → **Categorias** e **Coleções**. |
| Cadastro 1:N | Painel → **Obras**. Cadastre duas obras em uma categoria. |
| Dois cadastros N:N | Painel → **Obras nas coleções**. Depois, salve uma obra em duas listas pessoais e mostre que cada lista pode conter várias obras. |
| Alternativa ao carrinho, React Router e AJAX/SPA | **Adicionar à lista** → selecione uma lista. Na SPA, mude **Quero ler** para **Lido** e remova uma obra. Mostre as requisições a `api.php` e os endereços com `#/listas/…` na aba de rede do navegador. |
| Formulários, termos, plágio e Open Graph | **Fale conosco**, **Termos, privacidade e plágio** e código-fonte de uma página pública. |
| LLM | Abra uma obra com a conta conectada e clique em **Pedir sugestão de leitura à IA**. |
| Logs em arquivo | Abra `var/acoes.log` e acompanhe as novas linhas. Adicione uma obra a uma lista e tente abrir uma lista inexistente, como `lista.php#/listas/999999`. Mostre as ações com seus resultados e status. |

Depois da publicação, atualize os dois links da tabela inicial. Gere um único ZIP com este README e o `banco.sql` na raiz, incluindo o código, os recursos públicos e o JavaScript compilado. No Moodle, respeite o limite de 20 MB.

O vídeo herdado foi comprimido sem cortes para caber no limite de envio. As ilustrações do bestiário foram geradas com IA nesta etapa; as imagens da influência cultural incluem material de divulgação de terceiros. A procedência e a assistência no desenvolvimento estão declaradas em [docs/CREDITOS.md](docs/CREDITOS.md), com fontes por imagem em `docs/creditos-influencia.json`. O roteiro de publicação, configuração e testes está em [docs/ENTREGA.md](docs/ENTREGA.md).

## Preparação da entrega

Para configurar os serviços sem expor a chave no terminal, execute `powershell -NoProfile -File scripts/configurar-servicos.ps1` na raiz. Isso modifica somente o `config.ini` local e guarda backup privado em `var/`.

Use `C:\xampp\php\php.exe scripts/verificar-configuracao.php` para conferir pré-requisitos, sem enviar e-mail nem consumir a LLM. Depois teste a entrega real dos e-mails e uma sugestão por IA na hospedagem. Gere o ZIP de revisão com `python scripts/gerar-entrega.py`; após preencher os dois endereços públicos, use `python scripts/gerar-entrega.py --final`. O gerador recusa pacotes de 20.000.000 bytes ou mais e exclui segredos, dados privados e node_modules.

A instalação local revisada utiliza MySQL 8.4 em Docker na porta 3307, com dados migrados da instalação anterior. Para iniciá-la novamente, abra o Docker Desktop e execute `docker start lovecraft-mysql84`. As credenciais locais estão apenas no config.ini privado. A importação do SQL de demonstração em outra máquina pode usar o MySQL oferecido pela hospedagem; ajuste a porta e demais credenciais para aquele ambiente.
