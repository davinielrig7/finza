<?php

require_once "../config/conexao.php";

header("Content-Type: application/json; charset=utf-8");


/*
|--------------------------------------------------------------------------
| PEGAR EMPRESA EXISTENTE
|--------------------------------------------------------------------------
*/

$sql = "SELECT id FROM empresas LIMIT 1";

$resultado = $conexao->query($sql);

if (!$resultado || $resultado->num_rows === 0) {

    echo json_encode([
        "sucesso" => false,
        "mensagem" => "Nenhuma empresa cadastrada."
    ]);

    exit;
}

$empresa = $resultado->fetch_assoc();

$empresa_id = $empresa['id'];


$acao = $_POST['acao'] ?? $_GET['acao'] ?? '';


// ============================================================
// CADASTRAR
// ============================================================

if ($acao === "cadastrar") {

    $categoria_id =
        $_POST['categoria_id'] ?? '';

    $fornecedor_id =
        $_POST['fornecedor_id'] ?? '';

    $descricao =
        trim($_POST['descricao'] ?? '');

    $valor =
        $_POST['valor'] ?? '';

    $data_vencimento =
        $_POST['data_vencimento'] ?? '';

    $tipo =
        $_POST['tipo'] ?? '';

    $status =
        $_POST['status'] ?? 'PENDENTE';


    if ($descricao === '') {

        echo json_encode([
            "sucesso" => false,
            "mensagem" => "Informe a descrição."
        ]);

        exit;
    }


    if (!is_numeric($valor) || $valor <= 0) {

        echo json_encode([
            "sucesso" => false,
            "mensagem" => "Informe um valor válido."
        ]);

        exit;
    }


    if ($categoria_id === '') {

        echo json_encode([
            "sucesso" => false,
            "mensagem" => "Selecione uma categoria."
        ]);

        exit;
    }


    /*
    |--------------------------------------------------------------------------
    | Verificar categoria pertence à empresa
    |--------------------------------------------------------------------------
    */

    $sql = "
        SELECT id
        FROM categorias
        WHERE id = ?
        AND empresa_id = ?
        LIMIT 1
    ";

    $stmt = $conexao->prepare($sql);

    $stmt->bind_param(
        "ss",
        $categoria_id,
        $empresa_id
    );

    $stmt->execute();

    $resultado = $stmt->get_result();


    if ($resultado->num_rows === 0) {

        echo json_encode([
            "sucesso" => false,
            "mensagem" =>
                "A categoria não pertence à empresa."
        ]);

        exit;
    }


    /*
    |--------------------------------------------------------------------------
    | Verificar fornecedor
    |--------------------------------------------------------------------------
    */

    if ($fornecedor_id !== '') {

        $sql = "
            SELECT id
            FROM fornecedores
            WHERE id = ?
            AND empresa_id = ?
            LIMIT 1
        ";

        $stmt = $conexao->prepare($sql);

        $stmt->bind_param(
            "ss",
            $fornecedor_id,
            $empresa_id
        );

        $stmt->execute();

        $resultado = $stmt->get_result();


        if ($resultado->num_rows === 0) {

            echo json_encode([
                "sucesso" => false,
                "mensagem" =>
                    "O fornecedor não pertence à empresa."
            ]);

            exit;
        }

    } else {

        $fornecedor_id = null;

    }


    /*
    |--------------------------------------------------------------------------
    | GERAR UUID DA DESPESA
    |--------------------------------------------------------------------------
    */

    $id = sprintf(
        '%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
        mt_rand(0, 0xffff),
        mt_rand(0, 0xffff),
        mt_rand(0, 0xffff),
        mt_rand(0, 0x0fff) | 0x4000,
        mt_rand(0, 0x3fff) | 0x8000,
        mt_rand(0, 0xffff),
        mt_rand(0, 0xffff),
        mt_rand(0, 0xffff)
    );


    /*
    |--------------------------------------------------------------------------
    | INSERIR DESPESA
    |--------------------------------------------------------------------------
    */

    $sql = "
        INSERT INTO despesas
        (
            id,
            empresa_id,
            categoria_id,
            fornecedor_id,
            descricao,
            valor,
            data_vencimento,
            pago_em,
            tipo,
            status
        )
        VALUES
        (
            ?,
            ?,
            ?,
            ?,
            ?,
            ?,
            ?,
            NULL,
            ?,
            ?
        )
    ";


    $stmt = $conexao->prepare($sql);


    if (!$stmt) {

        echo json_encode([
            "sucesso" => false,
            "mensagem" =>
                "Erro SQL: " .
                $conexao->error
        ]);

        exit;
    }


    $stmt->bind_param(
        "sssssdsss",
        $id,
        $empresa_id,
        $categoria_id,
        $fornecedor_id,
        $descricao,
        $valor,
        $data_vencimento,
        $tipo,
        $status
    );


    if ($stmt->execute()) {

        echo json_encode([
            "sucesso" => true,
            "mensagem" =>
                "Despesa cadastrada com sucesso!"
        ]);

    } else {

        echo json_encode([
            "sucesso" => false,
            "mensagem" =>
                "Erro ao cadastrar: " .
                $stmt->error
        ]);
    }

    exit;
}


