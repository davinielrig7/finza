<?php
require_once __DIR__ . "/config/conexao.php";
require_once __DIR__ . "/config/auth.php";

$empresa_id = exigir_login_pagina();
$empresa_nome = $_SESSION["empresa_nome"] ?? "Minha Empresa";
$pagina_atual = "dashboard";
$titulo = "Tela inicial";
$descricao = "Resumo financeiro da sua empresa.";

function soma(mysqli $c, string $sql, string $empresa_id): float
{
    $stmt = $c->prepare($sql);
    $stmt->bind_param("s", $empresa_id);
    $stmt->execute();
    $v = $stmt->get_result()->fetch_row()[0] ?? 0;
    $stmt->close();
    return (float)$v;
}

// Receitas recebidas / despesas pagas (valores que realmente movimentaram o caixa)
$total_receitas = soma($conexao, "SELECT COALESCE(SUM(valor),0) FROM receitas WHERE empresa_id = ? AND status = 'RECEBIDA'", $empresa_id);
$total_despesas = soma($conexao, "SELECT COALESCE(SUM(valor),0) FROM despesas WHERE empresa_id = ? AND status = 'PAGO'", $empresa_id);
$resultado      = $total_receitas - $total_despesas;

// Saldo de caixa = resultado + movimentações manuais (tabela fluxo_caixa)
$manual_entradas = soma($conexao, "SELECT COALESCE(SUM(valor),0) FROM fluxo_caixa WHERE empresa_id = ? AND tipo = 'ENTRADA'", $empresa_id);
$manual_saidas   = soma($conexao, "SELECT COALESCE(SUM(valor),0) FROM fluxo_caixa WHERE empresa_id = ? AND tipo = 'SAIDA'", $empresa_id);
$saldo_caixa    = $resultado + $manual_entradas - $manual_saidas;

// Próximas despesas pendentes (as vencidas aparecem primeiro)
$stmt = $conexao->prepare(
    "SELECT descricao, valor, data_vencimento
     FROM despesas
     WHERE empresa_id = ? AND status = 'PENDENTE'
     ORDER BY data_vencimento ASC
     LIMIT 5"
);
$stmt->bind_param("s", $empresa_id);
$stmt->execute();
$proximas = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>
<?php include __DIR__ . "/partials/topo.php"; ?>

        <section class="resumo-grid">
            <div class="resumo-card recebidas">
                <h3>Receitas</h3>
                <strong><?= brl($total_receitas) ?></strong>
                <span>Total de entradas</span>
            </div>
            <div class="resumo-card atrasadas">
                <h3>Despesas</h3>
                <strong><?= brl($total_despesas) ?></strong>
                <span>Total de saídas</span>
            </div>
            <div class="resumo-card saldo<?= $resultado < 0 ? " negativo" : "" ?>">
                <h3>Resultado</h3>
                <strong><?= brl($resultado) ?></strong>
                <span>Receitas menos despesas</span>
            </div>
            <div class="resumo-card saldo<?= $saldo_caixa < 0 ? " negativo" : "" ?>">
                <h3>Caixa</h3>
                <strong><?= brl($saldo_caixa) ?></strong>
                <span>Saldo disponível</span>
            </div>
        </section>

        <section class="dashboard-grid">
            <div class="panel">
                <div class="panel-header">
                    <h3>Fluxo de Caixa</h3>
                    <p>Entradas e saídas da empresa</p>
                </div>
                <div class="chart-placeholder">Gráfico do fluxo de caixa</div>
            </div>

            <div class="panel">
                <div class="panel-header">
                    <h3>Alertas</h3>
                    <p>Informações importantes</p>
                </div>
                <div class="alert">
                    <strong>Nenhum alerta</strong>
                    <span>Quando houver alguma pendência ela aparecerá aqui.</span>
                </div>
                <div class="alert">
                    <strong>Finza</strong>
                    <span>Mantenha seus dados financeiros atualizados.</span>
                </div>
            </div>
        </section>

        <section class="dashboard-grid">
            <div class="panel">
                <div class="panel-header">
                    <h3>Próximas despesas</h3>
                    <p>Despesas próximas do vencimento</p>
                </div>
                <?php if (empty($proximas)): ?>
                    <div class="painel-item">
                        <span>Nenhuma despesa pendente</span>
                        <strong><?= brl(0) ?></strong>
                    </div>
                <?php else: foreach ($proximas as $d): ?>
                    <div class="painel-item">
                        <span><?= h($d["descricao"]) ?> &middot; <?= h(date("d/m/Y", strtotime($d["data_vencimento"]))) ?></span>
                        <strong><?= brl((float)$d["valor"]) ?></strong>
                    </div>
                <?php endforeach; endif; ?>
            </div>

            <div class="panel simulator">
                <h3>Simulador</h3>
                <p>Teste uma decisão financeira antes de executá-la.</p>
                <a href="simulador.php" class="btn btn-primary">Abrir simulador</a>
            </div>
        </section>
    </main>
</body>
</html>
