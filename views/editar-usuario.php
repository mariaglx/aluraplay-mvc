<?php $this->layout('layout'); ?>
<main class="container w-auto h-50 pt-5">
    <form id="cadastro" class="text-start d-flex flex-column justify-content-center align-items-center" method="post">
        <h2 class="text-center fw-bold fs-4 azul">Editar usuário</h2>
        <div class="formulario__campo fs-6">
            <label class="campo__etiqueta" for="usuario">E-mail</label>
            <input name="email" type="email" class="campo__escrita" required
                placeholder="Digite seu e-mail" id='usuario' />
        </div>
        <div><input id="enviar" class="btn botao-azul" type="submit" value="Criar" /></div>
    </form>
</main>