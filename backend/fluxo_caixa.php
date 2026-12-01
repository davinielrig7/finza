<?php
// Fluxo de caixa = movimentações manuais (tabela fluxo_caixa)
//                + receitas RECEBIDAS (entradas, na data recebido_em)
//                + despesas PAGAS     (saídas,   na data pago_em)
// Receitas/despesas entram automaticamente, sem duplicar registros no banco.

require_once __DIR__ . "/../config/conexao.php";
require_once __DIR__ . "/../config/auth.php";

$empresa_id = exigir_login_api();

$acao = $_POST["acao"] ?? $_GET["acao"] ?? "";


if ($acao === "listar") {

    $sql = "
        SELECT id, data, tipo, descricao, valor, 'MANUAL' AS origem
        FROM fluxo_caixa WHERE empresa_id = ?

        UNION ALL

        SELECT id, recebido_em AS data, 'ENTRADA' AS tipo, descricao, valor, 'RECEITA' AS origem
        FROM receitas
        WHERE empresa_id = ? AND status = 'RECEBIDA' AND recebido_em IS NOT NULL

        UNION ALL

        SELECT id, pago_em AS data, 'SAIDA' AS tipo, descricao, valor, 'DESPESA' AS origem
        FROM despesas
        WHERE empresa_id = ? AND status = 'PAGO' AND pago_em IS NOT NULL

        ORDER BY data DESC, descricao ASC
    ";

    $stmt = $conexao->prepare($sql);
    $stmt->bind_param("sss", $empresa_id, $empresa_id, $empresa_id);
    $stmt->execute();
    $movs = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();

    $entradas = 0.0;
    $saidas = 0.0;
    foreach ($movs as $m) {
        if ($m["tipo"] === "ENTRADA") $entradas += (float)$m["valor"];
        else $saidas += (float)$m["valor"];
    }

    responder(true, "OK", 200, [
        "movimentacoes" => $movs,
        "entradas"      => $entradas,
        "saidas"        => $saidas,
        "saldo"         => $entradas - $saidas
    ]);
}


if ($acao === "cadastrar") {

    $data      = $_POST["data"] ?? "";
    $tipo      = strtoupper(trim($_POST["tipo"] ?? ""));
    $descricao = trim($_POST["descricao"] ?? "");
    $valor     = $_POST["valor"] ?? "";

    if (!data_valida($data)) {
        responder(false, "Informe uma data válida.", 422);
    }
    if (!in_array($tipo, ["ENTRADA", "SAIDA"], true)) {
        responder(false, "Tipo inválido.", 422);
    }
    if ($descricao === "" || mb_strlen($descricao) > 255) {
        responder(false, "Informe a descrição (até 255 caracteres).", 422);
    }
    if (!is_numeric($valor) || (float)$valor <= 0 || (float)$valor > 99999999.99) {
        responder(false, "Informe um valor válido.", 422);
    }

    $id = gerar_uuid();
    $valor = (float)$valor;

    $stmt = $conexao->prepare(
        "INSERT INTO fluxo_caixa (id, empresa_id, data, tipo, descricao, valor)
         VALUES (?, ?, ?, ?, ?, ?)"
    );
    $stmt->bind_param("sssssd", $id, $empresa_id, $data, $tipo, $descricao, $valor);

    if (!$stmt->execute()) {
        $stmt->close();
        responder(false, "Erro ao registrar a movimentação.", 500);
    }

    $stmt->close();
    responder(true, "Movimentação registrada!", 201, ["id" => $id]);
}


// Só movimentações manuais podem ser excluídas aqui
// (receitas/despesas se removem nas telas delas)
if ($acao === "excluir") {

    $id = trim($_POST["id"] ?? "");

    $stmt = $conexao->prepare("DELETE FROM fluxo_caixa WHERE id = ? AND empresa_id = ?");
    $stmt->bind_param("ss", $id, $empresa_id);
    $stmt->execute();
    $apagou = $stmt->affected_rows > 0;
    $stmt->close();

    if (!$apagou) {
        responder(false, "Movimentação manual não encontrada.", 404);
    }

    responder(true, "Movimentação excluída!");
}


responder(false, "Ação inválida.", 400);
