<?php $this->layout('layout');
/** @var \CursoMVC\Model\Entidade\Usuario $usuario */ ?>
<main class="container w-auto h-50 pt-5">
    <form id="cadastro" class="text-start d-flex flex-column justify-content-center align-items-center" method="post" action="<?= $usuario ? '/editar-usuario?id=' . $usuario->id : '/cadastro'; ?>">
        <h2 class="text-center fw-bold fs-4 azul"><?= $usuario ? 'Editar usuário' : 'Cadastrar usuário'; ?></h2>
        <div class="formulario__campo fs-6">
            <label class="campo__etiqueta" for="usuario">E-mail</label>
            <input name="email" type="email" class="campo__escrita" required
                placeholder="Digite seu e-mail" id='usuario' value="<?= $usuario ? $usuario->getEmail() : ''; ?>" />
        </div>
        <?php if (!$usuario): ?>
            <div class="formulario__campo fs-6">
                <label class="campo__etiqueta" for="senha">Senha</label>
                <input type="password" name="senha" class="campo__escrita" required placeholder="Digite sua senha"
                    id='senha' />
            </div>

            <div class="formulario__campo fs-6">
                <label class="campo__etiqueta" for="senha">Confirme sua senha</label>
                <input type="password" name="confirma" class="campo__escrita" required placeholder="Digite sua senha novamente"
                    id='confirma_senha' />
                <span id="senha_erro" class="campo__escrita text-danger fs-6 error pt-3"></span>
            </div>
        <?php endif; ?>
        <div><input id="enviar" class="btn botao-azul" type="submit" value="Criar" /></div>
    </form>
</main>

<script>
    const senhaInput = document.getElementById("senha")
    const confirmaInput = document.getElementById("confirma_senha")
    const enviar = document.getElementById('enviar');

    senhaInput.addEventListener('input', validaCadastro);
    confirmaInput.addEventListener('input', validaCadastro);

    function validaCadastro() {
        const senha = senhaInput.value;
        const confirma = confirmaInput.value;
        const erro = document.getElementById("senha_erro");

        if (senha === "" && confirma === "") {
            erro.textContent = "";
            erro.classList.remove('text-danger', 'text-success');
            return
        }
        if (senha !== confirma) {
            erro.textContent = "Senhas não conferem";
            erro.classList.remove("text-success");
            erro.classList.add("text-danger");
            valido = false;
            enviar.disabled = true;
        } else {
            erro.textContent = "Senhas conferem";
            erro.classList.remove("text-danger");
            erro.classList.add("text-success");
            enviar.disabled = false;
        }
    }
</script>