<?php

require_once __DIR__ . "/../config/conexao.php";
require_once __DIR__ . "/../config/auth.php";

$empresa_id = exigir_login_api();

$acao = $_POST["acao"] ?? $_GET["acao"] ?? "";


function ler_campos_funcionario(): array
{
    $nome       = trim($_POST["nome"] ?? "");
    $cargo      = nulo_se_vazio($_POST["cargo"] ?? "");
    $salario    = $_POST["salario"] ?? "";
    $beneficios = nulo_se_vazio($_POST["beneficios"] ?? "");
    $custo      = nulo_se_vazio($_POST["custo_estimado"] ?? "");

    if ($nome === "" || mb_strlen($nome) > 255) {
        responder(false, "Informe o nome (até 255 caracteres).", 422);
    }
    if ($cargo !== null && mb_strlen($cargo) > 255) {
        responder(false, "O cargo deve ter no máximo 255 caracteres.", 422);
    }
    if ($beneficios !== null && mb_strlen($beneficios) > 255) {
        responder(false, "Os benefícios devem ter no máximo 255 caracteres.", 422);
    }
    if (!is_numeric($salario) || (float)$salario < 0 || (float)$salario > 99999999.99) {
        responder(false, "Informe um salário válido.", 422);
    }
    if ($custo !== null && (!is_numeric($custo) || (float)$custo < 0 || (float)$custo > 99999999.99)) {
        responder(false, "Informe um custo estimado válido.", 422);
    }

    return [$nome, $cargo, (float)$salario, $beneficios, $custo === null ? null : (float)$custo];
}


if ($acao === "listar") {

    $stmt = $conexao->prepare(
        "SELECT id, nome, cargo, salario, beneficios, custo_estimado
         FROM funcionarios WHERE empresa_id = ? ORDER BY nome"
    );
    $stmt->bind_param("s", $empresa_id);
    $stmt->execute();
    $lista = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();

    responder(true, "OK", 200, ["funcionarios" => $lista]);
}


if ($acao === "cadastrar") {

    [$nome, $cargo, $salario, $beneficios, $custo] = ler_campos_funcionario();
    $id = gerar_uuid();

    $stmt = $conexao->prepare(
        "INSERT INTO funcionarios
            (id, empresa_id, nome, cargo, salario, beneficios, custo_estimado)
         VALUES (?, ?, ?, ?, ?, ?, ?)"
    );
    $stmt->bind_param("ssssdsd", $id, $empresa_id, $nome, $cargo, $salario, $beneficios, $custo);

    if (!$stmt->execute()) {
        $stmt->close();
        responder(false, "Erro ao cadastrar o funcionário.", 500);
    }

    $stmt->close();
    responder(true, "Funcionário cadastrado com sucesso!", 201, ["id" => $id]);
}


if ($acao === "editar") {

    $id = trim($_POST["id"] ?? "");
    if ($id === "") {
        responder(false, "Informe o funcionário.", 422);
    }

    [$nome, $cargo, $salario, $beneficios, $custo] = ler_campos_funcionario();

    $stmt = $conexao->prepare(
        "UPDATE funcionarios
         SET nome = ?, cargo = ?, salario = ?, beneficios = ?, custo_estimado = ?
         WHERE id = ? AND empresa_id = ?"
    );
    $stmt->bind_param("ssdsdss", $nome, $cargo, $salario, $beneficios, $custo, $id, $empresa_id);

    if (!$stmt->execute()) {
        $stmt->close();
        responder(false, "Erro ao atualizar o funcionário.", 500);
    }
    $stmt->close();

    $stmt = $conexao->prepare("SELECT id FROM funcionarios WHERE id = ? AND empresa_id = ?");
    $stmt->bind_param("ss", $id, $empresa_id);
    $stmt->execute();
    $existe = $stmt->get_result()->num_rows > 0;
    $stmt->close();

    if (!$existe) {
        responder(false, "Funcionário não encontrado.", 404);
    }

    responder(true, "Funcionário atualizado com sucesso!");
}


if ($acao === "excluir") {

    $id = trim($_POST["id"] ?? "");

    $stmt = $conexao->prepare("DELETE FROM funcionarios WHERE id = ? AND empresa_id = ?");
    $stmt->bind_param("ss", $id, $empresa_id);

    if (!$stmt->execute()) {
        $stmt->close();
        responder(false, "Erro ao excluir o funcionário.", 500);
    }

    $apagou = $stmt->affected_rows > 0;
    $stmt->close();

    if (!$apagou) {
        responder(false, "Funcionário não encontrado.", 404);
    }

    responder(true, "Funcionário excluído!");
}


responder(false, "Ação inválida.", 400);
