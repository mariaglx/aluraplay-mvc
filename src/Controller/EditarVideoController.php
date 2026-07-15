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

class EditarVideoController implements RequestHandlerInterface
{
    use FlashMessages;

    public function __construct(private VideoRepositorio $repositorio, private LoggerInterface $logger) {}

    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        try {
            $queryParams = $request->getQueryParams();
            $bodyParams = $request->getParsedBody();
            $id = filter_var($queryParams['id'], FILTER_VALIDATE_INT);
            $url = filter_var($bodyParams['url'], FILTER_VALIDATE_URL);
            $titulo = filter_var($bodyParams['titulo']);

            if ($id === false || $id === null || $url === false || $titulo == false) {
                $this->flashMessage(['text' => 'Não foi possível atualizar o vídeo', 'type' => 'error']);
                return new Response(302, ['Location' => '/editar-video?id=' . $id]);
            }

            $videoAntigo = $this->repositorio->buscar($id);
            $dadosAntigos = $videoAntigo->toArray();

            $video = new Video($url, $titulo);
            $video->setId($id);

            if ($_FILES['imagem']['error'] === UPLOAD_ERR_OK) {
                $finfo = new \finfo(FILEINFO_MIME_TYPE);
                $mimeType = $finfo->file($_FILES['imagem']['tmp_name']);

                if (str_starts_with($mimeType, 'image/')) {
                    $nomeSeguroImagem = uniqid('upload') . '-' . pathinfo($_FILES['imagem']['name'], PATHINFO_BASENAME);
                    move_uploaded_file(
                        $_FILES['imagem']['tmp_name'],
                        __DIR__ . '/../../public/img/uploads/' . $nomeSeguroImagem
                    );
                    $video->setPathImagem($nomeSeguroImagem);
                }
            }

            $this->repositorio->getPdo()->beginTransaction();
            $this->repositorio->editar($video);
            $this->repositorio->getPdo()->commit();

            $this->flashMessage(['text' => 'Vídeo atualizado!', 'type' => 'success']);

            // LOG
            $this->logger->info("Video $id foi atualizado.", ['antes' => $dadosAntigos, 'depois' => $video->toArray()]);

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
