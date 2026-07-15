<?php

namespace CursoMVC\Controller;

use CursoMVC\Model\Entidade\Video;
use CursoMVC\Model\Repositorio\VideoRepositorio;
use Nyholm\Psr7\Response;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;

class JsonNovoVideoController implements RequestHandlerInterface
{
    public function __construct(private VideoRepositorio $repositorio) {}

    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        $request = $request->getBody()->getContents();
        $dadosVideos = json_decode($request, true);
        $video = new Video($dadosVideos['url'], $dadosVideos['titulo']);
        $this->repositorio->adicionar($video);

        return new Response(201);
    }
}
