<?php

namespace CursoMVC\Model\Repositorio;

use CursoMVC\Model\Entidade\Video;
use PDO;

class VideoRepositorio
{
    public function __construct(private PDO $pdo) {}

    public function getPdo(): PDO
    {
        return $this->pdo;
    }

    public function adicionar(Video $video): bool
    {
        $sql = 'INSERT INTO videos (url, titulo, path_imagem) VALUES (:url, :titulo, :pathImagem);';
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':url', $video->url);
        $stmt->bindValue(':titulo', $video->titulo);
        $stmt->bindValue(':pathImagem', $video->getPathImagem());

        $resultado = $stmt->execute();

        $id = $this->pdo->lastInsertId();
        $video->setId(intval($id));

        return $resultado;
    }

    public function editar(Video $video): bool
    {
        $atualizaSqlImagem = '';
        if ($video->getPathImagem() !== null) {
            $atualizaSqlImagem = ', path_imagem = :pathImagem';
        }
        $sql = "UPDATE videos SET url = :url, titulo = :titulo $atualizaSqlImagem WHERE id = :id;";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':url', $video->url);
        $stmt->bindValue(':titulo', $video->titulo);
        $stmt->bindValue(':id', $video->id, PDO::PARAM_INT);

        if ($video->getPathImagem()!== null){
             $stmt->bindValue(':pathImagem', $video->getPathImagem());
        }
        return $stmt->execute();
    }

    public function deletar(int $id): bool
    {
        $sql = 'DELETE FROM videos WHERE id = :id;';
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':id', $id);

        return $stmt->execute();
    }

    public function todos(): array
    {
        $listaVideos = $this->pdo
            ->query('SELECT * FROM videos;')
            ->fetchAll(\PDO::FETCH_ASSOC);

        return array_map(
            $this->preencherVideo(...),
            $listaVideos
        );
    }

    public function buscar(int $id)
    {
        $sql = 'SELECT * FROM videos WHERE id = :id;';
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        return $this->preencherVideo($stmt->fetch(PDO::FETCH_ASSOC));
    }

    private function preencherVideo(array $dadosVideo)
    {
        $video = new Video($dadosVideo['url'], $dadosVideo['titulo']);
        $video->setId($dadosVideo['id']);

        if ($dadosVideo['path_imagem'] !== null) {
            $video->setPathImagem($dadosVideo['path_imagem']);
        }

        return $video;
    }
}
