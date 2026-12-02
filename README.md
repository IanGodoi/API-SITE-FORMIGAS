# API do site formigas-de-embaúba

Este repositório contém o backend do site e do painel administrativo da formigas-de-embaúba. A API foi desenvolvida em Laravel e é responsável por disponibilizar os conteúdos do site em português e inglês, receber as alterações feitas pelo painel e gerenciar a autenticação dos usuários administrativos.

Deixei as migrations, os seeders e as imagens iniciais no próprio projeto para facilitar a instalação. A ideia é que não seja necessário importar o banco de dados do ambiente de desenvolvimento: os conteúdos iniciais podem ser criados durante a instalação.

Abaixo estão os passos para colocar a API em produção. Os comandos consideram um servidor Linux com acesso ao terminal (SSH). Os domínios e dados de acesso ao banco utilizados como exemplo devem ser substituídos pelos do ambiente definitivo.

## 1. Requisitos

- PHP 8.3 ou superior, compatível com as dependências do `composer.lock` (recomendo PHP 8.4 ou 8.5, se compatível com a hospedagem);
- Composer 2;
- MySQL ou MariaDB;
- Git;
- Apache ou Nginx, com HTTPS configurado;
- Extensões PHP necessárias ao Laravel e ao banco, incluindo PDO MySQL, Mbstring, OpenSSL, Ctype, Curl, DOM, Fileinfo, Filter, Hash, PCRE, Session, Tokenizer e XML.

O PHP utilizado no terminal deve ser compatível com o PHP que atende as requisições web.

Não é necessário instalar Node.js ou executar um build para disponibilizar apenas os endpoints JSON desta API. O site e o painel administrativo são projetos separados.

## 2. Baixar o projeto

No diretório escolhido para hospedar a API, execute:

```bash
git clone https://github.com/IanGodoi/API-SITE-FORMIGAS.git
cd API-SITE-FORMIGAS
```

Os demais comandos devem ser executados na raiz do projeto, onde está o arquivo `artisan`.

## 3. Configurar o ambiente

Crie um banco de dados MySQL ou MariaDB vazio e um usuário com acesso a ele.

O arquivo `.env` não está no repositório, pois contém as credenciais de cada ambiente. Para criá-lo na primeira instalação, basta copiar o arquivo de exemplo:

```bash
cp .env.example .env
nano .env
```

Mantenha as demais configurações do arquivo e ajuste principalmente estas:

```dotenv
APP_NAME="Formigas de Embauba"
APP_ENV=production
APP_KEY=
APP_DEBUG=false
APP_URL=https://api.exemplo.com.br

LOG_LEVEL=error

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nome_do_banco
DB_USERNAME=usuario_do_banco
DB_PASSWORD="senha_do_banco"

SESSION_SECURE_COOKIE=true

ADMIN_NAME="Administrador"
ADMIN_USER=admin
ADMIN_PASSWORD="SUBSTITUIR_POR_SENHA_EXCLUSIVA"
```

O `APP_URL` deve ser o endereço público da API, sem `/api` no final.

A senha administrativa deve ser definida antes de rodar os seeders e precisa ter pelo menos 12 caracteres. Não utilize os valores de exemplo como senhas reais.

### Configuração do acesso ao painel administrativo

Antes de executar os seeders, é necessário definir
as credenciais de acesso ao painel administrativo.

Abra o arquivo `.env` e localize as seguintes variáveis:

```dotenv
ADMIN_NAME="Administrador"
ADMIN_USER=admin
ADMIN_PASSWORD=
```

Preencha `ADMIN_PASSWORD` com uma senha de sua escolha,
contendo pelo menos 12 caracteres.

Essas serão as credenciais utilizadas para acessar
o painel administrativo.

Após configurar as credenciais, execute:

```bash
php artisan migrate --seed --force
```

O administrador será criado automaticamente pelo
AdminSeeder, junto com os demais conteúdos do site.

Não é necessário cadastrar o usuário manualmente
no banco de dados.

## 4. Instalar as dependências e preparar o banco

```bash
composer install --no-dev --optimize-autoloader
composer check-platform-reqs --no-dev
php artisan key:generate
php artisan config:clear
```

A chave do Laravel é gerada automaticamente no `.env`. Esse comando é necessário na primeira instalação; não gere uma nova chave a cada atualização.

Em seguida, com o banco vazio e as credenciais configuradas, execute:

```bash
php artisan migrate --seed --force
```

As migrations criam a estrutura do banco e os seeders inserem os conteúdos iniciais do site.

O `AdminSeeder`, chamado pelo `DatabaseSeeder`, cria o usuário administrativo com o login e a senha definidos no `.env`. A senha é armazenada como hash no banco.

Caso seja necessário executar apenas o seeder do administrador, utilize:

```bash
php artisan db:seed --class=AdminSeeder --force
```

Se o usuário já existir, o seeder não altera sua senha. Alterar `ADMIN_PASSWORD` no `.env` posteriormente também não altera a senha de uma conta existente.

