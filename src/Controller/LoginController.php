<?php

namespace CursoMVC\Controller;

use CursoMVC\Helper\FlashMessages;
use CursoMVC\Model\Repositorio\UsuarioRepositorio;
use Nyholm\Psr7\Response;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;
use Psr\Log\LoggerInterface;

class LoginController implements RequestHandlerInterface
{
    use FlashMessages;

    public function __construct(private UsuarioRepositorio $repositorio, private LoggerInterface $logger) {}

    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        $bodyParams = $request->getParsedBody();
        $email = filter_var($bodyParams['email'], FILTER_VALIDATE_EMAIL);
        $senha = filter_var($bodyParams['senha']);

        if ($email === false || $email === null) {
            $this->flashMessage(['text' => 'Usuário ou senha inválidos', 'type' => 'error']);
            return new Response(302, ['Location' => '/login']);
        }
        $usuario = $this->repositorio->buscar($email);

        if ($usuario === null || !$usuario->senhaCorreta($senha)) {
            $this->flashMessage(['text' => 'Usuário ou senha inválidos', 'type' => 'error']);
            return new Response(302, ['Location' => '/login']);
        }

        if (password_needs_rehash($usuario->getSenhaHash(), PASSWORD_ARGON2ID)) {
            $this->repositorio->senhaRehash($usuario->id, $senha);
        }

        $_SESSION['logado'] = true;

        // LOG
        $this->logger->info('Login Efetuado', ['login' => $usuario->toArray()]);

        return new Response(302, ['Location' => '/']);
    }
}
