# AluraPlay — gerenciador de vídeos em PHP com MVC

Aplicação web para cadastrar, listar, editar e remover vídeos, com login de usuários. Foi feita sem framework para praticar a arquitetura MVC e as PSRs que frameworks como Laravel e Symfony usam por baixo.

> Projeto desenvolvido em julho de 2026, durante os cursos de PHP para web da Alura.

## Funcionalidades

- CRUD de vídeos com upload de imagem de capa, conferindo o tipo real do arquivo (`finfo`) e gerando um nome único para ele.
- Cadastro, edição e remoção de usuários.
- Login por sessão, com senhas em hash Argon2id e rehash automático quando o algoritmo muda.
- Cookie de sessão `HttpOnly` e `SameSite=Lax`.
- Mensagens de retorno nas ações do CRUD com a biblioteca Noty.
- API JSON: `GET /json-videos` lista os vídeos e `POST /videos` cadastra um vídeo.
- Logs com Monolog em arquivo e, opcionalmente, alertas de erro enviados para um bot do Telegram.

## Arquitetura e tecnologias

- **PHP 8.3** e **MySQL**, acessado com PDO e transações.
- **Front controller** (`public/index.php`) com tabela de rotas em `config/routes.php`.
- **PSR-7 / PSR-17** (nyholm/psr7) para requisições e respostas HTTP.
- **PSR-15**: cada controller é um `RequestHandlerInterface`.
- **PSR-11** (PHP-DI) para injeção de dependências.
- **League\Plates** para as views.
- **PSR-3** (Monolog) para os logs.
- Padrão **Repository** separando o acesso ao banco das entidades.

```
config/       rotas e container de dependências
public/       front controller, CSS, JS e imagens
src/
  Controller/ um controller por ação
  Helper/     mensagens flash e renderização
  Model/      entidades e repositórios
  Services/   formatador dos alertas do Telegram
views/        templates Plates
```

## Como rodar

Requisitos: PHP 8.3 com `pdo_mysql`, Composer e MySQL.

1. Instale as dependências:

   ```bash
   composer install
   ```

2. Crie o banco com o script `1- banco.sql`.

3. Configure a conexão por variáveis de ambiente. Os nomes estão em `.env.example`. Sem elas, o padrão é `root` sem senha em `localhost`:

   ```bash
   export DB_USER=root DB_PASSWORD=sua_senha
   ```

4. Crie o primeiro usuário pelo terminal:

   ```bash
   php cria-usuario.php email@exemplo.com senha123
   ```

5. Suba o servidor e acesse `http://localhost:8080`:

   ```bash
   php -S localhost:8080 -t public
   ```

## O que pratiquei

- Separar responsabilidades entre rotas, controllers, modelos e views.
- Trocar código acoplado por interfaces padronizadas (PSRs) e injeção de dependência.
- Cuidados de segurança: hash de senha, sessão, validação de entrada e upload de arquivos.
- Observabilidade com logs em níveis diferentes e alertas.
