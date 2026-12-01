<?php

require_once __DIR__ . "/../config/conexao.php";
require_once __DIR__ . "/../config/auth.php";

$empresa_id = exigir_login_api();

$acao = $_POST["acao"] ?? $_GET["acao"] ?? "";


// ============================================================
// OPÇÕES DOS SELECTS (categorias de DESPESA + fornecedores)
// ============================================================

if ($acao === "opcoes") {

    $stmt = $conexao->prepare(
        "SELECT id, nome FROM categorias
         WHERE empresa_id = ? AND tipo = 'DESPESA' ORDER BY nome"
    );
    $stmt->bind_param("s", $empresa_id);
    $stmt->execute();
    $categorias = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();

    $stmt = $conexao->prepare(
        "SELECT id, nome FROM fornecedores WHERE empresa_id = ? ORDER BY nome"
    );
    $stmt->bind_param("s", $empresa_id);
    $stmt->execute();
    $fornecedores = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();

    responder(true, "OK", 200, [
        "categorias"   => $categorias,
        "fornecedores" => $fornecedores
    ]);
}


// ============================================================
// CADASTRAR
// ============================================================

if ($acao === "cadastrar") {

    $categoria_id    = trim($_POST["categoria_id"] ?? "");
    $fornecedor_id   = nulo_se_vazio($_POST["fornecedor_id"] ?? "");
    $descricao       = trim($_POST["descricao"] ?? "");
    $valor           = $_POST["valor"] ?? "";
    $data_vencimento = $_POST["data_vencimento"] ?? "";
    $tipo            = strtoupper(trim($_POST["tipo"] ?? ""));
    $status          = strtoupper(trim($_POST["status"] ?? "PENDENTE"));

    if ($descricao === "" || mb_strlen($descricao) > 255) {
        responder(false, "Informe a descrição (até 255 caracteres).", 422);
    }

    if (!is_numeric($valor) || (float)$valor <= 0 || (float)$valor > 99999999.99) {
        responder(false, "Informe um valor válido.", 422);
    }

    if (!data_valida($data_vencimento)) {
        responder(false, "Informe uma data de vencimento válida.", 422);
    }

    if (!in_array($tipo, ["FIXA", "VARIAVEL"], true)) {
        responder(false, "Tipo inválido.", 422);
    }

    if (!in_array($status, ["PENDENTE", "PAGO", "CANCELADO"], true)) {
        responder(false, "Status inválido.", 422);
    }

    if ($categoria_id === "") {
        responder(false, "Selecione uma categoria.", 422);
    }

    // A categoria precisa ser da empresa E do tipo DESPESA
    $stmt = $conexao->prepare(
        "SELECT id FROM categorias
         WHERE id = ? AND empresa_id = ? AND tipo = 'DESPESA' LIMIT 1"
    );
    $stmt->bind_param("ss", $categoria_id, $empresa_id);
    $stmt->execute();
    $ok = $stmt->get_result()->num_rows > 0;
    $stmt->close();

    if (!$ok) {
        responder(false, "Categoria de despesa inválida.", 422);
    }

    if ($fornecedor_id !== null) {
        $stmt = $conexao->prepare(
            "SELECT id FROM fornecedores WHERE id = ? AND empresa_id = ? LIMIT 1"
        );
        $stmt->bind_param("ss", $fornecedor_id, $empresa_id);
        $stmt->execute();
        $ok = $stmt->get_result()->num_rows > 0;
        $stmt->close();

        if (!$ok) {
            responder(false, "Fornecedor inválido.", 422);
        }
    }

    $id = gerar_uuid();
    $valor = (float)$valor;
    $pago_em = $status === "PAGO" ? date("Y-m-d") : null;

    $stmt = $conexao->prepare(
        "INSERT INTO despesas
            (id, empresa_id, categoria_id, fornecedor_id, descricao,
             valor, data_vencimento, pago_em, tipo, status)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
    );

    $stmt->bind_param(
        "sssssdssss",
        $id, $empresa_id, $categoria_id, $fornecedor_id, $descricao,
        $valor, $data_vencimento, $pago_em, $tipo, $status
    );

    if (!$stmt->execute()) {
        $stmt->close();
        responder(false, "Erro ao cadastrar a despesa.", 500);
    }

    $stmt->close();
    responder(true, "Despesa cadastrada com sucesso!", 201, ["id" => $id]);
}


