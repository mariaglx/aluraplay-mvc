<?php

use CursoMVC\Controller\CadastrarUsuarioController;
use CursoMVC\Controller\EditarUsuarioController;
use CursoMVC\Controller\EditarVideoController;
use CursoMVC\Controller\FormCadastroController;
use CursoMVC\Controller\FormVideoController;
use CursoMVC\Controller\JsonListaVideosController;
use CursoMVC\Controller\JsonNovoVideoController;
use CursoMVC\Controller\ListaVideosController;
use CursoMVC\Controller\LoginController;
use CursoMVC\Controller\LoginFormController;
use CursoMVC\Controller\LogoutController;
use CursoMVC\Controller\NovoVideoController;
use CursoMVC\Controller\RemoverUsuarioController;
use CursoMVC\Controller\RemoverVideoController;
use CursoMVC\Controller\UsuarioListaController;

return [
    'GET|/' => ListaVideosController::class,
    'GET|/novo-video' => FormVideoController::class,
    'POST|/novo-video' => NovoVideoController::class,
    'GET|/editar-video' => FormVideoController::class,
    'POST|/editar-video' => EditarVideoController::class,
    'GET|/remover-video' => RemoverVideoController::class,
    'GET|/json-videos' => JsonListaVideosController::class,
    'POST|/videos' => JsonNovoVideoController::class,
    'GET|/login' => LoginFormController::class,
    'POST|/login' => LoginController::class,
    'GET|/logout' => LogoutController::class,
    'GET|/usuarios' => UsuarioListaController::class,
    'GET|/cadastro' => FormCadastroController::class,
    'POST|/cadastro' => CadastrarUsuarioController::class,
    'GET|/remover-usuario' => RemoverUsuarioController::class,
    'GET|/editar-usuario'=> FormCadastroController::class,
    'POST|/editar-usuario' => EditarUsuarioController::class
];
