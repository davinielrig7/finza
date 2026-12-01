// =========================================
// ELEMENTOS
// =========================================

const formLogin = document.querySelector("form");

const email = document.getElementById("email");
const senha = document.getElementById("senha");

const mostrarSenha = document.getElementById("mostrarSenha");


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
// VALIDAÇÃO DO LOGIN
// =========================================

formLogin.addEventListener("submit", function (event) {

    let formularioValido = true;


    // =====================================
    // E-MAIL
    // =====================================

    const emailValor = email.value.trim();

    const emailValido =
        /^[^\s@]+@[^\s@]+\.[A-Za-z]{2,}$/.test(emailValor);


    if (emailValor === "") {

        alert("Digite seu e-mail.");

        formularioValido = false;

    } else if (!emailValido) {

        alert("Digite um e-mail válido.");

        formularioValido = false;

    }


    // =====================================
    // SENHA
    // =====================================

    if (senha.value === "") {

        alert("Digite sua senha.");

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
    // BOTÃO ENTRAR
    // =====================================

    const botaoEntrar = formLogin.querySelector(".btn-login");

    botaoEntrar.disabled = true;

    botaoEntrar.textContent = "Entrando...";

});
