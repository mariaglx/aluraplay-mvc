<?php

namespace CursoMVC\Controller;

use CursoMVC\Helper\FlashMessages;
use CursoMVC\Model\Repositorio\UsuarioRepositorio;
use Nyholm\Psr7\Response;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;
use Psr\Log\LoggerInterface;

class EditarUsuarioController implements RequestHandlerInterface
{
    use FlashMessages;

    public function __construct(private UsuarioRepositorio $repositorio, private LoggerInterface $logger) {}

    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        try {
            $queryParams = $request->getQueryParams();
            $bodyParams = $request->getParsedBody();
            
            $id = filter_var($queryParams['id'], FILTER_VALIDATE_INT);
            $email = filter_var($bodyParams['email'], FILTER_VALIDATE_EMAIL);

            if ($id === false || $id === null || $email === false) {
                $this->flashMessage(['text' => 'Email inválido', 'type' => 'error']);
                return new Response(302, ['Location' => '/editar-usuario?id=' . $id]);
            }

            $usuarioAntigo = $this->repositorio->buscarPorId($id);
            $dadosAntigos = $usuarioAntigo->toArray();

            $usuario = $this->repositorio->buscarPorId($id);
            $usuario->setEmail($email);

            $this->repositorio->getPdo()->beginTransaction();
            $this->repositorio->editar($usuario);
            $this->repositorio->getPdo()->commit();

            $this->flashMessage(['text' => 'Usuário atualizado!', 'type' => 'success']);

            // LOG
            $this->logger->info("Usuário $id foi atualizado.", ['antes' => $dadosAntigos, 'depois' => $usuario->toArray()]);

            return new Response(302, ['Location' => '/usuarios']);
        } catch (\Exception $e) {
            if ($this->repositorio->getPdo()->inTransaction()) {
                $this->repositorio->getPdo()->rollback();
            }
            $this->flashMessage(['text' => 'Não foi possível realizar a operação!', 'type' => 'error']);
            return new Response(302, ['Location' => '/usuarios']);
        }
    }
}
