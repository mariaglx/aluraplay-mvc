<?php

namespace CursoMVC\Controller;

use CursoMVC\Helper\FlashMessages;
use CursoMVC\Model\Repositorio\UsuarioRepositorio;
use Nyholm\Psr7\Response;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;
use Psr\Log\LoggerInterface;

class RemoverUsuarioController implements RequestHandlerInterface
{
    use FlashMessages;

    public function __construct(private UsuarioRepositorio $repositorio, private LoggerInterface $logger) {}

    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        try {
            $queryParams = $request->getQueryParams();
            $id = filter_var($queryParams['id'], FILTER_VALIDATE_INT);
            if ($id === false || $id === null) {
                $this->flashMessage(['text' => 'Não foi possível excluir o usuário!', 'type' => 'error']);
                return new Response(302, ['Location' => '/usuarios']);
            }

            $usuario = $this->repositorio->buscarPorId($id);

            $this->repositorio->getPdo()->beginTransaction();
            $this->repositorio->deletar($id);
            $this->repositorio->getPdo()->commit();

            $this->flashMessage(['text' => 'Usuário excluído!', 'type' => 'success']);

            // LOG
            $this->logger->info("Usuário $id excluído", ['usuario' => $usuario->toArray()]);

            return new Response(302, ['Location' => '/usuarios']);
        } catch (\Exception $e) {
            if ($this->repositorio->getPdo()->inTransaction()) {
                $this->repositorio->getPdo()->rollback();
            }
            $this->flashMessage(['text' => 'Não foi possível realizar a operação!', 'type' => 'error']);
            $this->logger->alert($e->getMessage());
            return new Response(302, ['Location' => '/usuarios']);
        }
    }
}
