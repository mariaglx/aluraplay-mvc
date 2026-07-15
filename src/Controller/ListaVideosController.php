<?php

namespace CursoMVC\Controller;

use CursoMVC\Model\Repositorio\VideoRepositorio;
use League\Plates\Engine;
use Nyholm\Psr7\Response;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;

class ListaVideosController implements RequestHandlerInterface
{

    public function __construct(private VideoRepositorio $repositorio, private Engine $templates) {}

    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        $listaVideos = $this->repositorio->todos(); 

        return new Response(302, body: $this->templates->render('lista-videos', ['listaVideos' => $listaVideos]));
    }
}
