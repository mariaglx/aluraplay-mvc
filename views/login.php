<?php $this->layout('layout'); ?>
<main class="container w-auto h-50 pt-5">
    <form class="container__formulario" method="post">
        <h2 class="formulario__titulo">Efetue login</h2>
        <div class="formulario__campo">
            <label class="campo__etiqueta" for="usuario">E-mail</label>
            <input name="email" type="email" class="campo__escrita" required
                placeholder="Digite seu usuário" id='usuario' />
        </div>
        <div class="formulario__campo">
            <label class="campo__etiqueta" for="senha">Senha</label>
            <input type="password" name="senha" class="campo__escrita" required placeholder="Digite sua senha"
                id='senha' />
        </div>
        <input class="formulario__botao" type="submit" value="Entrar" />
    </form>
</main>