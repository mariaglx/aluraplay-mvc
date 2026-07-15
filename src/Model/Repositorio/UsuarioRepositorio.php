<?php

namespace CursoMVC\Model\Repositorio;

use CursoMVC\Model\Entidade\Usuario;
use PDO;

class UsuarioRepositorio
{
    public function __construct(private PDO $pdo) {}

    public function getPdo(): PDO
    {
        return $this->pdo;
    }

    public function cadastrar(string $email, string $senha): Usuario
    {
        $senhaHash = password_hash($senha, PASSWORD_ARGON2ID);

        $sql = 'INSERT INTO usuarios (email, senha) VALUES (:email, :senha);';
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':email', $email);
        $stmt->bindValue(':senha', $senhaHash);

        $resultado = $stmt->execute();

        $id = $this->pdo->lastInsertId();
        $usuario = new Usuario ($email, $senhaHash);
        $usuario->setId($id);
        
        return $usuario;
    }

    public function buscar(string $email)
    {
        $sql = ('SELECT * FROM usuarios WHERE email = :email;');
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':email', $email);
        $stmt->execute();

        $dadosUsuario = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($dadosUsuario !== false) {
            return $this->preencherUsuario($dadosUsuario);
        }
    }

    public function buscarPorId(int $id)
    {
        $sql = ('SELECT * FROM usuarios WHERE id = :id;');
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':id', $id);
        $stmt->execute();

        $dadosUsuario = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($dadosUsuario !== false) {
            return $this->preencherUsuario($dadosUsuario);
        }
    }

    public function buscarTodos(): array
    {
        $listaUsuarios = $this->pdo
            ->query('SELECT * FROM usuarios;')
            ->fetchAll(\PDO::FETCH_ASSOC);

        return array_map(
            $this->preencherUsuario(...),
            $listaUsuarios
        );
    }

    public function editar(Usuario $usuario)
    {
        $sql = 'UPDATE usuarios SET email = :email WHERE id = :id;';
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':email', $usuario->getEmail());
        $stmt->bindValue(':id', $usuario->id, PDO::PARAM_INT);

        return $stmt->execute();
    }

    public function senhaRehash(int $id, string $senha)
    {
        $sql = 'UPDATE usuarios SET senha = :senha WHERE id = :id;';
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':senha', password_hash($senha, PASSWORD_ARGON2ID));
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
    }

    public function deletar(int $id): bool
    {
        $sql = 'DELETE FROM usuarios WHERE id = :id;';
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':id', $id);

        return $stmt->execute();
    }

    public function preencherUsuario(array $dadosUsuario): Usuario
    {
        $usuario = new Usuario($dadosUsuario['email'], $dadosUsuario['senha']);
        $usuario->setId($dadosUsuario['id']);
        return $usuario;
    }
}
