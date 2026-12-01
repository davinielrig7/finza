<?php

require_once __DIR__ . "/../config/conexao.php";
require_once __DIR__ . "/../config/auth.php";

$empresa_id = exigir_login_api();

$acao = $_POST["acao"] ?? $_GET["acao"] ?? "";

const TIPOS_RECEITA  = ["FIXA", "VARIAVEL"];
const STATUS_RECEITA = ["PENDENTE", "RECEBIDA", "CANCELADA"];


// Valida e devolve os campos do formulário (cadastro e edição)
function ler_campos_receita(mysqli $conexao, string $empresa_id): array
{
    $categoria_id    = trim($_POST["categoria_id"] ?? "");
    $cliente_id      = nulo_se_vazio($_POST["cliente_id"] ?? "");
    $descricao       = trim($_POST["descricao"] ?? "");
    $valor           = $_POST["valor"] ?? "";
    $data_vencimento = $_POST["data_vencimento"] ?? "";
    $recebido_em     = nulo_se_vazio($_POST["recebido_em"] ?? "");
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
    if ($recebido_em !== null && !data_valida($recebido_em)) {
        responder(false, "Data de recebimento inválida.", 422);
    }
    if (!in_array($tipo, TIPOS_RECEITA, true)) {
        responder(false, "Tipo de receita inválido.", 422);
    }
    if (!in_array($status, STATUS_RECEITA, true)) {
        responder(false, "Status inválido.", 422);
    }
    if ($categoria_id === "") {
        responder(false, "Selecione uma categoria.", 422);
    }

    // recebido_em só faz sentido para receitas RECEBIDAS
    if ($status === "RECEBIDA") {
        $recebido_em = $recebido_em ?? date("Y-m-d");
    } else {
        $recebido_em = null;
    }

    // categoria: da empresa e do tipo RECEITA
    $stmt = $conexao->prepare(
        "SELECT id FROM categorias
         WHERE id = ? AND empresa_id = ? AND tipo = 'RECEITA' LIMIT 1"
    );
    $stmt->bind_param("ss", $categoria_id, $empresa_id);
    $stmt->execute();
    $ok = $stmt->get_result()->num_rows > 0;
    $stmt->close();
    if (!$ok) {
        responder(false, "Categoria de receita inválida.", 422);
    }

    if ($cliente_id !== null) {
        $stmt = $conexao->prepare(
            "SELECT id FROM clientes WHERE id = ? AND empresa_id = ? LIMIT 1"
        );
        $stmt->bind_param("ss", $cliente_id, $empresa_id);
        $stmt->execute();
        $ok = $stmt->get_result()->num_rows > 0;
        $stmt->close();
        if (!$ok) {
            responder(false, "Cliente inválido.", 422);
        }
    }

    return [
        $categoria_id, $cliente_id, $descricao, (float)$valor,
        $data_vencimento, $recebido_em, $tipo, $status
    ];
}


// ============================================================
// OPÇÕES (categorias de RECEITA + clientes)
// ============================================================

if ($acao === "opcoes") {

    $stmt = $conexao->prepare(
        "SELECT id, nome FROM categorias
         WHERE empresa_id = ? AND tipo = 'RECEITA' ORDER BY nome"
    );
    $stmt->bind_param("s", $empresa_id);
    $stmt->execute();
    $categorias = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();

    $stmt = $conexao->prepare(
        "SELECT id, nome FROM clientes WHERE empresa_id = ? ORDER BY nome"
    );
    $stmt->bind_param("s", $empresa_id);
    $stmt->execute();
    $clientes = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();

    responder(true, "OK", 200, ["categorias" => $categorias, "clientes" => $clientes]);
}


// ============================================================
// LISTAR
// "atrasada" é calculado: PENDENTE com vencimento no passado
// (não existe esse status no banco)
// ============================================================

if ($acao === "listar") {

    $stmt = $conexao->prepare(
        "SELECT r.id, r.descricao, r.valor, r.data_vencimento, r.recebido_em,
                r.tipo, r.status, r.categoria_id, r.cliente_id,
                (r.status = 'PENDENTE' AND r.data_vencimento < CURDATE()) AS atrasada,
                c.nome  AS categoria,
                cl.nome AS cliente
         FROM receitas r
         LEFT JOIN categorias c ON c.id  = r.categoria_id
         LEFT JOIN clientes  cl ON cl.id = r.cliente_id
         WHERE r.empresa_id = ?
         ORDER BY r.data_vencimento DESC"
    );
    $stmt->bind_param("s", $empresa_id);
    $stmt->execute();
    $receitas = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();

    foreach ($receitas as &$r) {
        $r["atrasada"] = (bool)$r["atrasada"];
    }
    unset($r);

    responder(true, "OK", 200, ["receitas" => $receitas]);
}