## 5. Disponibilizar as imagens

As imagens iniciais da API estão nas pastas:

```text
storage/app/public/imprensa
storage/app/public/parcerias
```

Para que possam ser acessadas pelo navegador, crie o link simbólico do Laravel:

```bash
php artisan storage:link
```

O comando cria `public/storage`, que aponta para `storage/app/public`. Se a hospedagem restringir links simbólicos, será necessário configurar esse acesso com o responsável pelo servidor.

Por exemplo, uma imagem em `storage/app/public/imprensa/valor.png` deverá estar acessível em:

```text
https://api.exemplo.com.br/storage/imprensa/valor.png
```

Vale conferir também os caminhos das imagens retornados pela API. Se algum conteúdo ainda utilizar `/assets/imprensa/`, verifique se o arquivo pertence ao frontend ou se deve apontar para `/storage/imprensa/` na API.

Os nomes e extensões precisam coincidir exatamente com os arquivos, inclusive maiúsculas e minúsculas.

## 6. Configurar o domínio da API

O domínio ou subdomínio reservado para o backend deve apontar para a pasta `public` do Laravel, e não para a raiz do repositório.

Por exemplo:

```text
/caminho/API-SITE-FORMIGAS/public
```

No Apache, habilite as regras de reescrita utilizadas pelo `public/.htaccess`. No Nginx, configure o encaminhamento das requisições para `public/index.php`.

O certificado HTTPS também deve estar ativo.

O usuário que executa o PHP precisa ter permissão de escrita nas pastas `storage` e `bootstrap/cache`, incluindo as pastas de upload. Ajuste proprietário, grupo e permissões conforme a hospedagem, sem liberar escrita para todos os usuários (`chmod 777`).

Não utilize `php artisan serve` como servidor de produção.

## 7. Liberar a comunicação com o site e o painel

Como o site e o painel acessam a API de outros endereços, é necessário liberar os domínios definitivos no arquivo:

```text
config/cors.php
```

Na lista `allowed_origins`, informe as origens utilizadas em produção.

Exemplo:

```php
'allowed_origins' => [
    'https://www.exemplo.com.br',
    'https://admin.exemplo.com.br',
],
```

Os endereços acima são apenas exemplos. Inclua também outros domínios efetivamente utilizados pelo site, se houver.

Não coloque `/api` ou outros caminhos nessas origens. Mantenha as demais configurações de CORS, salvo necessidade específica.

No site em Next.js e no painel em Angular, atualize a URL base utilizada para acessar a API:

```text
https://api.exemplo.com.br/api
```

Confira como cada projeto monta suas requisições para não duplicar o prefixo `/api`.

Se a URL estiver definida em variáveis de build, será necessário gerar uma nova versão desses frontends.

## 8. Finalizar e testar

Após finalizar os ajustes, execute:

```bash
php artisan optimize
php artisan migrate:status
php artisan route:list --path=api
```

Uma forma simples de verificar se a API está respondendo é acessar pelo navegador:

```text
https://api.exemplo.com.br/api/home/quem-somos
```

O retorno esperado é um JSON com o conteúdo cadastrado para essa seção.

Também é possível testar pelo terminal:

```bash
curl -i https://api.exemplo.com.br/api/home/quem-somos
```

Depois disso, recomendo conferir:

- O carregamento dos conteúdos em português e inglês;
- As imagens de imprensa e parcerias;
- O login no painel administrativo;
- A edição dos conteúdos pelo painel;
- O upload de novas imagens;
- A comunicação entre o site, o painel e a API.

Se ocorrer algum erro, consulte:

```text
storage/logs/laravel.log
```

Ou o arquivo de log configurado no ambiente e os logs do servidor web.

Mantenha `APP_DEBUG=false` em produção.

## 9. Atualizações futuras

Quando houver alterações no repositório, não é necessário reinstalar o projeto nem recriar o banco.

Faça um backup do banco e dos arquivos enviados pelo painel antes de atualizar.

Com a aplicação em manutenção, quando necessário, e a árvore de trabalho do Git limpa, execute:

```bash
git pull --ff-only origin main
composer install --no-dev --optimize-autoloader
php artisan config:clear
php artisan migrate --force
php artisan optimize
```

Se houver ajustes locais de configuração versionada, como o CORS, preserve-os e resolva eventuais conflitos antes de atualizar.

Não execute `migrate:fresh` no ambiente de produção, pois ele apaga as tabelas existentes.

Também não rode todos os seeders a cada atualização: alguns podem modificar conteúdos já editados pelo painel.

O `.env`, a chave da aplicação, o banco e as imagens enviadas posteriormente pelo painel devem ser preservados.

Em ambientes com deploy automatizado ou troca de diretórios a cada versão, mantenha esses arquivos em armazenamento persistente.

## Referência

Documentação de implantação do Laravel:

https://laravel.com/docs/13.x/deployment