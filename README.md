# Sistema de Compras e Vendas - Web IV

Projeto da disciplina de Constru�ao de P�ginas Web IV, desenvolvido em PHP com Laravel, Blade, Bootstrap e banco SQLite.

## Funcionalidades

- Login e cadastro de usu�rios com Laravel Breeze.
- Cadastro de categorias, produtos, clientes, fornecedores e formas de pagamento.
- Margem de lucro por categoria e c�lculo do pre�o de venda dos produtos.
- Cadastro de cliente com upload de foto.
- Compras com itens, entrada no estoque e gera�ao de contas a pagar.
- Vendas com itens, verifica�ao de estoque, gera�ao de contas a receber e envio de e-mail.
- Parcelas configuradas por percentual e quantidade de dias ap�s a compra ou venda.
- Registro dos pagamentos das contas a pagar e a receber.
- Relat�rio de contas a receber por data da venda, com totais e exporta�ao em PDF.
- Valida�ao dos formul�rios e pagina�ao das listagens.

## Requisitos

- PHP 8.3 ou superior; no desenvolvimento foi utilizado PHP 8.4.
- Extensoes PHP: PDO, pdo_sqlite, sqlite3, mbstring, openssl, fileinfo, dom, xml, gd, curl e zip.
- Composer.
- Node.js compat�vel com o Vite indicado em package-lock.json e npm.

O SQLite usa um arquivo local. Nao � necess�rio iniciar MySQL ou Apache.

## Instala�ao no Windows / PowerShell

Abra o terminal na pasta do projeto. Confira primeiro a versao do PHP:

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

Abra http://127.0.0.1:8000. Mantenha o terminal aberto durante o uso. O pr�prio Artisan informa o endere�o caso a porta 8000 esteja ocupada.

Na primeira execu�ao, acesse /register para criar um usu�rio. O reposit�rio nao cont�m contas nem dados cadastrados no computador de desenvolvimento.

Ap�s instalar as depend�ncias e preparar o banco, nas pr�ximas execu�oes basta:

```powershell
php artisan serve
```

O comando php precisa apontar para uma versao compat�vel. Se aparecer PHP 8.2, ajuste o PATH do terminal para o PHP 8.4 antes de iniciar. O execut�vel port�til php84 nao faz parte deste reposit�rio. O arquivo iniciar.cmd � um atalho para o ambiente original, que mant�m php84 dois n�veis acima do projeto.

## Banco de dados

A configura�ao de exemplo usa DB_CONNECTION=sqlite. O arquivo database/database.sqlite � criado durante a instala�ao, e as migrations criam as tabelas necess�rias. Nao � preciso importar o backup.sql.

O banco local, seus backups, as fotos enviadas e os arquivos de sessao nao sao publicados no Git.

## E-mail

Por padrao, o arquivo .env.example utiliza MAIL_MAILER=log: os e-mails ficam nos arquivos de log em storage/logs, sem envio pela internet.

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

Use a senha de aplicativo da conta Google, sem espa�os. Depois execute:

```powershell
php artisan config:clear
```

O envio ocorre ao finalizar a venda, para o endere�o cadastrado no cliente. Tamb�m � poss�vel reenviar o e-mail na tela da venda finalizada.

O arquivo .env � ignorado pelo Git. As credenciais devem ser configuradas em cada computador.

## Fluxo de demonstra�ao

1. Criar um usu�rio e entrar no sistema.
2. Cadastrar categoria com margem de lucro, produto, fornecedor e cliente.
3. Cadastrar uma forma de pagamento e suas parcelas. Os percentuais devem somar 100%.
4. Criar uma compra, adicionar os itens e finalizar para atualizar estoque e gerar contas a pagar.
5. Criar uma venda, adicionar os itens e finalizar para baixar estoque e gerar contas a receber.
6. Registrar pagamentos e consultar o relat�rio por per�odo das vendas.

## Verifica�ao dos fluxos

```powershell
php tests/verificar_fluxos.php
```

Essa verifica�ao utiliza SQLite em mem�ria e e-mails simulados, sem alterar o banco local nem disparar mensagens reais.
