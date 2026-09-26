// =========================================
// ELEMENTOS
// =========================================

const formCadastro = document.getElementById("formCadastro");

const nome = document.getElementById("nome");
const email = document.getElementById("email");
const senha = document.getElementById("senha");

const nomeEmpresa = document.getElementById("nome_empresa");
const cnpj = document.getElementById("cnpj");

const mostrarSenha = document.getElementById("mostrarSenha");

const erroNome = document.getElementById("erroNome");
const erroEmail = document.getElementById("erroEmail");
const erroSenha = document.getElementById("erroSenha");
const erroEmpresa = document.getElementById("erroEmpresa");
const erroCnpj = document.getElementById("erroCnpj");

const btnCadastrar = document.getElementById("btnCadastrar");


// =========================================
// MOSTRAR / OCULTAR SENHA
// =========================================

mostrarSenha.addEventListener("click", function () {

    if (senha.type === "password") {

        senha.type = "text";

        mostrarSenha.textContent = "Ocultar";

    } else {

        senha.type = "password";

        mostrarSenha.textContent = "Mostrar";
    }
});


// =========================================
// FORMATA CNPJ
// =========================================

cnpj.addEventListener("input", function () {

    let valor = cnpj.value;

    // Remove tudo que não for número
    valor = valor.replace(/\D/g, "");

    // Limita a 14 números
    valor = valor.substring(0, 14);

    // Formata:
    // 00.000.000/0000-00

    if (valor.length > 12) {

        valor = valor.replace(
            /^(\d{2})(\d{3})(\d{3})(\d{4})(\d{0,2}).*/,
            "$1.$2.$3/$4-$5"
        );

    } else if (valor.length > 8) {

        valor = valor.replace(
            /^(\d{2})(\d{3})(\d{3})(\d{0,4}).*/,
            "$1.$2.$3/$4"
        );

    } else if (valor.length > 5) {

        valor = valor.replace(
            /^(\d{2})(\d{3})(\d{0,3}).*/,
            "$1.$2.$3"
        );

    } else if (valor.length > 2) {

        valor = valor.replace(
            /^(\d{2})(\d{0,3}).*/,
            "$1.$2"
        );
    }

    cnpj.value = valor;
});


// =========================================
// LIMPAR ERROS
// =========================================

function limparErros() {

    erroNome.textContent = "";
    erroEmail.textContent = "";
    erroSenha.textContent = "";
    erroEmpresa.textContent = "";
    erroCnpj.textContent = "";

    nome.classList.remove("input-erro");
    email.classList.remove("input-erro");
    senha.classList.remove("input-erro");
    nomeEmpresa.classList.remove("input-erro");
    cnpj.classList.remove("input-erro");
}


// =========================================
// VALIDAÇÃO DO FORMULÁRIO
// =========================================

formCadastro.addEventListener("submit", function (event) {

    limparErros();

    let formularioValido = true;


    // =====================================
    // NOME
    // =====================================

    if (nome.value.trim() === "") {

        erroNome.textContent =
            "Digite seu nome.";

        nome.classList.add("input-erro");

        formularioValido = false;
    }


    // =====================================
    // E-MAIL
    // =====================================

    const emailValor = email.value.trim();

    const emailValido =
        /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailValor);

    if (emailValor === "") {

        erroEmail.textContent =
            "Digite seu e-mail.";

        email.classList.add("input-erro");

        formularioValido = false;

    } else if (!emailValido) {

        erroEmail.textContent =
            "Digite um e-mail válido.";

        email.classList.add("input-erro");

        formularioValido = false;
    }


    // =====================================
    // SENHA
    // =====================================

    if (senha.value === "") {

        erroSenha.textContent =
            "Digite sua senha.";

        senha.classList.add("input-erro");

        formularioValido = false;

    } else if (senha.value.length < 6) {

        erroSenha.textContent =
            "A senha deve possuir pelo menos 6 caracteres.";

        senha.classList.add("input-erro");

        formularioValido = false;
    }


    // =====================================
    // NOME DA EMPRESA
    // =====================================

    if (nomeEmpresa.value.trim() === "") {

        erroEmpresa.textContent =
            "Digite o nome da empresa.";

        nomeEmpresa.classList.add("input-erro");

        formularioValido = false;
    }


    // =====================================
    // CNPJ
    // =====================================

    const cnpjNumeros =
        cnpj.value.replace(/\D/g, "");

    if (cnpjNumeros.length === 0) {

        erroCnpj.textContent =
            "Digite o CNPJ da empresa.";

        cnpj.classList.add("input-erro");

        formularioValido = false;

    } else if (cnpjNumeros.length !== 14) {

        erroCnpj.textContent =
            "Digite um CNPJ válido com 14 números.";

        cnpj.classList.add("input-erro");

        formularioValido = false;
    }


    // =====================================
    // IMPEDE O ENVIO SE HOUVER ERRO
    // =====================================

    if (!formularioValido) {

        event.preventDefault();

        return;
    }


    // =====================================
    // ENVIO
    // =====================================

    btnCadastrar.disabled = true;

    btnCadastrar.textContent =
        "Criando sua conta...";
});