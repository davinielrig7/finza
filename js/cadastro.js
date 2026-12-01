// =========================================
// ELEMENTOS
// =========================================

const formCadastro = document.getElementById("formCadastro");

const nome = document.getElementById("nome");
const email = document.getElementById("email");
const cnpj = document.getElementById("cnpj");
const senha = document.getElementById("senha");
const confirmarSenha = document.getElementById("confirmar_senha");

const mostrarSenha = document.getElementById("mostrarSenha");
const mostrarConfirmarSenha = document.getElementById("mostrarConfirmarSenha");

const erroNome = document.getElementById("erroNome");
const erroEmail = document.getElementById("erroEmail");
const erroCnpj = document.getElementById("erroCnpj");
const erroSenha = document.getElementById("erroSenha");
const erroConfirmarSenha = document.getElementById("erroConfirmarSenha");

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
// MOSTRAR / OCULTAR CONFIRMAR SENHA
// =========================================

mostrarConfirmarSenha.addEventListener("click", function () {

    if (confirmarSenha.type === "password") {
        confirmarSenha.type = "text";
        mostrarConfirmarSenha.textContent = "Ocultar";
    } else {
        confirmarSenha.type = "password";
        mostrarConfirmarSenha.textContent = "Mostrar";
    }

});


// =========================================
// MÁSCARA CNPJ
// =========================================

cnpj.addEventListener("input", function () {

    let valor = cnpj.value.replace(/\D/g, "");

    valor = valor.substring(0, 14);

    valor = valor.replace(/^(\d{2})(\d)/, "$1.$2");
    valor = valor.replace(/^(\d{2})\.(\d{3})(\d)/, "$1.$2.$3");
    valor = valor.replace(/\.(\d{3})(\d)/, ".$1/$2");
    valor = valor.replace(/(\d{4})(\d)/, "$1-$2");

    cnpj.value = valor;

});


// =========================================
// LIMPAR ERROS
// =========================================

function limparErros() {

    erroNome.textContent = "";
    erroEmail.textContent = "";
    erroCnpj.textContent = "";
    erroSenha.textContent = "";
    erroConfirmarSenha.textContent = "";

    nome.classList.remove("input-erro");
    email.classList.remove("input-erro");
    cnpj.classList.remove("input-erro");
    senha.classList.remove("input-erro");
    confirmarSenha.classList.remove("input-erro");

}


// =========================================
// VALIDAÇÃO DO FORMULÁRIO
// =========================================

formCadastro.addEventListener("submit", function (event) {

    limparErros();

    let formularioValido = true;


    // =====================================
    // NOME DA EMPRESA
    // =====================================

    if (nome.value.trim() === "") {

        erroNome.textContent = "Digite o nome da empresa.";

        nome.classList.add("input-erro");

        formularioValido = false;
    }


    // =====================================
    // E-MAIL
    // =====================================

    const emailValor = email.value.trim();

    const emailValido =
        /^[^\s@]+@[^\s@]+\.[A-Za-z]{2,}$/.test(emailValor);

    if (emailValor === "") {

        erroEmail.textContent = "Digite o e-mail.";

        email.classList.add("input-erro");

        formularioValido = false;

    } else if (!emailValido) {

        erroEmail.textContent = "Digite um e-mail válido.";

        email.classList.add("input-erro");

        formularioValido = false;
    }


    // =====================================
    // CNPJ
    // =====================================

    const cnpjValor = cnpj.value.replace(/\D/g, "");

    if (cnpjValor !== "" && cnpjValor.length !== 14) {

        erroCnpj.textContent = "Digite um CNPJ válido.";

        cnpj.classList.add("input-erro");

        formularioValido = false;
    }


    // =====================================
    // SENHA
    // =====================================

    if (senha.value === "") {

        erroSenha.textContent = "Digite sua senha.";

        senha.classList.add("input-erro");

        formularioValido = false;

    } else if (senha.value.length < 6) {

        erroSenha.textContent =
            "A senha deve possuir pelo menos 6 caracteres.";

        senha.classList.add("input-erro");

        formularioValido = false;
    }


    // =====================================
    // CONFIRMAR SENHA
    // =====================================

    if (confirmarSenha.value === "") {

        erroConfirmarSenha.textContent =
            "Confirme sua senha.";

        confirmarSenha.classList.add("input-erro");

        formularioValido = false;

    } else if (confirmarSenha.value !== senha.value) {

        erroConfirmarSenha.textContent =
            "As senhas não coincidem.";

        confirmarSenha.classList.add("input-erro");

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