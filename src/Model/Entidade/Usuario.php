<?php

namespace CursoMVC\Model\Entidade;

class Usuario
{
    public readonly int $id;
    private string $email;
    private string $senhaHash;

    public function __construct(string $email, string $senhaHash)
    {
        $this->setEmail($email);
        $this->senhaHash = $senhaHash;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function setEmail(string $email): void
    {
        if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            throw new \InvalidArgumentException();
        }
        $this->email = $email;
    }

    public function getEmail()
    {
        return $this->email;
    }

    public function getSenhaHash() {
        return $this->senhaHash;
    }

    public function senhaCorreta(string $senha): bool
    {
        return password_verify($senha, $this->senhaHash ?? '');
    }

    public function toArray(): array{
        return ['id' => $this->id, 'email' =>$this->email];
    }

}
