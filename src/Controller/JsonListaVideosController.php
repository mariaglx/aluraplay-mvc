<?php

namespace CursoMVC\Controller;

use CursoMVC\Model\Entidade\Video;
use CursoMVC\Model\Repositorio\VideoRepositorio;
use Nyholm\Psr7\Response;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;

class JsonListaVideosController implements RequestHandlerInterface
{
    public function __construct(private VideoRepositorio $repositorio) {}

    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        $listaVideos = array_map(function (Video $video): array {
            return [
                'url' => $video->url,
                'titulo' => $video->titulo,
                'path_imagem' => '/img/uploads/' . $video->getPathImagem(),
            ];
        }, $this->repositorio->todos());

        return new Response(200, ['Content-Type' => 'application/json'], json_encode($listaVideos));
    }
}
