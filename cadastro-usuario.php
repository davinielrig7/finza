    <!DOCTYPE html>
    <html lang="pt-BR">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title>Cadastro | Finza</title>

        <link rel="stylesheet" href="css/cadastro.css">
    </head>

    <body>

        <main class="container">

            <section class="cadastro-card">

                <!-- LOGO -->
                <div class="logo-container">
                    <img src="img/logo-finza.png" alt="Logo Finza">
                </div>

                <!-- TÍTULO -->
                <div class="titulo">
                    <h1>Crie sua conta</h1>

                    <p>
                        Comece a cuidar melhor da sua vida financeira.
                    </p>
                </div>

                <!-- FORMULÁRIO -->
                <form
                    action="backend/cadastro.php"
                    method="POST"
                    id="formCadastro"
                >

                    <!-- =========================
                        DADOS DO USUÁRIO
                    ========================== -->

                    <!-- NOME -->
                    <div class="campo">

                        <label for="nome">
                            Nome
                        </label>

                        <input
                            type="text"
                            id="nome"
                            name="nome"
                            placeholder="Digite seu nome completo"
                            autocomplete="name"
                            required
                        >

                        <span
                            class="erro"
                            id="erroNome"
                        ></span>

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
                            placeholder="Digite seu e-mail"
                            autocomplete="email"
                            required
                        >

                        <span
                            class="erro"
                            id="erroEmail"
                        ></span>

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

                        <span
                            class="erro"
                            id="erroSenha"
                        ></span>

                    </div>


                    <!-- =========================
                        DADOS DA EMPRESA
                    ========================== -->

                    <!-- NOME DA EMPRESA -->
                    <div class="campo">

                        <label for="nome_empresa">
                            Nome da empresa
                        </label>

                        <input
                            type="text"
                            id="nome_empresa"
                            name="empresa"
                            placeholder="Digite o nome da empresa"
                            autocomplete="organization"
                            required
                        >

                        <span
                            class="erro"
                            id="erroEmpresa"
                        ></span>

                    </div>


                    <!-- CNPJ -->
                    <div class="campo">

                        <label for="cnpj">

                            CNPJ

                            <span class="obrigatorio">
                                (obrigatório)
                            </span>

                        </label>

                        <input
                            type="text"
                            id="cnpj"
                            name="cnpj"
                            placeholder="00.000.000/0000-00"
                            maxlength="18"
                            inputmode="numeric"
                            autocomplete="off"
                            required
                        >

                        <span
                            class="dica"
                            id="dicaCnpj"
                        >
                            Informe o CNPJ da empresa.
                        </span>

                        <span
                            class="erro"
                            id="erroCnpj"
                        ></span>

                    </div>


                    <!-- =========================
                        BOTÃO
                    ========================== -->

                    <button
                        type="submit"
                        class="btn-cadastrar" 
                        id="btnCadastrar"
                    >
                        Criar minha conta
                    </button>

                </form>


                <!-- =========================
                    LOGIN
                ========================== -->

                <div class="login-link">

                    <p>

                        Já possui uma conta?

                        <a href="login-empresas.php">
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