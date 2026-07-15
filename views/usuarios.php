<?php $this->layout('layout');
/** @var \CursoMVC\Model\Entidade\Usuario[] $listaUsuarios */ ?>
<main class="container w-auto h-50 pt-4">
    <h2 class="fw-bold fs-4 azul my-3">Lista de Usuários</h2>
    <div>
        <section>
            <table class="table table-striped">
                <thead class="table-dark">
                    <tr class="fw-bold">
                        <th scope="col">Usuário</th>
                        <th scope="col">Email</th>
                        <th colspan="2">Ação</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($listaUsuarios as $usuario): ?>
                        <tr>
                            <td><?= $this->e($usuario->id); ?></td>
                            <td><?= $this->e($usuario->getEmail()); ?></td>
                            <td><a href="/editar-usuario?id=<?= $this->e($usuario->id); ?>"><i class="fa-solid fa-pen-to-square"></i></a></td>
                            <td><a onclick="confirmaExcluir(<?= $this->e($usuario->id); ?>)" href="#" class="excluir"><i class="fa-solid fa-trash"></i></a></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <a class="btn botao-azul fs-6" href="/cadastro">Cadastrar Usuário</a>
        </section>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    const excluir = document.getElementsByClassName('excluir');

    function confirmaExcluir(id) {
        Swal.fire({
            title: "Tem certeza que deseja excluir?",
            text: "Não será possível reverter essa ação!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#25962f",
            cancelButtonColor: "#d33",
            confirmButtonText: "Excluir!"
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = '/remover-usuario?id=' + id;
            }
        });
    }
</script>