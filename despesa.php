<?php

require_once "config/conexao.php";

/*
|--------------------------------------------------------------------------
| PEGAR UMA EMPRESA EXISTENTE
|--------------------------------------------------------------------------
*/

$sql = "SELECT id, nome FROM empresas LIMIT 1";

$resultado = $conexao->query($sql);

if (!$resultado) {
    die("Erro ao buscar empresa: " . $conexao->error);
}

if ($resultado->num_rows === 0) {
    die("Nenhuma empresa cadastrada. Cadastre uma empresa primeiro.");
}

$empresa = $resultado->fetch_assoc();

$empresa_id = $empresa['id'];


/*
|--------------------------------------------------------------------------
| CRIAR CATEGORIA DE TESTE SE NÃO EXISTIR
|--------------------------------------------------------------------------
*/

$sql = "
    SELECT id
    FROM categorias
    WHERE empresa_id = ?
    LIMIT 1
";

$stmt = $conexao->prepare($sql);

$stmt->bind_param(
    "s",
    $empresa_id
);

$stmt->execute();

$resultado = $stmt->get_result();


if ($resultado->num_rows === 0) {

    $categoria_id = sprintf(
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

    $nome = "Despesas Operacionais";
    $tipo = "DESPESA";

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

    $stmt->bind_param(
        "ssss",
        $categoria_id,
        $empresa_id,
        $nome,
        $tipo
    );

    $stmt->execute();
}


/*
|--------------------------------------------------------------------------
| BUSCAR CATEGORIAS
|--------------------------------------------------------------------------
*/

$sql = "
    SELECT id, nome
    FROM categorias
    WHERE empresa_id = ?
    ORDER BY nome
";

$stmt = $conexao->prepare($sql);

$stmt->bind_param(
    "s",
    $empresa_id
);

$stmt->execute();

$resultado = $stmt->get_result();

$categorias = [];

while ($linha = $resultado->fetch_assoc()) {

    $categorias[] = $linha;

}


/*
|--------------------------------------------------------------------------
| CRIAR FORNECEDOR DE TESTE SE NÃO EXISTIR
|--------------------------------------------------------------------------
*/

$sql = "
    SELECT id
    FROM fornecedores
    WHERE empresa_id = ?
    LIMIT 1
";

$stmt = $conexao->prepare($sql);

$stmt->bind_param(
    "s",
    $empresa_id
);

$stmt->execute();

$resultado = $stmt->get_result();


if ($resultado->num_rows === 0) {

    $fornecedor_id = sprintf(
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

    $nome = "Fornecedor de Teste";
    $documento = "00000000000";
    $email = "fornecedor@teste.com";
    $telefone = "00000000000";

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

    $stmt->bind_param(
        "ssssss",
        $fornecedor_id,
        $empresa_id,
        $nome,
        $documento,
        $email,
        $telefone
    );

    $stmt->execute();
}


/*
|--------------------------------------------------------------------------
| BUSCAR FORNECEDORES
|--------------------------------------------------------------------------
*/

$sql = "
    SELECT id, nome
    FROM fornecedores
    WHERE empresa_id = ?
    ORDER BY nome
";

$stmt = $conexao->prepare($sql);

$stmt->bind_param(
    "s",
    $empresa_id
);

$stmt->execute();

$resultado = $stmt->get_result();

$fornecedores = [];

while ($linha = $resultado->fetch_assoc()) {

    $fornecedores[] = $linha;

}

?>

<!DOCTYPE html>

<html lang="pt-br">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Despesas - Finance OS</title>

    <style>

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f6f8;
        }

        .container {
            width: 90%;
            max-width: 1100px;
            margin: 40px auto;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 25px;
            box-shadow: 0 3px 15px rgba(0,0,0,.08);
        }

        h1 {
            margin-bottom: 25px;
        }

        h2 {
            margin-top: 0;
        }

        .empresa {
            background: #e0f2fe;
            padding: 12px;
            border-radius: 7px;
            margin-bottom: 20px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .campo {
            display: flex;
            flex-direction: column;
        }

        .campo-full {
            grid-column: 1 / -1;
        }

        label {
            margin-bottom: 6px;
            font-weight: bold;
        }

        input,
        select {
            padding: 11px;
            border: 1px solid #ccc;
            border-radius: 7px;
            font-size: 15px;
        }

        button {
            border: none;
            padding: 12px 18px;
            border-radius: 7px;
            cursor: pointer;
            font-weight: bold;
        }

        .btn-primary {
            background: #2563eb;
            color: white;
        }

        .btn-danger {
            background: #dc2626;
            color: white;
        }

        .btn-success {
            background: #16a34a;
            color: white;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #f1f5f9;
        }

        .mensagem {
            padding: 12px;
            border-radius: 7px;
            margin-bottom: 20px;
            display: none;
        }

        .sucesso {
            background: #dcfce7;
            color: #166534;
        }

        .erro {
            background: #fee2e2;
            color: #991b1b;
        }

        @media (max-width: 700px) {

            .form-grid {
                grid-template-columns: 1fr;
            }

            .campo-full {
                grid-column: auto;
            }

        }

    </style>

</head>

<body>

<div class="container">

    <h1>Despesas</h1>

    <div class="empresa">

        Empresa atual:

        <strong>
            <?= htmlspecialchars($empresa['nome']) ?>
        </strong>

    </div>


    <div
        id="mensagem"
        class="mensagem"
    ></div>


    <div class="card">

        <h2>Nova despesa</h2>

        <form id="formDespesa">

            <div class="form-grid">

                <div class="campo campo-full">

                    <label>
                        Descrição
                    </label>

                    <input
                        type="text"
                        name="descricao"
                        placeholder="Ex: Compra de materiais"
                        required
                    >

                </div>


                <div class="campo">

                    <label>
                        Valor
                    </label>

                    <input
                        type="number"
                        name="valor"
                        step="0.01"
                        min="0"
                        placeholder="0.00"
                        required
                    >

                </div>


                <div class="campo">

                    <label>
                        Data de vencimento
                    </label>

                    <input
                        type="date"
                        name="data_vencimento"
                        required
                    >

                </div>


                <div class="campo">

                    <label>
                        Categoria
                    </label>

                    <select
                        name="categoria_id"
                        required
                    >

                        <?php foreach ($categorias as $categoria): ?>

                            <option
                                value="<?= htmlspecialchars($categoria['id']) ?>"
                            >
                                <?= htmlspecialchars($categoria['nome']) ?>
                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>


                <div class="campo">

                    <label>
                        Fornecedor
                    </label>

                    <select
                        name="fornecedor_id"
                    >

                        <option value="">
                            Sem fornecedor
                        </option>

                        <?php foreach ($fornecedores as $fornecedor): ?>

                            <option
                                value="<?= htmlspecialchars($fornecedor['id']) ?>"
                            >
                                <?= htmlspecialchars($fornecedor['nome']) ?>
                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>


                <div class="campo">

                    <label>
                        Tipo
                    </label>

                    <select
                        name="tipo"
                        required
                    >

                        <option value="FIXA">
                            Fixa
                        </option>

                        <option value="VARIAVEL">
                            Variável
                        </option>

                    </select>

                </div>


                <div class="campo">

                    <label>
                        Status
                    </label>

                    <select
                        name="status"
                        required
                    >

                        <option value="PENDENTE">
                            Pendente
                        </option>

                        <option value="PAGO">
                            Pago
                        </option>

                        <option value="CANCELADO">
                            Cancelado
                        </option>

                    </select>

                </div>


                <div class="campo campo-full">

                    <button
                        type="submit"
                        class="btn-primary"
                    >
                        Cadastrar despesa
                    </button>

                </div>

            </div>

        </form>

    </div>


    <div class="card">

        <h2>Despesas cadastradas</h2>

        <table>

            <thead>

                <tr>

                    <th>Descrição</th>
                    <th>Fornecedor</th>
                    <th>Categoria</th>
                    <th>Valor</th>
                    <th>Vencimento</th>
                    <th>Tipo</th>
                    <th>Status</th>
                    <th>Ações</th>

                </tr>

            </thead>

            <tbody id="listaDespesas">

                <tr>

                    <td colspan="8">
                        Carregando...
                    </td>

                </tr>

            </tbody>

        </table>

    </div>

</div>


<script>

const form = document.getElementById("formDespesa");

const mensagem = document.getElementById("mensagem");

const lista = document.getElementById("listaDespesas");


function mostrarMensagem(texto, sucesso = true) {

    mensagem.textContent = texto;

    mensagem.className =
        "mensagem " +
        (sucesso ? "sucesso" : "erro");

    mensagem.style.display = "block";

    setTimeout(() => {

        mensagem.style.display = "none";

    }, 4000);
}


form.addEventListener("submit", async function(e) {

    e.preventDefault();

    const dados = new FormData(form);

    dados.append("acao", "cadastrar");

    try {

        const resposta = await fetch(
            "backend/despesa.php",
            {
                method: "POST",
                body: dados
            }
        );

        const resultado = await resposta.json();

        mostrarMensagem(
            resultado.mensagem,
            resultado.sucesso
        );

        if (resultado.sucesso) {

            form.reset();

            carregarDespesas();

        }

    } catch (erro) {

        console.error(erro);

        mostrarMensagem(
            "Erro ao comunicar com o backend.",
            false
        );

    }

});


async function carregarDespesas() {

    try {

        const resposta = await fetch(
            "backend/despesa.php?acao=listar"
        );

        const resultado = await resposta.json();

        lista.innerHTML = "";

        if (
            !resultado.sucesso ||
            resultado.despesas.length === 0
        ) {

            lista.innerHTML = `
                <tr>
                    <td colspan="8">
                        Nenhuma despesa cadastrada.
                    </td>
                </tr>
            `;

            return;
        }


        resultado.despesas.forEach(despesa => {

            const tr = document.createElement("tr");

            const valor = Number(
                despesa.valor
            ).toLocaleString(
                "pt-BR",
                {
                    style: "currency",
                    currency: "BRL"
                }
            );


            tr.innerHTML = `

                <td>
                    ${despesa.descricao}
                </td>

                <td>
                    ${despesa.fornecedor ?? "—"}
                </td>

                <td>
                    ${despesa.categoria}
                </td>

                <td>
                    ${valor}
                </td>

                <td>
                    ${despesa.data_vencimento}
                </td>

                <td>
                    ${despesa.tipo}
                </td>

                <td>
                    ${despesa.status}
                </td>

                <td>

                    ${
                        despesa.status !== "PAGO"
                        ? `
                            <button
                                class="btn-success"
                                onclick="pagar('${despesa.id}')"
                            >
                                Pagar
                            </button>
                        `
                        : ""
                    }

                    <button
                        class="btn-danger"
                        onclick="excluir('${despesa.id}')"
                    >
                        Excluir
                    </button>

                </td>

            `;

            lista.appendChild(tr);

        });

    } catch (erro) {

        console.error(erro);

        lista.innerHTML = `
            <tr>
                <td colspan="8">
                    Erro ao carregar despesas.
                </td>
            </tr>
        `;

    }

}


async function pagar(id) {

    if (!confirm("Marcar esta despesa como paga?")) {
        return;
    }

    const dados = new FormData();

    dados.append("acao", "pagar");

    dados.append("id", id);


    const resposta = await fetch(
        "backend/despesa.php",
        {
            method: "POST",
            body: dados
        }
    );

    const resultado = await resposta.json();

    mostrarMensagem(
        resultado.mensagem,
        resultado.sucesso
    );

    carregarDespesas();

}


async function excluir(id) {

    if (!confirm("Excluir esta despesa?")) {
        return;
    }

    const dados = new FormData();

    dados.append("acao", "excluir");

    dados.append("id", id);


    const resposta = await fetch(
        "backend/despesa.php",
        {
            method: "POST",
            body: dados
        }
    );

    const resultado = await resposta.json();

    mostrarMensagem(
        resultado.mensagem,
        resultado.sucesso
    );

    carregarDespesas();

}


carregarDespesas();

</script>

</body>

</html>
