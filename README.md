# Sistema de Compras e Vendas — Web IV

Projeto da disciplina de Construção de Páginas Web IV, desenvolvido em PHP com Laravel, Blade, Bootstrap e banco SQLite.

## Funcionalidades

- Login e cadastro de usuários com Laravel Breeze.
- Cadastro de categorias, produtos, clientes, fornecedores e formas de pagamento.
- Margem de lucro por categoria e cálculo do preço de venda dos produtos.
- Cadastro de cliente com upload de foto.
- Compras com itens, entrada no estoque e geração de contas a pagar.
- Vendas com itens, verificação de estoque, geração de contas a receber e envio de e-mail.
- Parcelas configuradas por percentual e quantidade de dias após a compra ou venda.
- Registro dos pagamentos das contas a pagar e a receber.
- Relatório de contas a receber por data da venda, com totais e exportação em PDF.
- Validação dos formulários e paginação das listagens.

## Requisitos

- PHP 8.3 ou superior; no desenvolvimento foi utilizado PHP 8.4.
- Extensões PHP: PDO, pdo_sqlite, sqlite3, mbstring, openssl, fileinfo, dom, xml, gd, curl e zip.
- Composer.
- Node.js compatível com o Vite indicado em package-lock.json e npm.

O SQLite usa um arquivo local. Não é necessário iniciar MySQL ou Apache.

## Instalação no Windows / PowerShell

Abra o terminal na pasta do projeto. Confira primeiro a versão do PHP:

```powershell
php -v
composer install
Copy-Item .env.example .env
php artisan key:generate
php -r "file_exists('database/database.sqlite') || touch('database/database.sqlite');"
php artisan migrate
npm ci
npm run build
php artisan serve
```

Abra http://127.0.0.1:8000. Mantenha o terminal aberto durante o uso. O próprio Artisan informa o endereço caso a porta 8000 esteja ocupada.

Na primeira execução, acesse /register para criar um usuário. O repositório não contém contas nem dados cadastrados no computador de desenvolvimento.

Após instalar as dependências e preparar o banco, nas próximas execuções basta:

```powershell
php artisan serve
```

O comando php precisa apontar para uma versão compatível. Se aparecer PHP 8.2, ajuste o PATH do terminal para o PHP 8.4 antes de iniciar. O executável portátil php84 não faz parte deste repositório. O arquivo iniciar.cmd é um atalho para o ambiente original, que mantém php84 dois níveis acima do projeto.

## Banco de dados

A configuração de exemplo usa DB_CONNECTION=sqlite. O arquivo database/database.sqlite é criado durante a instalação, e as migrations criam as tabelas necessárias. Não é preciso importar o backup.sql.

O banco local, seus backups, as fotos enviadas e os arquivos de sessão não são publicados no Git.

## E-mail

Por padrão, o arquivo .env.example utiliza MAIL_MAILER=log: os e-mails ficam nos arquivos de log em storage/logs, sem envio pela internet.

Para enviar pelo Gmail, configure apenas no seu arquivo .env:

```dotenv
MAIL_MAILER=smtp
MAIL_SCHEME=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=seu-email@gmail.com
MAIL_PASSWORD=sua-senha-de-aplicativo
MAIL_FROM_ADDRESS=seu-email@gmail.com
MAIL_FROM_NAME="Compras e Vendas"
```

Use a senha de aplicativo da conta Google, sem espaços. Depois execute:

```powershell
php artisan config:clear
```

O envio ocorre ao finalizar a venda, para o endereço cadastrado no cliente. Também é possível reenviar o e-mail na tela da venda finalizada.

O arquivo .env é ignorado pelo Git. As credenciais devem ser configuradas em cada computador.

## Fluxo de demonstração

1. Criar um usuário e entrar no sistema.
2. Cadastrar categoria com margem de lucro, produto, fornecedor e cliente.
3. Cadastrar uma forma de pagamento e suas parcelas. Os percentuais devem somar 100%.
4. Criar uma compra, adicionar os itens e finalizar para atualizar estoque e gerar contas a pagar.
5. Criar uma venda, adicionar os itens e finalizar para baixar estoque e gerar contas a receber.
6. Registrar pagamentos e consultar o relatório por período das vendas.

## Verificação dos fluxos

```powershell
php tests/verificar_fluxos.php
```

Essa verificação utiliza SQLite em memória e e-mails simulados, sem alterar o banco local nem disparar mensagens reais.
