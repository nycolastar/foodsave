<?php
require_once 'config.php';
$pdo = mysql_pdo_conn();

$token = $_GET['token'] ?? '';
$tokenValido = false;
$tokenExpirado = false;

if ($token) {
    $stmt = $pdo->prepare("SELECT * FROM recuperacao_senha WHERE token = ? AND usado = 0 AND expira_em > NOW()");
    $stmt->execute([$token]);
    $registro = $stmt->fetch();

    if ($registro) {
        $tokenValido = true;
    } else {
        $stmt2 = $pdo->prepare("SELECT * FROM recuperacao_senha WHERE token = ?");
        $stmt2->execute([$token]);
        if ($stmt2->fetch()) $tokenExpirado = true;
    }
}
?>
<?php include 'header.php' ?>

<div class="main-login">

    <div class="left-login">
        <h1>
            Nova <span class="login-verde">Senha</span><br>
            Para acessar a
            <a href="home.php" class="logo-link">
                <span class="food">Food</span><span class="save">Save</span>
            </a>
            <span class="material-symbols-outlined icon">eco</span>
        </h1>
        <p class="descricao">Escolha uma senha segura para<br>proteger sua conta.</p>
        <img src="assets/forest-animate.svg" class="left-login-image" alt="nova senha">
    </div>

    <div class="right-login">
        <div class="card-login">

            <a href="home.php" class="logo-link">
                <h1><span class="food">Food</span><span class="save">Save</span></h1>
            </a>

            <div class="welcome-text">
                <h2>Redefinir senha</h2>
                <p>Digite sua nova senha abaixo.</p>
            </div>

            <?php if (isset($_SESSION['erro_recuperacao'])): ?>
                <div class="alerta alerta-erro">
                    ❌ <?php echo htmlspecialchars($_SESSION['erro_recuperacao']); unset($_SESSION['erro_recuperacao']); ?>
                </div>
            <?php endif; ?>

            <?php if (!$token || (!$tokenValido && !$tokenExpirado)): ?>
                <div class="alerta alerta-erro">❌ Link inválido. Solicite um novo link de recuperação.</div>
                <p class="cadastro-link"><a href="esqueci-senha.php">Solicitar novo link</a></p>

            <?php elseif ($tokenExpirado): ?>
                <div class="alerta alerta-erro">⏰ Este link expirou (válido por 1 hora). Solicite um novo.</div>
                <p class="cadastro-link"><a href="esqueci-senha.php">Solicitar novo link</a></p>

            <?php else: ?>
                <form method="POST" action="functions.php">
                    <input type="hidden" name="action" value="redefinirSenha">
                    <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">

                    <div class="textfield">
                        <label>Nova senha</label>
                        <input type="password" name="senha" placeholder="Digite sua nova senha" minlength="6" required>
                    </div>

                    <div class="textfield">
                        <label>Confirmar nova senha</label>
                        <input type="password" name="confirmar_senha" placeholder="Confirme sua nova senha" minlength="6" required>
                    </div>

                    <button type="submit" class="btn-login btn-recuperar">
                        Salvar nova senha
                    </button>
                </form>
            <?php endif; ?>

            <p class="cadastro-link"><a href="index.php">Voltar para o login</a></p>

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
