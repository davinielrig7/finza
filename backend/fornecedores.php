<?php

require_once __DIR__ . "/../config/conexao.php";
require_once __DIR__ . "/../config/validacao.php";
require_once __DIR__ . "/../config/auth.php";

$empresa_id = exigir_login_api();

$acao = $_POST["acao"] ?? $_GET["acao"] ?? "";

function gerarUUID() {
    return gerar_uuid();
}


// ============================================================
// CADASTRAR FORNECEDOR
// ============================================================

if ($acao === "cadastrar") {

    $nome = trim($_POST["nome"] ?? "");
    $documento = trim($_POST["documento"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $telefone = trim($_POST["telefone"] ?? "");

    if ($nome === "") {
        echo json_encode([
            "sucesso" => false,
            "mensagem" => "Informe o nome do fornecedor."
        ]);
        exit;
    }

    if (strlen($nome) > 255) {
        echo json_encode([
            "sucesso" => false,
            "mensagem" => "O nome deve ter no máximo 255 caracteres."
        ]);
        exit;
    }

    if (strlen($documento) > 20) {
        echo json_encode([
            "sucesso" => false,
            "mensagem" => "O documento deve ter no máximo 20 caracteres."
        ]);
        exit;
    }

    if (strlen($email) > 255) {
        echo json_encode([
            "sucesso" => false,
            "mensagem" => "O e-mail deve ter no máximo 255 caracteres."
        ]);
        exit;
    }

    if ($email !== "" && !email_valido($email)) {
        echo json_encode([
            "sucesso" => false,
            "mensagem" => "Informe um e-mail válido."
        ]);
        exit;
    }

    if ($documento !== "" && !documento_valido($documento)) {
        echo json_encode([
            "sucesso" => false,
            "mensagem" => "Informe um CPF (11 dígitos) ou CNPJ (14 dígitos) válido."
        ]);
        exit;
    }

    if ($telefone !== "" && !telefone_valido($telefone)) {
        echo json_encode([
            "sucesso" => false,
            "mensagem" => "Informe um telefone válido com DDD."
        ]);
        exit;
    }

    if (strlen($telefone) > 20) {
        echo json_encode([
            "sucesso" => false,
            "mensagem" => "O telefone deve ter no máximo 20 caracteres."
        ]);
        exit;
    }

    $documento = $documento === "" ? null : $documento;
    $email = $email === "" ? null : $email;
    $telefone = $telefone === "" ? null : $telefone;

    $id = gerarUUID();

    $sql = "
        INSERT INTO fornecedores
        (
            id,
            empresa_id,
            nome,
            documento,
            email,
            telefone
        )
        VALUES (?, ?, ?, ?, ?, ?)
    ";

    $stmt = $conexao->prepare($sql);

    if (!$stmt) {
        echo json_encode([
            "sucesso" => false,
            "mensagem" => "Erro ao preparar cadastro."
        ]);
        exit;
    }

    $stmt->bind_param(
        "ssssss",
        $id,
        $empresa_id,
        $nome,
        $documento,
        $email,
        $telefone
    );

    if ($stmt->execute()) {
        echo json_encode([
            "sucesso" => true,
            "mensagem" => "Fornecedor cadastrado com sucesso!",
            "id" => $id
        ]);
    } else {
        echo json_encode([
            "sucesso" => false,
            "mensagem" => "Erro ao cadastrar fornecedor."
        ]);
    }

    $stmt->close();
    exit;
}


// ============================================================
// LISTAR FORNECEDORES
// ============================================================

if ($acao === "listar") {

    $sql = "
        SELECT id, nome, documento, email, telefone
        FROM fornecedores
        WHERE empresa_id = ?
        ORDER BY nome ASC
    ";

    $stmt = $conexao->prepare($sql);

    if (!$stmt) {
        echo json_encode([
            "sucesso" => false,
            "mensagem" => "Erro ao preparar listagem."
        ]);
        exit;
    }

    $stmt->bind_param("s", $empresa_id);
    $stmt->execute();

    $resultado = $stmt->get_result();
    $fornecedores = [];

    while ($linha = $resultado->fetch_assoc()) {
        $fornecedores[] = $linha;
    }

    echo json_encode([
        "sucesso" => true,
        "fornecedores" => $fornecedores
    ]);

    $stmt->close();
    exit;
}


// ============================================================
// BUSCAR FORNECEDOR PARA EDIÇÃO
// ============================================================

if ($acao === "buscar") {

    $id = trim($_GET["id"] ?? $_POST["id"] ?? "");

    if ($id === "") {
        echo json_encode([
            "sucesso" => false,
            "mensagem" => "Informe o fornecedor."
        ]);
        exit;
    }

    $sql = "
        SELECT id, nome, documento, email, telefone
        FROM fornecedores
        WHERE id = ?
          AND empresa_id = ?
        LIMIT 1
    ";

    $stmt = $conexao->prepare($sql);
    $stmt->bind_param("ss", $id, $empresa_id);
    $stmt->execute();

    $resultado = $stmt->get_result();

    if ($resultado->num_rows === 0) {
        echo json_encode([
            "sucesso" => false,
            "mensagem" => "Fornecedor não encontrado."
        ]);
    } else {
        echo json_encode([
            "sucesso" => true,
            "fornecedor" => $resultado->fetch_assoc()
        ]);
    }

    $stmt->close();
    exit;
}


// ============================================================
// EDITAR FORNECEDOR
// ============================================================

if ($acao === "editar") {

    $id = trim($_POST["id"] ?? "");
    $nome = trim($_POST["nome"] ?? "");
    $documento = trim($_POST["documento"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $telefone = trim($_POST["telefone"] ?? "");

    if ($id === "" || $nome === "") {
        echo json_encode([
            "sucesso" => false,
            "mensagem" => "Informe o fornecedor e seu nome."
        ]);
        exit;
    }

    if (strlen($nome) > 255 ||
        strlen($documento) > 20 ||
        strlen($email) > 255 ||
        strlen($telefone) > 20) {

        echo json_encode([
            "sucesso" => false,
            "mensagem" => "Um ou mais campos excedem o limite permitido."
        ]);
        exit;
    }

    if ($email !== "" && !email_valido($email)) {
        echo json_encode([
            "sucesso" => false,
            "mensagem" => "Informe um e-mail válido."
        ]);
        exit;
    }

    if ($documento !== "" && !documento_valido($documento)) {
        echo json_encode([
            "sucesso" => false,
            "mensagem" => "Informe um CPF (11 dígitos) ou CNPJ (14 dígitos) válido."
        ]);
        exit;
    }

    if ($telefone !== "" && !telefone_valido($telefone)) {
        echo json_encode([
            "sucesso" => false,
            "mensagem" => "Informe um telefone válido com DDD."
        ]);
        exit;
    }

    $documento = $documento === "" ? null : $documento;
    $email = $email === "" ? null : $email;
    $telefone = $telefone === "" ? null : $telefone;

    $sql = "
        UPDATE fornecedores
        SET nome = ?,
            documento = ?,
            email = ?,
            telefone = ?
        WHERE id = ?
          AND empresa_id = ?
    ";

    $stmt = $conexao->prepare($sql);

    $stmt->bind_param(
        "ssssss",
        $nome,
        $documento,
        $email,
        $telefone,
        $id,
        $empresa_id
    );

    if ($stmt->execute()) {

        if ($stmt->affected_rows > 0) {
            echo json_encode([
                "sucesso" => true,
                "mensagem" => "Fornecedor atualizado com sucesso!"
            ]);
        } else {
            // Pode significar que os dados não mudaram ou que
            // o registro não existe para esta empresa.
            $sqlBusca = "
                SELECT id
                FROM fornecedores
                WHERE id = ?
                  AND empresa_id = ?
                LIMIT 1
            ";

            $verificacao = $conexao->prepare($sqlBusca);
            $verificacao->bind_param("ss", $id, $empresa_id);
            $verificacao->execute();

            $existe = $verificacao->get_result()->num_rows > 0;

            echo json_encode([
                "sucesso" => $existe,
                "mensagem" => $existe
                    ? "Nenhuma alteração nos dados."
                    : "Fornecedor não encontrado."
            ]);

            $verificacao->close();
        }

    } else {
        echo json_encode([
            "sucesso" => false,
            "mensagem" => "Erro ao atualizar fornecedor."
        ]);
    }

    $stmt->close();
    exit;
}


// ============================================================
// EXCLUIR FORNECEDOR
// ============================================================

if ($acao === "excluir") {

    $id = trim($_POST["id"] ?? "");

    if ($id === "") {
        echo json_encode([
            "sucesso" => false,
            "mensagem" => "Informe o fornecedor."
        ]);
        exit;
    }

    $sql = "
        DELETE FROM fornecedores
        WHERE id = ?
          AND empresa_id = ?
    ";

    $stmt = $conexao->prepare($sql);
    $stmt->bind_param("ss", $id, $empresa_id);

    if ($stmt->execute()) {

        if ($stmt->affected_rows > 0) {
            echo json_encode([
                "sucesso" => true,
                "mensagem" => "Fornecedor excluído com sucesso!"
            ]);
        } else {
            echo json_encode([
                "sucesso" => false,
                "mensagem" => "Fornecedor não encontrado."
            ]);
        }

    } else {
        echo json_encode([
            "sucesso" => false,
            "mensagem" =>
                "Não foi possível excluir o fornecedor."
        ]);
    }

    $stmt->close();
    exit;
}


// ============================================================
// AÇÃO INVÁLIDA
// ============================================================

http_response_code(400);

echo json_encode([
    "sucesso" => false,
    "mensagem" => "Ação inválida."
]);
