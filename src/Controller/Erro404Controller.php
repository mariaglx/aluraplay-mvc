<?php

namespace CursoMVC\Controller;

use Nyholm\Psr7\Response;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;
use Psr\Log\LoggerInterface;

class Erro404Controller implements RequestHandlerInterface
{
    public function __construct(private LoggerInterface $logger) {}

    public function handle(ServerRequestInterface $request): ResponseInterface
    {   
        $this->logger->warning('Rota não encontrada');
        return new Response(404);
        
    }
}
