<?php

namespace CursoMVC\Model\Entidade;

use InvalidArgumentException;

class Video
{
    public readonly string $url;
    public readonly int $id;
    private ?string $pathImagem = null;

    public function __construct(
        string $url,
        public readonly string $titulo,
    ) {
        $this->setUrl($url);
    }

    public function toArray(): array
    {
        return ['id' => $this->id, 'url' => $this->url, 'titulo' => $this->titulo, 'path_imagem' => $this->pathImagem];
    }

    private function setUrl(string $url): void
    {   // para validar url
        if (filter_var($url, FILTER_VALIDATE_URL) === false) {
            throw new InvalidArgumentException();
        }
        $this->url = $url;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function setPathImagem(string $pathImagem): void
    {
        $this->pathImagem = $pathImagem;
    }

    public function getPathImagem(): ?string
    {
        return $this->pathImagem;
    }

    public function getid(): int
    {
        return $this->id;
    }
}
