# AluraPlay — gerenciador de vídeos em PHP com MVC

Aplicação web para cadastrar, listar, editar e remover vídeos, com login e gestão de usuários. Foi feita sem framework para praticar a arquitetura MVC e as PSRs que frameworks como Laravel e Symfony usam por baixo: mensagens HTTP, controllers, injeção de dependência e logs.

> Projeto desenvolvido em julho de 2026, durante os cursos de PHP para web da Alura.

## Funcionalidades

- **Vídeos:** listagem, cadastro, edição e remoção, com imagem de capa opcional.
- **Usuários:** listagem, cadastro com confirmação de senha, edição de e-mail e remoção.
- **Autenticação:** todas as rotas, exceto a de login, exigem usuário logado.
- **API JSON:** `GET /json-videos` lista os vídeos e `POST /videos` cadastra um vídeo a partir de um JSON.
- **Mensagens de retorno:** cada ação do CRUD mostra uma notificação de sucesso ou erro na tela.
- **Logs e alertas:** as ações ficam registradas em arquivo, e os erros podem chegar como mensagem num bot do Telegram.

## Arquitetura

O projeto segue o padrão MVC, com um único ponto de entrada:

1. `public/index.php` é o **front controller**. Toda requisição passa por ele.
2. Ele inicia a sessão, verifica se o usuário está logado e procura a rota em `config/routes.php`, no formato `MÉTODO|/caminho`.
3. O **container de dependências** (`config/dependencies.php`) cria o controller da rota já com o que ele precisa: repositório, motor de templates e logger.
4. A requisição vira um objeto PSR-7 e é entregue ao controller, que devolve uma resposta PSR-7.
5. O front controller envia o código HTTP, os cabeçalhos e o corpo dessa resposta.
6. Rotas que não existem caem no `Erro404Controller`.

```
config/
  routes.php         tabela de rotas
  dependencies.php   container de dependências (PDO, Plates, Monolog)
public/              front controller, CSS, JS e imagens
src/
  Controller/        um controller por ação (16 no total)
  Helper/            traits de mensagens flash e de renderização
  Model/
    Entidade/        Video e Usuario
    Repositorio/     acesso ao banco de cada entidade
  Services/          formatador das mensagens do Telegram
  Logs/              arquivo de log (fora do Git)
views/               templates Plates com um layout comum
```

## PSRs e bibliotecas

| PSR | Para que serve aqui | Biblioteca |
| --- | --- | --- |
| PSR-7 | requisições e respostas HTTP como objetos | `nyholm/psr7` |
| PSR-17 | fábricas que montam esses objetos a partir de `$_GET`, `$_POST`, `$_FILES` etc. | `nyholm/psr7-server` |
| PSR-15 | todo controller implementa `RequestHandlerInterface` e tem o mesmo método `handle()` | `psr/http-server-handler` |
| PSR-11 | container de injeção de dependências, que monta cada controller automaticamente | `php-di/php-di` |
| PSR-3 | interface de log, usada pelos controllers sem depender do Monolog diretamente | `monolog/monolog` |
| PSR-4 | carregamento automático das classes pelo namespace | Composer |

As views usam **League\Plates**: cada página estende um `layout.php` comum com cabeçalho, estilos e a área de notificações.

## Logs e monitoramento com Monolog

O logger é criado no container e entregue aos controllers pela interface PSR-3 (`LoggerInterface`).

**Para onde os logs vão**

- **Arquivo** (`StreamHandler`): tudo, do nível `DEBUG` para cima, é gravado em `src/Logs/debug.log`.
- **Telegram** (`TelegramBotHandler`): avisos e erros, do nível `WARNING` para cima, viram mensagem num bot do Telegram. Esse envio só é ativado quando as variáveis `TELEGRAM_BOT_TOKEN` e `TELEGRAM_CHAT_ID` estão configuradas.

**O que é capturado automaticamente**

- `ErrorHandler::register()` conecta o Monolog ao PHP. Assim, exceções não tratadas, warnings e erros fatais (como falta de memória) também vão para o log, sem precisar de `try/catch` em cada lugar.
- `WebProcessor` acrescenta a cada registro os dados da requisição: URL, IP, servidor, método HTTP e de qual página a pessoa veio (referrer).

**Formatador próprio para o Telegram** (`src/Services/TelegramErrorFormatter.php`)

A mensagem que chega no Telegram é montada em HTML e traz:

- a origem do erro: exceção, erro do PHP ou erro fatal capturado no encerramento do script;
- a mensagem, o arquivo, a linha e o nível;
- o nome do servidor;
- um traceback resumido, que pula as chamadas internas do Monolog e mostra só o nome dos arquivos;
- os dados da requisição vindos do `WebProcessor`.

**Logs de auditoria nos controllers**

| Evento | Nível | O que é registrado |
| --- | --- | --- |
| Login | `info` | id e e-mail do usuário |
| Cadastro, edição e remoção de usuário | `info` | dados do usuário; na edição, o antes e o depois |
| Cadastro, edição e remoção de vídeo | `info` | dados do vídeo; na edição, o antes e o depois |
| Rota inexistente | `warning` | URL acessada |
| Falha ao remover usuário | `alert` | mensagem da exceção |

A senha nunca entra nos logs: o `toArray()` do usuário devolve só o id e o e-mail.

## Segurança

- **Senhas:** guardadas com `password_hash` usando Argon2id. No login, `password_needs_rehash` atualiza o hash se o algoritmo ou o custo mudarem.
- **Sessão:** nome do cookie gerado por hash e cookie com `HttpOnly`, `SameSite=Lax` e validade de 24 horas.
- **Logout:** limpa a sessão, apaga o cookie no navegador e destrói a sessão no servidor.
- **Mensagem genérica no login:** a tela não diz se o erro foi no e-mail ou na senha.
- **Validação de entrada:** `filter_var` para e-mail, URL e números.
- **SQL:** consultas com prepared statements do PDO.
- **Transações:** cada gravação no banco roda numa transação, com `rollBack` se algo falhar.
- **Upload de imagens:** o tipo do arquivo é conferido pelo conteúdo (`finfo`), não pela extensão, e o arquivo é salvo com um nome único.
- **Credenciais fora do código:** banco e Telegram são configurados por variáveis de ambiente.

## Interface

- Notificações com **Noty**, animadas com **animate.css**. A mensagem fica guardada na sessão (trait `FlashMessages`), aparece depois do redirecionamento e é apagada em seguida.
- **Bootstrap 5** e **Font Awesome** nas telas.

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

   Para receber os alertas no Telegram, defina também `TELEGRAM_BOT_TOKEN` e `TELEGRAM_CHAT_ID`.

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
- Montar observabilidade: logs em níveis diferentes, captura automática de erros e alertas em tempo real.
- Cuidados de segurança com senha, sessão, validação de entrada, banco de dados e upload de arquivos.
