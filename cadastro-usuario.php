<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro | Finza</title>
    <link rel="stylesheet" href="css/finza.css">
    <link rel="stylesheet" href="css/auth.css">
</head>

<body>

    <main class="auth">
        <section class="auth-card">

            <!-- LOGO -->
            <div class="auth-logo">
                <img src="img/finza-branco.png" alt="Logo Finza">
            </div>

            <!-- TÍTULO -->
            <div class="auth-titulo">
                <h1>Crie sua conta</h1>
                <p>
                    Comece a cuidar melhor da sua vida financeira.
                </p>
            </div>

            <!-- FORMULÁRIO -->
            <form action="backend/cadastro.php" method="POST" id="formCadastro">

                <!-- NOME DA EMPRESA -->
                <div class="campo">
                    <label for="nome">
                        Nome da empresa
                    </label>

                    <input
                        type="text"
                        id="nome"
                        name="nome"
                        placeholder="Digite o nome da empresa"
                        autocomplete="organization"
                        required
                    >

                    <span class="erro" id="erroNome"></span>
                </div>

                <!-- E-MAIL -->
                <div class="campo">
                    <label for="email">
                        E-mail
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="Digite o e-mail da empresa"
                        autocomplete="email"
                        required
                    >

                    <span class="erro" id="erroEmail"></span>
                </div>

                <!-- CNPJ -->
                <div class="campo">
                    <label for="cnpj">
                        CNPJ
                    </label>

                    <input
                        type="text"
                        id="cnpj"
                        name="cnpj"
                        placeholder="Digite o CNPJ"
                        maxlength="18"
                    >

                    <span class="erro" id="erroCnpj"></span>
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
                            autocomplete="new-password"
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

                    <span class="dica">
                        A senha deve possuir pelo menos 6 caracteres.
                    </span>

                    <span class="erro" id="erroSenha"></span>
                </div>

                <!-- CONFIRMAR SENHA -->
                <div class="campo">
                    <label for="confirmar_senha">
                        Confirmar Senha
                    </label>

                    <div class="senha-container">
                        <input
                            type="password"
                            id="confirmar_senha"
                            name="confirmar_senha"
                            placeholder="Digite a senha novamente"
                            minlength="6"
                            autocomplete="new-password"
                            required
                        >

                        <button
                            type="button"
                            id="mostrarConfirmarSenha"
                            class="mostrar-senha"
                        >
                            Mostrar
                        </button>
                    </div>

                    <span class="erro" id="erroConfirmarSenha"></span>
                </div>

                <!-- BOTÃO -->
                <button
                    type="submit"
                    class="btn btn-primary btn-bloco"
                    id="btnCadastrar"
                >
                    Criar minha conta
                </button>

            </form>

            <!-- LOGIN -->
            <div class="auth-link">
                <p>
                    Já possui uma conta?
                    <a href="login-usuario.php">
                        Entrar
                    </a>
                </p>
            </div>

        </section>

    </main>

    <!-- JAVASCRIPT -->
    <script src="js/cadastro.js"></script>

</body>

</html>

