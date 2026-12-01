
<?php

session_start();

require_once "../config/conexao.php";
require_once __DIR__ . "/../config/validacao.php";

// Aceita somente POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../login-usuario.php");
    exit;
}

// Recebe os dados
$email = trim($_POST["email"] ?? "");
$senha = $_POST["senha"] ?? "";

// Valida os campos
if ($email === "" || $senha === "") {
    header("Location: ../login-usuario.php?erro=1");
    exit;
}

if (!email_valido($email)) {
    header("Location: ../login-usuario.php?erro=1");
    exit;
}

// Procura a empresa pelo e-mail
$sql = "
    SELECT id, nome, email, senha
    FROM empresas
    WHERE email = ?
    LIMIT 1
";

$stmt = $conexao->prepare($sql);

if (!$stmt) {
    die("Erro ao preparar consulta.");
}

$stmt->bind_param("s", $email);

if (!$stmt->execute()) {
    $stmt->close();
    $conexao->close();
    die("Erro ao executar consulta.");
}

$resultado = $stmt->get_result();

// Verifica se a empresa existe
if ($resultado->num_rows !== 1) {
    $stmt->close();
    $conexao->close();

    header("Location: ../login-usuario.php?erro=1");
    exit;
}

$empresa = $resultado->fetch_assoc();

// Verifica a senha
if (!password_verify($senha, $empresa["senha"])) {
    $stmt->close();
    $conexao->close();

    header("Location: ../login-usuario.php?erro=1");
    exit;
}

// Login correto
session_regenerate_id(true);

$_SESSION["empresa_id"] = $empresa["id"];
$_SESSION["empresa_nome"] = $empresa["nome"];
$_SESSION["empresa_email"] = $empresa["email"];

// Fecha recursos
$stmt->close();
$conexao->close();

// Redireciona para o painel
header("Location: ../dashboard.php");
exit;

?>