// ============================================================
// LISTAR
// ============================================================

if ($acao === "listar") {

    $stmt = $conexao->prepare(
        "SELECT d.id, d.descricao, d.valor, d.data_vencimento, d.pago_em,
                d.tipo, d.status, d.categoria_id, d.fornecedor_id,
                (d.status = 'PENDENTE' AND d.data_vencimento < CURDATE()) AS atrasada,
                c.nome AS categoria,
                f.nome AS fornecedor
         FROM despesas d
         LEFT JOIN categorias c   ON c.id = d.categoria_id
         LEFT JOIN fornecedores f ON f.id = d.fornecedor_id
         WHERE d.empresa_id = ?
         ORDER BY d.data_vencimento DESC"
    );
    $stmt->bind_param("s", $empresa_id);
    $stmt->execute();
    $despesas = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();

    foreach ($despesas as &$d) {
        $d["atrasada"] = (bool)$d["atrasada"];
    }
    unset($d);

    responder(true, "OK", 200, ["despesas" => $despesas]);
}


// ============================================================
// EDITAR
// ============================================================

if ($acao === "editar") {

    $id              = trim($_POST["id"] ?? "");
    $categoria_id    = trim($_POST["categoria_id"] ?? "");
    $fornecedor_id   = nulo_se_vazio($_POST["fornecedor_id"] ?? "");
    $descricao       = trim($_POST["descricao"] ?? "");
    $valor           = $_POST["valor"] ?? "";
    $data_vencimento = $_POST["data_vencimento"] ?? "";
    $pago_em         = nulo_se_vazio($_POST["pago_em"] ?? "");
    $tipo            = strtoupper(trim($_POST["tipo"] ?? ""));
    $status          = strtoupper(trim($_POST["status"] ?? ""));

    if ($id === "") {
        responder(false, "Informe a despesa.", 422);
    }
    if ($descricao === "" || mb_strlen($descricao) > 255) {
        responder(false, "Informe a descrição (até 255 caracteres).", 422);
    }
    if (!is_numeric($valor) || (float)$valor <= 0 || (float)$valor > 99999999.99) {
        responder(false, "Informe um valor válido.", 422);
    }
    if (!data_valida($data_vencimento)) {
        responder(false, "Informe uma data de vencimento válida.", 422);
    }
    if (!in_array($tipo, ["FIXA", "VARIAVEL"], true)) {
        responder(false, "Tipo inválido.", 422);
    }
    if (!in_array($status, ["PENDENTE", "PAGO", "CANCELADO"], true)) {
        responder(false, "Status inválido.", 422);
    }
    if ($categoria_id === "") {
        responder(false, "Selecione uma categoria.", 422);
    }
    if ($pago_em !== null && !data_valida($pago_em)) {
        responder(false, "Informe uma data de pagamento válida.", 422);
    }

    // data de pagamento só faz sentido para despesa paga
    if ($status === "PAGO") {
        $pago_em = $pago_em ?? date("Y-m-d");
    } else {
        $pago_em = null;
    }

    $stmt = $conexao->prepare(
        "SELECT id FROM categorias
         WHERE id = ? AND empresa_id = ? AND tipo = 'DESPESA' LIMIT 1"
    );
    $stmt->bind_param("ss", $categoria_id, $empresa_id);
    $stmt->execute();
    $ok = $stmt->get_result()->num_rows > 0;
    $stmt->close();

    if (!$ok) {
        responder(false, "Categoria de despesa inválida.", 422);
    }

    if ($fornecedor_id !== null) {
        $stmt = $conexao->prepare(
            "SELECT id FROM fornecedores WHERE id = ? AND empresa_id = ? LIMIT 1"
        );
        $stmt->bind_param("ss", $fornecedor_id, $empresa_id);
        $stmt->execute();
        $ok = $stmt->get_result()->num_rows > 0;
        $stmt->close();

        if (!$ok) {
            responder(false, "Fornecedor inválido.", 422);
        }
    }

    $valor = (float)$valor;

    $stmt = $conexao->prepare(
        "UPDATE despesas SET
            categoria_id = ?, fornecedor_id = ?, descricao = ?, valor = ?,
            data_vencimento = ?, pago_em = ?, tipo = ?, status = ?
         WHERE id = ? AND empresa_id = ?"
    );
    $stmt->bind_param(
        "sssdssssss",
        $categoria_id, $fornecedor_id, $descricao, $valor,
        $data_vencimento, $pago_em, $tipo, $status,
        $id, $empresa_id
    );

    if (!$stmt->execute()) {
        $stmt->close();
        responder(false, "Erro ao editar a despesa.", 500);
    }
    $stmt->close();

    // affected_rows = 0 também ocorre quando nada mudou; confirma se existe
    $stmt = $conexao->prepare("SELECT id FROM despesas WHERE id = ? AND empresa_id = ?");
    $stmt->bind_param("ss", $id, $empresa_id);
    $stmt->execute();
    $existe = $stmt->get_result()->num_rows > 0;
    $stmt->close();

    if (!$existe) {
        responder(false, "Despesa não encontrada.", 404);
    }

    responder(true, "Despesa atualizada com sucesso!");
}


