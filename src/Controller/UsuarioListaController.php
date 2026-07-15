<?php

namespace CursoMVC\Controller;

use CursoMVC\Model\Repositorio\UsuarioRepositorio;
use League\Plates\Engine;
use Nyholm\Psr7\Response;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;

class UsuarioListaController implements RequestHandlerInterface
{
    public function __construct(private UsuarioRepositorio $repositorio, private Engine $templates) {}

    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        $listaUsuarios = $this->repositorio->buscarTodos();

        return new Response(200, body: $this->templates->render('usuarios', ['listaUsuarios' => $listaUsuarios]));
    }
}