// ============================================================
// LISTAR
// ============================================================

if ($acao === "listar") {

    $sql = "
        SELECT
            d.id,
            d.descricao,
            d.valor,
            d.data_vencimento,
            d.pago_em,
            d.tipo,
            d.status,

            c.nome AS categoria,

            f.nome AS fornecedor

        FROM despesas d

        LEFT JOIN categorias c
            ON c.id = d.categoria_id

        LEFT JOIN fornecedores f
            ON f.id = d.fornecedor_id

        WHERE d.empresa_id = ?

        ORDER BY d.data_vencimento DESC
    ";


    $stmt = $conexao->prepare($sql);

    $stmt->bind_param(
        "s",
        $empresa_id
    );

    $stmt->execute();

    $resultado = $stmt->get_result();

    $despesas = [];


    while ($linha = $resultado->fetch_assoc()) {

        $despesas[] = $linha;

    }


    echo json_encode([
        "sucesso" => true,
        "despesas" => $despesas
    ]);

    exit;
}


// ============================================================
// PAGAR
// ============================================================

if ($acao === "pagar") {

    $id = $_POST['id'] ?? '';


    $sql = "
        UPDATE despesas

        SET
            status = 'PAGO',
            pago_em = CURDATE()

        WHERE id = ?

        AND empresa_id = ?
    ";


    $stmt = $conexao->prepare($sql);

    $stmt->bind_param(
        "ss",
        $id,
        $empresa_id
    );


    if ($stmt->execute()) {

        echo json_encode([
            "sucesso" => true,
            "mensagem" =>
                "Despesa marcada como paga!"
        ]);

    } else {

        echo json_encode([
            "sucesso" => false,
            "mensagem" =>
                "Erro ao pagar despesa."
        ]);

    }

    exit;
}


// ============================================================
// EXCLUIR
// ============================================================

if ($acao === "excluir") {

    $id = $_POST['id'] ?? '';


    $sql = "
        DELETE FROM despesas

        WHERE id = ?

        AND empresa_id = ?
    ";


    $stmt = $conexao->prepare($sql);

    $stmt->bind_param(
        "ss",
        $id,
        $empresa_id
    );


    if ($stmt->execute()) {

        echo json_encode([
            "sucesso" => true,
            "mensagem" =>
                "Despesa excluída!"
        ]);

    } else {

        echo json_encode([
            "sucesso" => false,
            "mensagem" =>
                "Erro ao excluir despesa."
        ]);

    }

    exit;
}


echo json_encode([
    "sucesso" => false,
    "mensagem" => "Ação inválida."
]);
