<?php

namespace CursoMVC\Controller;

use CursoMVC\Helper\FlashMessages;
use CursoMVC\Model\Repositorio\UsuarioRepositorio;
use Nyholm\Psr7\Response;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;
use Psr\Log\LoggerInterface;

class CadastrarUsuarioController implements RequestHandlerInterface
{
    use FlashMessages;

    public function __construct(private UsuarioRepositorio $repositorio, private LoggerInterface $logger) {}

    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        try {
            $bodyParams = $request->getParsedBody();
            $email = filter_var($bodyParams['email'], FILTER_VALIDATE_EMAIL);
            $senha = filter_var($bodyParams['senha']);
            $confirma = filter_var($bodyParams['confirma']);

            if ($email === false || $email === null) {
                $this->flashMessage(['text' => 'Email inválido', 'type' => 'error']);
                return new Response(302, ['Location' => '/cadastro']);
            }

            if ($senha === $confirma) {
                $this->repositorio->getPdo()->beginTransaction();
                $usuario = $this->repositorio->cadastrar($email, $senha);

                $this->repositorio->getPdo()->commit();

                $this->flashMessage(['text' => 'Usuário incluído!', 'type' => 'success']);

                // LOG
                $this->logger->info('Novo usuário incluído no sistema', ['usuario' => $usuario->toArray()]);

                return new Response(302, ['Location' => '/usuarios']);
            } else {
                $this->flashMessage(['text' => 'Não foi possível cadastrar o usuário!', 'type' => 'error']);
                return new Response(302, ['Location' => '/cadastro']);
            }
        } catch (\Exception $e) {
            echo $e->getMessage();
            if ($this->repositorio->getPdo()->inTransaction()) {
                $this->repositorio->getPdo()->rollBack();
            }
            $this->flashMessage(['text' => 'Não foi possível realizar a operação!', 'type' => 'error']);
            return new Response(302, ['Location' => '/cadastro']);
        }
    }
}
