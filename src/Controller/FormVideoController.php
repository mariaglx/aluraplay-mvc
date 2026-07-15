<?php

namespace CursoMVC\Controller;

use CursoMVC\Model\Repositorio\VideoRepositorio;
use League\Plates\Engine;
use Nyholm\Psr7\Response;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;

class FormVideoController implements RequestHandlerInterface
{
    public function __construct(private VideoRepositorio $repositorio, private Engine $templates) {}

    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        $queryParams = $request->getQueryParams();
        $id = filter_var($queryParams['id'] ?? null, FILTER_VALIDATE_INT);
        $video = null;

        if ($id !== false && $id !== null) {
            $video = $this->repositorio->buscar($id);
        }

        return new Response(200, body: $this->templates->render('video-form', ['video' => $video]));
    }
}
