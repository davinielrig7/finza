<?php
// Uso: $pagina_atual = "receita"; include "partials/sidebar.php";
$itens = [
    "dashboard"   => ["dashboard.php",   "Tela inicial"],
    "receita"     => ["receita.php",     "Receitas"],
    "despesa"     => ["despesa.php",     "Despesas"],
    "fluxo-caixa" => ["fluxo-caixa.php", "Fluxo de Caixa"],
    "categoria"   => ["categoria.php",   "Categorias"],
    "cliente"     => ["cliente.php",     "Clientes"],
    "fornecedor"  => ["fornecedor.php", "Fornecedores"],
    "funcionario" => ["funcionario.php", "Funcionários"],
    "simulador"   => ["simulador.php",   "Simulação"],
];
?>
<aside class="sidebar">
    <div class="logo">
        <img src="img/finza-branco.png" alt="Finza">
    </div>
    <nav class="menu">
        <?php foreach ($itens as $chave => [$arquivo, $rotulo]): ?>
            <a href="<?= $arquivo ?>"<?= ($pagina_atual ?? "") === $chave ? ' class="active"' : "" ?>><?= $rotulo ?></a>
        <?php endforeach; ?>
    </nav>

    <a href="logout.php" class="logout">Sair</a>
</aside>