// ============================================================
// PAGAR
// ============================================================

if ($acao === "pagar") {

    $id = trim($_POST["id"] ?? "");

    $stmt = $conexao->prepare(
        "UPDATE despesas SET status = 'PAGO', pago_em = CURDATE()
         WHERE id = ? AND empresa_id = ? AND status = 'PENDENTE'"
    );
    $stmt->bind_param("ss", $id, $empresa_id);

    if (!$stmt->execute()) {
        $stmt->close();
        responder(false, "Erro ao pagar a despesa.", 500);
    }

    $alterou = $stmt->affected_rows > 0;
    $stmt->close();

    if (!$alterou) {
        responder(false, "Só é possível pagar despesas pendentes.", 409);
    }

    responder(true, "Despesa marcada como paga!");
}


// ============================================================
// CANCELAR
// ============================================================

if ($acao === "cancelar") {

    $id = trim($_POST["id"] ?? "");

    $stmt = $conexao->prepare(
        "UPDATE despesas SET status = 'CANCELADO', pago_em = NULL
         WHERE id = ? AND empresa_id = ? AND status = 'PENDENTE'"
    );
    $stmt->bind_param("ss", $id, $empresa_id);
    $stmt->execute();
    $alterou = $stmt->affected_rows > 0;
    $stmt->close();

    if (!$alterou) {
        responder(false, "Só é possível cancelar despesas pendentes.", 409);
    }

    responder(true, "Despesa cancelada.");
}


// ============================================================
// EXCLUIR
// ============================================================

if ($acao === "excluir") {

    $id = trim($_POST["id"] ?? "");

    $stmt = $conexao->prepare(
        "DELETE FROM despesas WHERE id = ? AND empresa_id = ?"
    );
    $stmt->bind_param("ss", $id, $empresa_id);

    if (!$stmt->execute()) {
        $stmt->close();
        responder(false, "Erro ao excluir a despesa.", 500);
    }

    $apagou = $stmt->affected_rows > 0;
    $stmt->close();

    if (!$apagou) {
        responder(false, "Despesa não encontrada.", 404);
    }

    responder(true, "Despesa excluída!");
}


responder(false, "Ação inválida.", 400);
