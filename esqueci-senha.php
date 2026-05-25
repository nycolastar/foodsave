<?php include 'header.php' ?>

<div class="main-login">

    <div class="left-login">

        <h1>
            Recupere seu <span class="login-verde">Acesso</span><br>
            E volte a usar a
            <a href="home.php" class="logo-link">
                <span class="food">Food</span><span class="save">Save</span>
            </a>
            <span class="material-symbols-outlined icon">eco</span>
        </h1>

        <p class="descricao">
            Digite seu e-mail cadastrado e enviaremos<br>
            um link para redefinir sua senha.
        </p>

        <img src="assets/forest-animate.svg" class="left-login-image" alt="recuperar senha">

    </div>

    <div class="right-login">

        <div class="card-login">

            <a href="home.php" class="logo-link">
                <h1><span class="food">Food</span><span class="save">Save</span></h1>
            </a>

            <div class="welcome-text">
                <h2>Esqueceu sua senha?</h2>
                <p>Sem problema! Informe seu e-mail abaixo.</p>
            </div>

            <?php if (isset($_SESSION['erro_recuperacao'])): ?>
                <div class="alerta alerta-erro">
                    ❌ <?php echo htmlspecialchars($_SESSION['erro_recuperacao']); unset($_SESSION['erro_recuperacao']); ?>
                </div>
            <?php endif; ?>

            <?php if (isset($_SESSION['sucesso_recuperacao'])): ?>
                <div class="alerta alerta-sucesso">
                    ✅ <?php echo htmlspecialchars($_SESSION['sucesso_recuperacao']); unset($_SESSION['sucesso_recuperacao']); ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="functions.php">
                <input type="hidden" name="action" value="esqueciSenha">

                <div class="textfield">
                    <label>E-mail cadastrado</label>
                    <input type="email" name="email" placeholder="Digite seu E-mail" required>
                </div>

                <button type="submit" class="btn-login btn-recuperar">
                    Enviar link de recuperação
                </button>

            </form>

            <p class="cadastro-link">
                Lembrou a senha? <a href="index.php">Fazer login</a>
            </p>

        </div>

    </div>

</div>

<style>
.btn-recuperar {
    text-transform: none !important;
    letter-spacing: 0 !important;
    font-size: 15px !important;
    font-weight: 600 !important;
}
.alerta {
    padding: 12px 16px;
    border-radius: 8px;
    margin-bottom: 16px;
    font-size: 14px;
    font-weight: 500;
}
.alerta-erro {
    background: #fdecea;
    color: #c62828;
    border: 1px solid #f5c6cb;
}
.alerta-sucesso {
    background: #e8f5e9;
    color: #2E7D32;
    border: 1px solid #c3e6cb;
}
</style>

<?php include 'footer.php' ?>
