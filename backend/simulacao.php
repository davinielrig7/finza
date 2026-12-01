<?php
/*
|--------------------------------------------------------------------------
| FINZA - SIMULADOR (dados reais da empresa)
|--------------------------------------------------------------------------
| SOMENTE LEITURA: este arquivo apenas consulta (SELECT).
| Uma simulação nunca altera receitas, despesas ou saldo real.
|--------------------------------------------------------------------------
*/

session_start();

require_once "../config/conexao.php";

header("Content-Type: application/json; charset=utf-8");

if (!isset($_SESSION["empresa_id"])) {
    http_response_code(401);
    echo json_encode([
        "sucesso"  => false,
        "mensagem" => "Faça login para carregar os dados da empresa."
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

$empresa_id = $_SESSION["empresa_id"];

mysqli_report(MYSQLI_REPORT_OFF);

/* Executa SELECT preparado e devolve todas as linhas (ou null em erro) */
function consultar(mysqli $c, string $sql, string $tipos, array $params): ?array
{
    $stmt = $c->prepare($sql);
    if (!$stmt) {
        return null;
    }
    $stmt->bind_param($tipos, ...$params);
    if (!$stmt->execute()) {
        $stmt->close();
        return null;
    }
    $res   = $stmt->get_result();
    $linhas = $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
    $stmt->close();
    return $linhas;
}

$hoje        = date("Y-m-d");
$mesAtual    = date("Y-m");
$avisos      = [];

/* ---------------------------------------------------------------
   SALDO CONHECIDO (recebido - pago)
--------------------------------------------------------------- */
$r = consultar($conexao,
    "SELECT COALESCE(SUM(valor),0) t, COUNT(*) n
       FROM Receitas
      WHERE empresa_id = ? AND LOWER(status) = 'recebida'",
    "s", [$empresa_id]);
$totalRecebido = (float) ($r[0]["t"] ?? 0);
$qtdRecebidas  = (int)   ($r[0]["n"] ?? 0);

$d = consultar($conexao,
    "SELECT COALESCE(SUM(valor),0) t, COUNT(*) n
       FROM despesas
      WHERE empresa_id = ? AND UPPER(status) = 'PAGO'",
    "s", [$empresa_id]);
$totalPago  = (float) ($d[0]["t"] ?? 0);
$qtdPagas   = (int)   ($d[0]["n"] ?? 0);

$temMovimento = ($qtdRecebidas + $qtdPagas) > 0;

/* ---------------------------------------------------------------
   HISTÓRICO MENSAL (últimos 6 meses fechados)
--------------------------------------------------------------- */
$inicioHist = date("Y-m-01", strtotime("-6 months"));
$fimHist    = date("Y-m-01"); // exclui o mês atual (incompleto)

$recMes = consultar($conexao,
    "SELECT DATE_FORMAT(COALESCE(data_recebimento, data_vencimento), '%Y-%m') mes,
            SUM(valor) total
       FROM Receitas
      WHERE empresa_id = ? AND LOWER(status) = 'recebida'
        AND COALESCE(data_recebimento, data_vencimento) >= ?
        AND COALESCE(data_recebimento, data_vencimento) <  ?
      GROUP BY mes",
    "sss", [$empresa_id, $inicioHist, $fimHist]) ?? [];

$despMes = consultar($conexao,
    "SELECT DATE_FORMAT(COALESCE(pago_em, data_vencimento), '%Y-%m') mes,
            SUM(valor) total
       FROM despesas
      WHERE empresa_id = ? AND UPPER(status) = 'PAGO'
        AND COALESCE(pago_em, data_vencimento) >= ?
        AND COALESCE(pago_em, data_vencimento) <  ?
      GROUP BY mes",
    "sss", [$empresa_id, $inicioHist, $fimHist]) ?? [];

$historico = [];
foreach ($recMes as $l) {
    $historico[$l["mes"]]["receita"] = (float) $l["total"];
}
foreach ($despMes as $l) {
    $historico[$l["mes"]]["despesa"] = (float) $l["total"];
}
ksort($historico);

$hist = [];
foreach ($historico as $mes => $v) {
    $hist[] = [
        "mes"     => $mes,
        "receita" => $v["receita"] ?? 0,
        "despesa" => $v["despesa"] ?? 0,
    ];
}

$nMeses = count($hist);
$mediaReceita = $nMeses ? array_sum(array_column($hist, "receita")) / $nMeses : null;
$mediaDespesa = $nMeses ? array_sum(array_column($hist, "despesa")) / $nMeses : null;

/* ---------------------------------------------------------------
   COMPROMISSOS PENDENTES
--------------------------------------------------------------- */
$pr = consultar($conexao,
    "SELECT COALESCE(SUM(valor),0) total,
            COALESCE(SUM(CASE WHEN data_vencimento < ? THEN valor ELSE 0 END),0) vencido,
            SUM(CASE WHEN data_vencimento < ? THEN 1 ELSE 0 END) qtd_vencidas,
            COUNT(*) qtd
       FROM Receitas
      WHERE empresa_id = ? AND LOWER(status) IN ('pendente','atrasada')",
    "sss", [$hoje, $hoje, $empresa_id]);

$pd = consultar($conexao,
    "SELECT COALESCE(SUM(valor),0) total,
            COALESCE(SUM(CASE WHEN data_vencimento < ? THEN valor ELSE 0 END),0) vencido,
            SUM(CASE WHEN data_vencimento < ? THEN 1 ELSE 0 END) qtd_vencidas,
            COUNT(*) qtd
       FROM despesas
      WHERE empresa_id = ? AND UPPER(status) = 'PENDENTE'",
    "sss", [$hoje, $hoje, $empresa_id]);

/* Pendentes por mês (vencidos entram no mês atual) */
$recPend = consultar($conexao,
    "SELECT DATE_FORMAT(GREATEST(data_vencimento, ?), '%Y-%m') mes, SUM(valor) total
       FROM Receitas
      WHERE empresa_id = ? AND LOWER(status) IN ('pendente','atrasada')
      GROUP BY mes",
    "ss", [$hoje, $empresa_id]) ?? [];

$despPend = consultar($conexao,
    "SELECT DATE_FORMAT(GREATEST(data_vencimento, ?), '%Y-%m') mes, SUM(valor) total
       FROM despesas
      WHERE empresa_id = ? AND UPPER(status) = 'PENDENTE'
      GROUP BY mes",
    "ss", [$hoje, $empresa_id]) ?? [];

$pendMes = [];
foreach ($recPend as $l) {
    $pendMes[$l["mes"]]["receber"] = (float) $l["total"];
}
foreach ($despPend as $l) {
    $pendMes[$l["mes"]]["pagar"] = (float) $l["total"];
}

/* Vetor para os próximos 24 meses (índice 0 = mês atual) */
$compromissos = [];
for ($i = 0; $i < 24; $i++) {
    $m = date("Y-m", strtotime(date("Y-m-01") . " +$i months"));
    $compromissos[] = [
        "mes"     => $m,
        "receber" => $pendMes[$m]["receber"] ?? 0,
        "pagar"   => $pendMes[$m]["pagar"]   ?? 0,
    ];
}

/* ---------------------------------------------------------------
   FUNCIONÁRIOS (se o módulo/tabela existir)
--------------------------------------------------------------- */
$funcionarios = [
    "disponivel" => false,
    "quantidade" => null,
    "custo_mensal" => null,
];

$tab = $conexao->query("SHOW TABLES LIKE 'funcionarios'");
if ($tab && $tab->num_rows > 0) {

    $cols = [];
    $cr = $conexao->query("SHOW COLUMNS FROM funcionarios");
    while ($cr && ($c = $cr->fetch_assoc())) {
        $cols[] = strtolower($c["Field"]);
    }

    $colSalario = null;
    foreach (["custo_mensal", "salario", "salario_base", "valor"] as $cand) {
        if (in_array($cand, $cols, true)) {
            $colSalario = $cand;
            break;
        }
    }

    if ($colSalario && in_array("empresa_id", $cols, true)) {
        $filtroAtivo = in_array("status", $cols, true)
            ? " AND LOWER(status) IN ('ativo','ativa')"
            : "";

        $f = consultar($conexao,
            "SELECT COUNT(*) n, COALESCE(SUM(`$colSalario`),0) t
               FROM funcionarios
              WHERE empresa_id = ?" . $filtroAtivo,
            "s", [$empresa_id]);

        if ($f) {
            $funcionarios = [
                "disponivel"   => true,
                "quantidade"   => (int)   $f[0]["n"],
                "custo_mensal" => (float) $f[0]["t"],
                "coluna"       => $colSalario,
            ];
        }
    }
}

/* ---------------------------------------------------------------
   RESPOSTA
--------------------------------------------------------------- */
echo json_encode([
    "sucesso" => true,
    "dados" => [
        "hoje"            => $hoje,
        "mes_atual"       => $mesAtual,
        "tem_movimento"   => $temMovimento,
        "total_recebido"  => $totalRecebido,
        "total_pago"      => $totalPago,
        "saldo_conhecido" => $temMovimento ? $totalRecebido - $totalPago : null,
        "historico"       => $hist,
        "meses_historico" => $nMeses,
        "media_receita"   => $mediaReceita,
        "media_despesa"   => $mediaDespesa,
        "a_receber"       => [
            "total"   => (float) ($pr[0]["total"] ?? 0),
            "vencido" => (float) ($pr[0]["vencido"] ?? 0),
            "qtd"     => (int)   ($pr[0]["qtd"] ?? 0),
            "qtd_vencidas" => (int) ($pr[0]["qtd_vencidas"] ?? 0),
        ],
        "a_pagar"         => [
            "total"   => (float) ($pd[0]["total"] ?? 0),
            "vencido" => (float) ($pd[0]["vencido"] ?? 0),
            "qtd"     => (int)   ($pd[0]["qtd"] ?? 0),
            "qtd_vencidas" => (int) ($pd[0]["qtd_vencidas"] ?? 0),
        ],
        "compromissos"    => $compromissos,
        "funcionarios"    => $funcionarios,
    ]
], JSON_UNESCAPED_UNICODE);