// ============================================================
// CADASTRAR
// ============================================================

if ($acao === "cadastrar") {

    [$categoria_id, $cliente_id, $descricao, $valor,
     $data_vencimento, $recebido_em, $tipo, $status] = ler_campos_receita($conexao, $empresa_id);

    $id = gerar_uuid();

    $stmt = $conexao->prepare(
        "INSERT INTO receitas
            (id, empresa_id, categoria_id, cliente_id, descricao,
             valor, data_vencimento, recebido_em, tipo, status)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
    );
    $stmt->bind_param(
        "sssssdssss",
        $id, $empresa_id, $categoria_id, $cliente_id, $descricao,
        $valor, $data_vencimento, $recebido_em, $tipo, $status
    );

    if (!$stmt->execute()) {
        $stmt->close();
        responder(false, "Erro ao cadastrar a receita.", 500);
    }

    $stmt->close();
    responder(true, "Receita cadastrada com sucesso!", 201, ["id" => $id]);
}


// ============================================================
// EDITAR
// ============================================================

if ($acao === "editar") {

    $id = trim($_POST["id"] ?? "");
    if ($id === "") {
        responder(false, "Informe a receita.", 422);
    }

    [$categoria_id, $cliente_id, $descricao, $valor,
     $data_vencimento, $recebido_em, $tipo, $status] = ler_campos_receita($conexao, $empresa_id);

    $stmt = $conexao->prepare(
        "UPDATE receitas SET
            categoria_id = ?, cliente_id = ?, descricao = ?, valor = ?,
            data_vencimento = ?, recebido_em = ?, tipo = ?, status = ?
         WHERE id = ? AND empresa_id = ?"
    );
    $stmt->bind_param(
        "sssdssssss",
        $categoria_id, $cliente_id, $descricao, $valor,
        $data_vencimento, $recebido_em, $tipo, $status,
        $id, $empresa_id
    );

    if (!$stmt->execute()) {
        $stmt->close();
        responder(false, "Erro ao editar a receita.", 500);
    }
    $stmt->close();

    // affected_rows = 0 também ocorre quando nada mudou; confirma se existe
    $stmt = $conexao->prepare("SELECT id FROM receitas WHERE id = ? AND empresa_id = ?");
    $stmt->bind_param("ss", $id, $empresa_id);
    $stmt->execute();
    $existe = $stmt->get_result()->num_rows > 0;
    $stmt->close();

    if (!$existe) {
        responder(false, "Receita não encontrada.", 404);
    }

    responder(true, "Receita atualizada com sucesso!");
}


// ============================================================
// RECEBER (marcar como recebida)
// ============================================================

if ($acao === "receber") {

    $id = trim($_POST["id"] ?? "");

    $stmt = $conexao->prepare(
        "UPDATE receitas SET status = 'RECEBIDA', recebido_em = CURDATE()
         WHERE id = ? AND empresa_id = ? AND status = 'PENDENTE'"
    );
    $stmt->bind_param("ss", $id, $empresa_id);
    $stmt->execute();
    $alterou = $stmt->affected_rows > 0;
    $stmt->close();

    if (!$alterou) {
        responder(false, "Só é possível receber receitas pendentes.", 409);
    }

    responder(true, "Receita marcada como recebida!");
}


// ============================================================
// EXCLUIR
// ============================================================

if ($acao === "excluir") {

    $id = trim($_POST["id"] ?? "");

    $stmt = $conexao->prepare("DELETE FROM receitas WHERE id = ? AND empresa_id = ?");
    $stmt->bind_param("ss", $id, $empresa_id);

    if (!$stmt->execute()) {
        $stmt->close();
        responder(false, "Erro ao excluir a receita.", 500);
    }

    $apagou = $stmt->affected_rows > 0;
    $stmt->close();

    if (!$apagou) {
        responder(false, "Receita não encontrada.", 404);
    }

    responder(true, "Receita excluída!");
}


responder(false, "Ação inválida.", 400);
