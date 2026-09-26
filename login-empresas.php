
<!DOCTYPE html>

<html lang="pt-BR">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - Finza</title>

    <link rel="stylesheet" href="css/loginUsu.css">

</head>

<body>

    <main class="login-container">

        <section class="login-box">

            <!-- LOGO -->
            <div class="logo">

                <img
                    src="img/logo-finza.png"
                    alt="Finza"
                >

            </div>


            <p class="subtitulo">
                Login Empresa
            </p>


            <!-- FORMULÁRIO -->
            <form action="backend/login.php" method="POST">



                <!-- EMPRESA ID -->
                <div class="campo">

                    <label for="empresa_id">
                        ID da Empresa
                    </label>

                    <input
                        type="number"
                        id="empresa_id"
                        name="empresa_id"
                        placeholder="Digite o ID da empresa"
                    >

                </div>


                <!-- USUÁRIO ID -->
                <div class="campo">

                    <label for="usuario_id">
                        ID do Usuário
                    </label>

                    <input
                        type="number"
                        id="usuario_id"
                        name="usuario_id"
                        placeholder="Digite o ID do usuário"
                    >

                </div>


                <!-- NOME -->
                <div class="campo">

                    <label for="nome">
                        Nome
                    </label>

                    <input
                        type="text"
                        id="nome"
                        name="nome"
                        placeholder="Digite seu nome"
                    >

                </div>


                <!-- FUNÇÃO -->
                <div class="campo">

                    <label for="funcao">
                        Função
                    </label>

                    <input
                        type="text"
                        id="funcao"
                        name="funcao"
                        placeholder="Digite sua função"
                    >

                </div>




                <!-- BOTÃO -->
                <button
                    type="submit"
                    class="btn-login"
                >
                    Entrar
                </button>


            </form>


            <!-- CADASTRO -->
            <p class="cadastro">

                Ainda não possui uma conta?

                <a href="cadastro-usuario.php">
                    Cadastre-se
                </a>

            </p>


        </section>

    </main>

</body>

</html>

