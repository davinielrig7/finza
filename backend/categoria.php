<?php

session_start();

header("Content-Type: application/json; charset=UTF-8");

// =====================================================
// VERIFICAÇÃO DA SESSÃO
// =====================================================

if (!isset($_SESSION["empresa_id"]) || empty($_SESSION["empresa_id"])) {
    http_response_code(401);

    echo json_encode([
        "sucesso" => false,
        "mensagem" => "Sessão expirada. Faça login novamente."
    ], JSON_UNESCAPED_UNICODE);

    exit;
}

$empresa_id = $_SESSION["empresa_id"];

// =====================================================
// CONEXÃO COM O BANCO
// =====================================================

require_once __DIR__ . "/../config/conexao.php";

// =====================================================
// FUNÇÃO DE RESPOSTA
// =====================================================

function resposta($sucesso, $mensagem, $status = 200, $dados = [])
{
    http_response_code($status);

    echo json_encode(
        array_merge([
            "sucesso" => $sucesso,
            "mensagem" => $mensagem
        ], $dados),
        JSON_UNESCAPED_UNICODE
    );

    exit;
}

// =====================================================
// SOMENTE POST
// =====================================================

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    resposta(
        false,
        "Método de requisição inválido.",
        405
    );
}

// =====================================================
// OPERAÇÃO
// =====================================================

$operacao = $_POST["operacao"] ?? "";


// =====================================================
// CADASTRAR CATEGORIA
// =====================================================

if ($operacao === "criar") {

    $nome = trim($_POST["nome"] ?? "");
    $tipo = strtoupper(trim($_POST["tipo"] ?? ""));

    // -----------------------------
    // VALIDAÇÃO
    // -----------------------------

    if ($nome === "") {
        resposta(
            false,
            "O nome da categoria é obrigatório.",
            422
        );
    }

    if (mb_strlen($nome) > 100) {
        resposta(
            false,
            "O nome da categoria deve possuir no máximo 100 caracteres.",
            422
        );
    }

    if (!in_array($tipo, ["RECEITA", "DESPESA"], true)) {
        resposta(
            false,
            "O tipo da categoria deve ser RECEITA ou DESPESA.",
            422
        );
    }

    // -----------------------------
    // VERIFICA DUPLICIDADE
    // -----------------------------

    $sql = "
        SELECT id
        FROM categorias
        WHERE empresa_id = ?
        AND nome = ?
        AND tipo = ?
        LIMIT 1
    ";

    $stmt = $conexao->prepare($sql);

    if (!$stmt) {
        resposta(
            false,
            "Erro ao preparar a consulta.",
            500
        );
    }

    $stmt->bind_param(
        "sss",
        $empresa_id,
        $nome,
        $tipo
    );

    $stmt->execute();

    $resultado = $stmt->get_result();

    if ($resultado->num_rows > 0) {
        $stmt->close();

        resposta(
            false,
            "Já existe uma categoria com esse nome e tipo.",
            409
        );
    }

    $stmt->close();

    // -----------------------------
    // GERA UUID
    // -----------------------------

    try {

        $id = sprintf(
            "%s-%s-%s-%s-%s",
            bin2hex(random_bytes(4)),
            bin2hex(random_bytes(2)),
            bin2hex(random_bytes(2)),
            bin2hex(random_bytes(2)),
            bin2hex(random_bytes(6))
        );

    } catch (Exception $e) {

        resposta(
            false,
            "Não foi possível gerar o identificador da categoria.",
            500
        );
    }

    // -----------------------------
    // INSERE
    // -----------------------------

    $sql = "
        INSERT INTO categorias
        (
            id,
            empresa_id,
            nome,
            tipo
        )
        VALUES (?, ?, ?, ?)
    ";

    $stmt = $conexao->prepare($sql);

    if (!$stmt) {
        resposta(
            false,
            "Erro ao preparar o cadastro da categoria.",
            500
        );
    }

    $stmt->bind_param(
        "ssss",
        $id,
        $empresa_id,
        $nome,
        $tipo
    );

    if (!$stmt->execute()) {
        $stmt->close();

        resposta(
            false,
            "Não foi possível cadastrar a categoria.",
            500
        );
    }

    $stmt->close();

    resposta(
        true,
        "Categoria cadastrada com sucesso.",
        201,
        [
            "id" => $id
        ]
    );
}


// =====================================================
// EDITAR CATEGORIA
// =====================================================

