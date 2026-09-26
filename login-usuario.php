
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - Finza</title>

    <!-- CSS separado -->
        <link rel="stylesheet" href="css/loginUsu.css">
</head>

<body>

    <div class="login-container">

        <div class="login-box">

            <div class="logo">
                <h1>FINZA</h1>
                <p>Controle suas finanças</p>
            </div>

            <h2>Login de Usuário</h2>

            <form action="" method="POST">

                <!-- ID -->
                <div class="input-group">
                    <label for="id">ID</label>

                    <input
                        type="number"
                        id="id"
                        name="id"
                        placeholder="Digite o ID"
                    >
                </div>


                <!-- NOME -->
                <div class="input-group">
                    <label for="nome">Nome</label>

                    <input
                        type="text"
                        id="nome"
                        name="nome"
                        placeholder="Digite seu nome"
                        required
                    >
                </div>


                <!-- EMAIL -->
                <div class="input-group">
                    <label for="email">E-mail</label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="Digite seu e-mail"
                        required
                    >
                </div>


                <!-- SENHA -->
                <div class="input-group">
                    <label for="senha">Senha</label>

                    <input
                        type="password"
                        id="senha"
                        name="senha"
                        placeholder="Digite sua senha"
                        required
                    >
                </div>


                <!-- CRIADO EM -->
                <div class="input-group">
                    <label for="criado_em">Criado em</label>

                    <input
                        type="datetime-local"
                        id="criado_em"
                        name="criado_em"
                    >
                </div>


                <!-- ATUALIZADO EM -->
                <div class="input-group">
                    <label for="atualizado_em">Atualizado em</label>

                    <input
                        type="datetime-local"
                        id="atualizado_em"
                        name="atualizado_em"
                    >
                </div>


                <!-- BOTÃO -->
                <button type="submit">
                    Entrar
                </button>

                 <div class="login-link">

                <p>
                    Ainda não possui uma conta?

                    <a href="login-empresas.php">
                        Cadastra-se
                    </a>
                </p>

            </div>
            </form>

        </div>

    </div>

</body>

</html>
