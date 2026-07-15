<?php $this->layout('layout');
/** @var \CursoMVC\Model\Entidade\Video[] $listaVideos */
?>
<ul class="videos__container">
    <?php foreach ($listaVideos as $video): ?>
        <?php if (str_starts_with($video->url, 'http')): ?>
            <li class="videos__item">
                <?php if ($video->getPathImagem() !== null): ?>
                    <a href="<?= $this->e($video->url); ?>">
                        <img src="./img/uploads/<?= $video->getPathImagem(); ?>" width="100%" height="72%">
                    </a>
                <?php else: ?>
                    <iframe width="100%" height="72%" src="<?= $video->url; ?>"></iframe>
                <?php endif; ?>
                <div class="descricao-video">
                    <img src="./img/logo.png" alt="logo canal alura">
                    <h3><?= $this->e($video->titulo); ?></h3>
                    <div class="acoes-video">
                        <a href="/editar-video?id=<?= $this->e($video->id); ?>">Editar</a>

                        <a class="excluir" onclick="confirmaExcluir(<?= $this->e($video->id); ?>)" href="#">Excluir</a>
                    </div>
                </div>
            </li>
        <?php endif; ?>
    <?php endforeach; ?>
</ul>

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
                window.location.href = '/remover-video?id=' + id;
            }
        });
    }
</script>