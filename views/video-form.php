<?php $this->layout('layout');
/** @var \CursoMVC\Model\Entidade\Video $video */ ?>
<main class="container w-auto h-50 pt-4">
    <form class="container__formulario" enctype="multipart/form-data" method="post">
        <h2 class="formulario__titulo">Envie um vídeo!</h2>
        <div class="formulario__campo">
            <label class="campo__etiqueta" for="url">Link embed</label>
            <input name="url" value="<?= $this->e($video?->url); ?>" class="campo__escrita" required
                placeholder="Por exemplo: https://www.youtube.com/embed/FAY1K2aUg5g" id='url' />
        </div>

        <div class="formulario__campo">
            <label class="campo__etiqueta" for="titulo">Titulo do vídeo</label>
            <input name="titulo" value="<?= $this->e($video?->titulo); ?>" class="campo__escrita" required placeholder="Neste campo, dê o nome do vídeo"
                id='titulo' />
        </div>
        <div class="formulario__campo">
            <label class="campo__etiqueta" for="imagem">Imagem do vídeo</label>
            <input name="imagem" class="campo__escrita"
                id='imagem' type="file" accept="image/*" />
        </div>
        <input class="formulario__botao" type="submit" value="Enviar" />
        <a class="botao-voltar" href="../index.php">Voltar para página</a>
    </form>
</main>