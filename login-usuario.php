<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - Finza</title>

    <link rel="stylesheet" href="css/finza.css">
    <link rel="stylesheet" href="css/auth.css">
</head>

<body>

    <main class="auth">
        <div class="auth-card">

            <!-- LOGO -->
            <div class="auth-logo">
                <img src="img/finza-branco.png" alt="Finza">
            </div>

            <!-- FORMULÁRIO -->
            <form action="backend/login.php" method="POST">
                <?php if (isset($_GET["erro"])): ?>
                 <div class="auth-erro">
                     E-mail ou senha incorretos. Tente novamente.
                </div>
                <?php endif; ?>

                <!-- E-MAIL -->
                <div class="campo">

                    <label for="email">
                        E-mail
                    </label>

                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        placeholder="Digite seu e-mail" 
                        required
                    >

                </div>

                <!-- SENHA -->
                <div class="campo">

                    <label for="senha">
                        Senha
                    </label>

                    <div class="senha-container">

                        <input 
                            type="password" 
                            id="senha" 
                            name="senha" 
                            placeholder="Digite sua senha" 
                            minlength="6"
                            autocomplete="current-password" 
                            required
                        >

                        <button 
                            type="button" 
                            id="mostrarSenha" 
                            class="mostrar-senha"
                        >
                            Mostrar
                        </button>

                    </div>

                    <a href="#" class="auth-esqueci">Esqueceu a senha?</a>

                </div>

                <!-- BOTÃO ENTRAR -->
                <button 
                    type="submit" 
                    class="btn btn-primary btn-bloco"
                >
                    Entrar
                </button>

                <!-- CADASTRO -->
                <div class="auth-link">

                    <p>
                        Ainda não possui uma conta?

                        <a href="cadastro-usuario.php">
                            Cadastre-se
                        </a>
                    </p>

                </div>

            </form>

        </div>
    </main>

    <!-- JAVASCRIPT -->
    <script src="js/login.js"></script>

</body>

</html>