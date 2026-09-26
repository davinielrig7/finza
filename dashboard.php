<?php
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <link rel="stylesheet" href="css/dashboard.css">

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard - Finance OS</title>

    <link rel="stylesheet" href="css/dashboard.css">
</head>

<body>

    <div class="layout">

        <!-- MENU LATERAL -->
        <aside class="sidebar">

            <div class="logo">
                Finance<span>OS</span>
            </div>

            <nav>
                <a href="dashboard.php" class="active">
                    Dashboard
                </a>

                <a href="receitas.php">
                    Receitas
                </a>

                <a href="despesas.php">
                    Despesas
                </a>

                <a href="fluxo-caixa.php">
                    Fluxo de Caixa
                </a>

                <a href="categorias.php">
                    Categorias
                </a>

                <a href="clientes.php">
                    Clientes
                </a>

                <a href="fornecedores.php">
                    Fornecedores
                </a>

                <a href="funcionarios.php">
                    Funcionários
                </a>

                <a href="simulador.php">
                    Simulador
                </a>
            </nav>

            <a href="logout.php" class="logout">
                Sair
            </a>

        </aside>


        <!-- CONTEÚDO -->
        <main class="main">

            <header class="topbar">

                <div>
                    <h1>Dashboard</h1>
                    <p>Visão geral da sua empresa</p>
                </div>

                <div class="empresa">
                    Minha Empresa
                </div>

            </header>


            <!-- CARDS -->
            <section class="cards">

                <div class="card receita">
                    <span>Receitas</span>
                    <h2>R$ 25.000,00</h2>
                    <p>Entradas</p>
                </div>

                <div class="card despesa">
                    <span>Despesas</span>
                    <h2>R$ 15.000,00</h2>
                    <p>Saídas</p>
                </div>

                <div class="card resultado">
                    <span>Resultado</span>
                    <h2>R$ 10.000,00</h2>
                    <p>Receitas - Despesas</p>
                </div>

                <div class="card caixa">
                    <span>Fluxo de Caixa</span>
                    <h2>R$ 18.000,00</h2>
                    <p>Saldo atual</p>
                </div>

            </section>


            <!-- GRÁFICO -->
            <section class="dashboard-grid">

                <div class="panel chart-panel">

                    <div class="panel-header">
                        <div>
                            <h3>Fluxo de Caixa</h3>
                            <p>Entradas e saídas da empresa</p>
                        </div>
                    </div>

                    <div class="chart">
                        Gráfico aqui
                    </div>

                </div>


                <!-- ALERTAS -->
                <div class="panel">

                    <div class="panel-header">
                        <div>
                            <h3>Alertas</h3>
                            <p>Informações importantes</p>
                        </div>
                    </div>

                    <div class="alert">
                        <strong>Despesa próxima</strong>
                        <span>Fornecedor X - R$ 2.000,00</span>
                    </div>

                    <div class="alert">
                        <strong>Receita pendente</strong>
                        <span>Cliente Y - R$ 3.500,00</span>
                    </div>

                </div>

            </section>


            <!-- PARTE INFERIOR -->
            <section class="bottom-grid">

                <div class="panel">

                    <h3>Próximas despesas</h3>

                    <div class="item">
                        <span>Fornecedor X</span>
                        <strong>R$ 2.000,00</strong>
                    </div>

                    <div class="item">
                        <span>Internet</span>
                        <strong>R$ 300,00</strong>
                    </div>

                    <div class="item">
                        <span>Energia</span>
                        <strong>R$ 450,00</strong>
                    </div>

                </div>


                <div class="panel simulator">

                    <h3>Simulador</h3>

                    <p>
                        Quer testar uma decisão antes de executá-la?
                    </p>

                    <a href="simulador.php">
                        Abrir simulador
                    </a>

                </div>

            </section>

        </main>

    </div>

</body>
</html>
