<?php include 'header.php' ?>

<div class="main-login">

    <div class="left-login">

        <h1>
            Faça <span class="login-verde">Login</span><br>

            E venha conhecer a
            <a href="home.php" class="logo-link">
                <span class="food">Food</span><span class="save">Save</span>
            </a>

            <span class="material-symbols-outlined icon">eco</span>
        </h1>
        <p class="descricao">
            Conectamos pessoas a alimentos de qualidade<br>
            e ajudamos a reduzir o desperdício todos os dias.
        </p>

        <div class="home-redirect">

            <p>
                Conheça mais sobre nosso projeto, missão e impacto sustentável.
            </p>

            <a href="home.php" class="btn-home">
                Conhecer a FoodSave
            </a>

        </div>

        <img
            src="assets/forest-animate.svg"
            class="left-login-image"
            alt="tech">

        <div class="benefits">

            <div class="benefit-item">

                <h3>🌱 Sustentável</h3>

                <p>
                    Menos desperdício, mais impacto positivo.
                </p>

            </div>

            <div class="benefit-item">

                <h3>🛡️ Seguro</h3>

                <p>
                    Seus dados protegidos com segurança.
                </p>

            </div>

            <div class="benefit-item">

                <h3>✅ Confiável</h3>

                <p>
                    Mais de 1.000 usuários já utilizam.
                </p>

            </div>

        </div>

    </div>

    <div class="right-login">

        <div class="card-login">

            <a href="home.php" class="logo-link">

                <h1>
                    <span class="food">Food</span><span class="save">Save</span>
                </h1>

            </a>

            <div class="welcome-text">

                <h2>
                    Bem-vindo de volta!
                </h2>

                <p>
                    Faça login para continuar
                </p>

            </div>

            <form method="POST" action="functions.php">

                <input
                    type="hidden"
                    name="action"
                    value="login">

                <div class="textfield">

                    <label>
                        E-mail
                    </label>

                    <input
                        type="email"
                        name="email"
                        placeholder="Digite seu E-mail"
                        required>

                </div>

                <div class="textfield">

                    <label>
                        Senha
                    </label>

                    <input
                        type="password"
                        name="senha"
                        placeholder="Digite sua Senha"
                        required>

                    <div class="forgot-password">

                        <a href="esqueci-senha.php">
                            Esqueci a senha
                        </a>

                    </div>

                </div>

                <button
                    type="submit"
                    class="btn-login">

                    Login

                </button>

            </form>

            <p class="cadastro-link">

                Não tem conta?

                <a href="cadastro-restaurante.php">
                    Cadastre-se
                </a>

            </p>

        </div>

    </div>

</div>
<?php include 'footer.php' ?>