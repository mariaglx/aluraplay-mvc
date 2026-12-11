<?php

namespace CursoMVC\Controller;

use CursoMVC\Helper\FlashMessages;
use CursoMVC\Model\Repositorio\VideoRepositorio;
use Nyholm\Psr7\Response;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;
use Psr\Log\LoggerInterface;

class RemoverVideoController implements RequestHandlerInterface
{
    use FlashMessages;

    public function __construct(private VideoRepositorio $repositorio, private LoggerInterface $logger) {}

    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        try {
            $queryParams = $request->getQueryParams();
            $id = filter_var($queryParams['id'], FILTER_VALIDATE_INT);
            if ($id === false || $id === null) {
                $this->flashMessage(['text' => 'Não foi possível excluir o vídeo!', 'type' => 'error']);
                return new Response(302, ['Location' => '/']);
            }

            $video = $this->repositorio->buscar($id);

            $this->repositorio->getPdo()->beginTransaction();
            $this->repositorio->deletar($id);
            $this->repositorio->getPdo()->commit();

            $this->flashMessage(['text' => 'Vídeo excluído!', 'type' => 'success']);

            // LOG
            $this->logger->info("Video $id excluído", ['video' => $video->toArray()]);
            
            return new Response(302, ['Location' => '/']);
        } catch (\Exception $e) {
            if ($this->repositorio->getPdo()->inTransaction()) {
                $this->repositorio->getPdo()->rollback();
            }
            $this->flashMessage(['text' => 'Não foi possível realizar a operação!', 'type' => 'error']);
            return new Response(302, ['Location' => '/']);
        }
    }
}
