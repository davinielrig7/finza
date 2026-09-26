<?php

require_once "../config/conexao.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    die("Método não permitido.");
}

/*
|--------------------------------------------------------------------------
| DADOS RECEBIDOS DO FORMULÁRIO
|--------------------------------------------------------------------------
*/

$nome = trim($_POST["nome"] ?? "");
$email = trim($_POST["email"] ?? "");
$senha = $_POST["senha"] ?? "";
$empresa = trim($_POST["empresa"] ?? "");
$cnpj = trim($_POST["cnpj"] ?? "");

/*
|--------------------------------------------------------------------------
| VALIDAÇÕES
|--------------------------------------------------------------------------
*/

if (
    $nome === "" ||
    $email === "" ||
    $senha === "" ||
    $empresa === "" ||
    $cnpj === ""
) {
    http_response_code(400);
    die("Preencha todos os campos.");
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    die("Digite um e-mail válido.");
}

if (strlen($senha) < 6) {
    http_response_code(400);
    die("A senha deve possuir pelo menos 6 caracteres.");
}

/*
|--------------------------------------------------------------------------
| VERIFICAR SE A EMPRESA EXISTE
|--------------------------------------------------------------------------
|
| A empresa NÃO será criada aqui.
| Estamos apenas procurando uma empresa que já existe.
|
*/

$sql = "SELECT id FROM empresas WHERE nome = ? AND cnpj = ?";

$stmt = $conexao->prepare($sql);

if (!$stmt) {
    http_response_code(500);
    die("Erro ao preparar consulta da empresa.");
}

$stmt->bind_param("ss", $empresa, $cnpj);
$stmt->execute();

$resultado = $stmt->get_result();

if ($resultado->num_rows === 0) {
    $stmt->close();

    http_response_code(404);
    die("Empresa não encontrada. Verifique o nome e o CNPJ.");
}

$empresaEncontrada = $resultado->fetch_assoc();
$empresa_id = $empresaEncontrada["id"];

$stmt->close();

/*
|--------------------------------------------------------------------------
| VERIFICAR SE O E-MAIL JÁ ESTÁ CADASTRADO
|--------------------------------------------------------------------------
*/

$sql = "SELECT id FROM Usuarios WHERE email = ?";

$stmt = $conexao->prepare($sql);

if (!$stmt) {
    http_response_code(500);
    die("Erro ao verificar e-mail.");
}

$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    $stmt->close();

    http_response_code(409);
    die("Este e-mail já está cadastrado.");
}

$stmt->close();

/*
|--------------------------------------------------------------------------
| GERAR ID DO USUÁRIO
|--------------------------------------------------------------------------
*/

$usuario_id = gerarUUID();

/*
|--------------------------------------------------------------------------
| CRIPTOGRAFAR SENHA
|--------------------------------------------------------------------------
*/

$senhaHash = password_hash($senha, PASSWORD_DEFAULT);

/*
|--------------------------------------------------------------------------
| INICIAR TRANSAÇÃO
|--------------------------------------------------------------------------
*/

$conexao->begin_transaction();

try {

    /*
    |--------------------------------------------------------------------------
    | CADASTRAR USUÁRIO
    |--------------------------------------------------------------------------
    */

    $sql = "INSERT INTO Usuarios
            (id, nome, email, senha)
            VALUES (?, ?, ?, ?)";

    $stmt = $conexao->prepare($sql);

    if (!$stmt) {
        throw new Exception("Erro ao preparar cadastro do usuário.");
    }

    $stmt->bind_param(
        "ssss",
        $usuario_id,
        $nome,
        $email,
        $senhaHash
    );

    if (!$stmt->execute()) {
        throw new Exception("Erro ao cadastrar usuário.");
    }

    $stmt->close();

    /*
    |--------------------------------------------------------------------------
    | VINCULAR USUÁRIO À EMPRESA
    |--------------------------------------------------------------------------
    */

    $vinculo_id = gerarUUID();

    $funcao = "VISUALIZADOR";

    $sql = "INSERT INTO usuarios_empresas
            (id, empresa_id, usuario_id, funcao)
            VALUES (?, ?, ?, ?)";

    $stmt = $conexao->prepare($sql);

    if (!$stmt) {
        throw new Exception("Erro ao preparar vínculo com empresa.");
    }

    $stmt->bind_param(
        "ssss",
        $vinculo_id,
        $empresa_id,
        $usuario_id,
        $funcao
    );

    if (!$stmt->execute()) {
        throw new Exception("Erro ao vincular usuário à empresa.");
    }

    $stmt->close();

    /*
    |--------------------------------------------------------------------------
    | CONFIRMAR
    |--------------------------------------------------------------------------
    */

    $conexao->commit();

    http_response_code(201);

    echo "Usuário cadastrado com sucesso.";

} catch (Exception $e) {

    /*
    |--------------------------------------------------------------------------
    | DESFAZER TUDO CASO ALGUMA PARTE DÊ ERRO
    |--------------------------------------------------------------------------
    */

    $conexao->rollback();

    http_response_code(500);

    echo "Erro ao realizar cadastro.";
}

/*
|--------------------------------------------------------------------------
| GERADOR DE UUID
|--------------------------------------------------------------------------
*/

function gerarUUID()
{
    $data = random_bytes(16);

    $data[6] = chr(
        (ord($data[6]) & 0x0f) | 0x40
    );

    $data[8] = chr(
        (ord($data[8]) & 0x3f) | 0x80
    );

    return vsprintf(
        '%s%s-%s-%s-%s-%s%s%s',
        str_split(bin2hex($data), 4)
    );
}

?>