if ($operacao === "editar") {

    $id = trim($_POST["id"] ?? "");
    $nome = trim($_POST["nome"] ?? "");
    $tipo = strtoupper(trim($_POST["tipo"] ?? ""));

    // -----------------------------
    // VALIDAÇÃO
    // -----------------------------

    if ($id === "") {
        resposta(
            false,
            "Categoria não informada.",
            422
        );
    }

    if ($nome === "") {
        resposta(
            false,
            "O nome da categoria é obrigatório.",
            422
        );
    }

    if (mb_strlen($nome) > 100) {
        resposta(
            false,
            "O nome da categoria deve possuir no máximo 100 caracteres.",
            422
        );
    }

    if (!in_array($tipo, ["RECEITA", "DESPESA"], true)) {
        resposta(
            false,
            "O tipo da categoria deve ser RECEITA ou DESPESA.",
            422
        );
    }

    // -----------------------------
    // VERIFICA SE PERTENCE À EMPRESA
    // -----------------------------

    $sql = "
        SELECT id
        FROM categorias
        WHERE id = ?
        AND empresa_id = ?
        LIMIT 1
    ";

    $stmt = $conexao->prepare($sql);

    if (!$stmt) {
        resposta(
            false,
            "Erro ao verificar a categoria.",
            500
        );
    }

    $stmt->bind_param(
        "ss",
        $id,
        $empresa_id
    );

    $stmt->execute();

    $resultado = $stmt->get_result();

    if ($resultado->num_rows === 0) {
        $stmt->close();

        resposta(
            false,
            "Categoria não encontrada.",
            404
        );
    }

    $stmt->close();

    // -----------------------------
    // VERIFICA DUPLICIDADE
    // -----------------------------

    $sql = "
        SELECT id
        FROM categorias
        WHERE empresa_id = ?
        AND nome = ?
        AND tipo = ?
        AND id <> ?
        LIMIT 1
    ";

    $stmt = $conexao->prepare($sql);

    if (!$stmt) {
        resposta(
            false,
            "Erro ao verificar duplicidade.",
            500
        );
    }

    $stmt->bind_param(
        "ssss",
        $empresa_id,
        $nome,
        $tipo,
        $id
    );

    $stmt->execute();

    $resultado = $stmt->get_result();

    if ($resultado->num_rows > 0) {
        $stmt->close();

        resposta(
            false,
            "Já existe outra categoria com esse nome e tipo.",
            409
        );
    }

    $stmt->close();

    // -----------------------------
    // ATUALIZA
    // -----------------------------

    $sql = "
        UPDATE categorias
        SET
            nome = ?,
            tipo = ?
        WHERE id = ?
        AND empresa_id = ?
    ";

    $stmt = $conexao->prepare($sql);

    if (!$stmt) {
        resposta(
            false,
            "Erro ao preparar a atualização.",
            500
        );
    }

    $stmt->bind_param(
        "ssss",
        $nome,
        $tipo,
        $id,
        $empresa_id
    );

    if (!$stmt->execute()) {
        $stmt->close();

        resposta(
            false,
            "Não foi possível atualizar a categoria.",
            500
        );
    }

    $stmt->close();

    resposta(
        true,
        "Categoria atualizada com sucesso."
    );
}


// =====================================================
// EXCLUIR CATEGORIA
// =====================================================

if ($operacao === "excluir") {

    $id = trim($_POST["id"] ?? "");

    // -----------------------------
    // VALIDAÇÃO
    // -----------------------------

    if ($id === "") {
        resposta(
            false,
            "Categoria não informada.",
            422
        );
    }

    // -----------------------------
    // EXCLUI SOMENTE DA EMPRESA
    // -----------------------------

    $sql = "
        DELETE FROM categorias
        WHERE id = ?
        AND empresa_id = ?
    ";

    $stmt = $conexao->prepare($sql);

    if (!$stmt) {
        resposta(
            false,
            "Erro ao preparar a exclusão.",
            500
        );
    }

    $stmt->bind_param(
        "ss",
        $id,
        $empresa_id
    );

    if (!$stmt->execute()) {

        // Categoria vinculada a receitas/despesas
        if ($stmt->errno === 1451) {

            $stmt->close();

            resposta(
                false,
                "Esta categoria está vinculada a lançamentos financeiros e não pode ser excluída.",
                409
            );
        }

        $stmt->close();

        resposta(
            false,
            "Não foi possível excluir a categoria.",
            500
        );
    }

    // -----------------------------
    // VERIFICA SE EXISTIA
    // -----------------------------

    if ($stmt->affected_rows === 0) {

        $stmt->close();

        resposta(
            false,
            "Categoria não encontrada.",
            404
        );
    }

    $stmt->close();

    resposta(
        true,
        "Categoria excluída com sucesso."
    );
}


// =====================================================
// LISTAR CATEGORIAS (opcional: filtrar por tipo)
// =====================================================

if ($operacao === "listar") {

    $tipo = strtoupper(trim($_POST["tipo"] ?? ""));

    $sql = "SELECT id, nome, tipo FROM categorias WHERE empresa_id = ?";
    $tipos = "s";
    $params = [$empresa_id];

    if (in_array($tipo, ["RECEITA", "DESPESA"], true)) {
        $sql .= " AND tipo = ?";
        $tipos .= "s";
        $params[] = $tipo;
    }

    $sql .= " ORDER BY nome ASC";

    $stmt = $conexao->prepare($sql);
    $stmt->bind_param($tipos, ...$params);
    $stmt->execute();

    $categorias = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();

    resposta(true, "OK", 200, ["categorias" => $categorias]);
}


// =====================================================
// OPERAÇÃO INVÁLIDA
// =====================================================

resposta(
    false,
    "Operação inválida.",
    400
);