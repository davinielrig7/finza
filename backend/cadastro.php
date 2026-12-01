<?php

require_once "../config/conexao.php";
require_once __DIR__ . "/../config/validacao.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../cadastro-usuario.php");
    exit;
}

// =========================================
// RECEBER DADOS
// =========================================

$nome = trim($_POST["nome"] ?? "");
$email = trim($_POST["email"] ?? "");
$cnpj = preg_replace("/\D/", "", $_POST["cnpj"] ?? "");
$cnpj = $cnpj === "" ? null : $cnpj; // NULL: coluna é UNIQUE, "" repetido daria erro
$senha = $_POST["senha"] ?? "";
$confirmarSenha = $_POST["confirmar_senha"] ?? "";


// =========================================
// VALIDAÇÕES
// =========================================

if ($nome === "" || $email === "" || $senha === "") {
    die("Preencha todos os campos obrigatórios.");
}

if (!email_valido($email)) {
    die("Digite um e-mail válido.");
}

if (strlen($senha) < 6) {
    die("A senha deve possuir pelo menos 6 caracteres.");
}

if ($senha !== $confirmarSenha) {
    die("As senhas não coincidem.");
}


if ($cnpj !== null && strlen($cnpj) !== 14) {
    die("O CNPJ deve possuir 14 dígitos.");
}

// =========================================
// VERIFICAR E-MAIL EXISTENTE
// =========================================

$sql = "SELECT id FROM empresas WHERE email = ? OR (cnpj IS NOT NULL AND cnpj = ?)";

$stmt = $conexao->prepare($sql);

$cnpjBusca = $cnpj ?? "";
$stmt->bind_param("ss", $email, $cnpjBusca);

$stmt->execute();

$resultado = $stmt->get_result();

if ($resultado->num_rows > 0) {
    $stmt->close();
    die("Este e-mail ou CNPJ já está cadastrado.");
}

$stmt->close();


// =========================================
// GERAR ID
// =========================================

$id = sprintf(
    "%04x%04x-%04x-%04x-%04x-%04x%04x%04x",
    random_int(0, 0xffff),
    random_int(0, 0xffff),
    random_int(0, 0xffff),
    random_int(0, 0x0fff) | 0x4000,
    random_int(0, 0x3fff) | 0x8000,
    random_int(0, 0xffff),
    random_int(0, 0xffff),
    random_int(0, 0xffff)
);


// =========================================
// CRIPTOGRAFAR SENHA
// =========================================

$senhaHash = password_hash($senha, PASSWORD_DEFAULT);


// =========================================
// CADASTRAR EMPRESA
// =========================================

$sql = "INSERT INTO empresas
        (id, nome, email, senha, cnpj)
        VALUES (?, ?, ?, ?, ?)";

$stmt = $conexao->prepare($sql);

$stmt->bind_param(
    "sssss",
    $id,
    $nome,
    $email,
    $senhaHash,
    $cnpj
);


// =========================================
// EXECUTAR
// =========================================

if ($stmt->execute()) {

    $stmt->close();
    $conexao->close();

    header("Location: ../login-usuario.php");
    exit;

} else {

    $erro = $stmt->error;

    $stmt->close();
    $conexao->close();

    die("Erro ao cadastrar empresa: " . $erro);
}

?>