<?php

namespace CursoMVC\Controller;

use CursoMVC\Helper\FlashMessages;
use CursoMVC\Model\Entidade\Video;
use CursoMVC\Model\Repositorio\VideoRepositorio;
use Nyholm\Psr7\Response;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;
use Psr\Log\LoggerInterface;

class NovoVideoController implements RequestHandlerInterface
{
    use FlashMessages;

    public function __construct(private VideoRepositorio $repositorio, private LoggerInterface $logger) {}

    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        try {
            $bodyParams = $request->getParsedBody();
            $url = filter_var($bodyParams['url'], FILTER_VALIDATE_URL);
            $titulo = filter_var($bodyParams['titulo']);

            if ($url === false || $titulo == false) {
                $this->flashMessage(['text' => 'Url Inválida!', 'type' => 'error']);
                return new Response(302, ['Location' => '/novo-video']);
            }

            $video = new Video($url, $titulo);

            if ($_FILES['imagem']['error'] === UPLOAD_ERR_OK) {
                $finfo = new \finfo(FILEINFO_MIME_TYPE);
                $mimeType = $finfo->file($_FILES['imagem']['tmp_name']);

                if (str_starts_with($mimeType, 'imagem/')) {
                    $nomeSeguroImagem = uniqid('upload') . '-' . pathinfo($_FILES['imagem']['name'], PATHINFO_BASENAME);
                    move_uploaded_file(
                        $_FILES['imagem']['tmp_name'],
                        __DIR__ . '/../../public/img/uploads/' . $nomeSeguroImagem
                    );
                    $video->setPathImagem($nomeSeguroImagem);
                }
            }

            $this->repositorio->getPdo()->beginTransaction();
            $this->repositorio->adicionar($video);
            $this->repositorio->getPdo()->commit();

            $this->flashMessage(['text' => 'Video inserido!', 'type' => 'success']);

            // LOG
            $this->logger->info("Video incluído", ['id' => $video->getId(), 'dados' => $video->toArray()]);

            return new Response(302, ['Location' => '/']);
        } catch (\Exception $e) {
            if ($this->repositorio->getPdo()->inTransaction()) {
                $this->repositorio->getPdo()->rollBack();
            }
            $this->flashMessage(['text' => 'Não foi possível realizar a operação!', 'type' => 'error']);
            return new Response(302, ['Location' => '/']);
        }
    }
}
