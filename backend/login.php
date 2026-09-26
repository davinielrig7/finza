<?php

session_start();

require_once "../config/conexao.php";

// Verifica se o formulário foi enviado
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../login.php");
    exit;
}

// Recebe os dados do formulário
$email = trim($_POST["email"] ?? "");
$senha = $_POST["senha"] ?? "";

// Validação básica
if ($email === "" || $senha === "") {
    die("Preencha todos os campos.");
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("Digite um e-mail válido.");
}

// Procura o usuário pelo e-mail
$sql = "SELECT id, nome, email, senha
        FROM usuarios
        WHERE email = ?";

$stmt = $conexao->prepare($sql);

if (!$stmt) {
    die("Erro ao preparar consulta: " . $conexao->error);
}

$stmt->bind_param("s", $email);
$stmt->execute();

$resultado = $stmt->get_result();

// Verifica se encontrou o usuário
if ($resultado->num_rows === 0) {
    $stmt->close();
    $conexao->close();

    die("E-mail ou senha incorretos.");
}

$usuario = $resultado->fetch_assoc();

// Verifica a senha
if (!password_verify($senha, $usuario["senha"])) {
    $stmt->close();
    $conexao->close();

    die("E-mail ou senha incorretos.");
}

// Login realizado com sucesso

session_regenerate_id(true);

$_SESSION["usuario_id"] = $usuario["id"];
$_SESSION["usuario_nome"] = $usuario["nome"];
$_SESSION["usuario_email"] = $usuario["email"];

$stmt->close();
$conexao->close();

// Redireciona após o login
header("Location: ../dashboard.php");
exit;


// Redireciona após o login
header("Location: ../dashboard.php");
exit;

?>