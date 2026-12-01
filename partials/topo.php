<?php
// Uso: $titulo = "Despesas"; include "partials/topo.php";
// Opcionais:
//   $descricao  -> mostra título (h1) + subtítulo na topbar (dashboard, simulador)
//   $css_extra  -> array de CSS específicos da página, ex.: ["css/simulador.css"]
//   $body_class -> classe extra no <body>
// Abre <html>, carrega o CSS padrão, a sidebar e a topbar.
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Finza - <?= h($titulo) ?></title>
    <link rel="stylesheet" href="css/finza.css">
<?php foreach (($css_extra ?? []) as $css): ?>
    <link rel="stylesheet" href="<?= h($css) ?>">
<?php endforeach; ?>
</head>
<body<?= !empty($body_class) ? ' class="' . h($body_class) . '"' : "" ?>>
    <?php include __DIR__ . "/sidebar.php"; ?>

    <main class="main">
        <header class="topbar">
<?php if (!empty($descricao)): ?>
            <div class="topbar-titulo">
                <h1><?= h($titulo) ?></h1>
                <p><?= h($descricao) ?></p>
            </div>
            <div class="empresa"><?= h($empresa_nome) ?></div>
<?php else: ?>
            <div class="empresa">Empresa atual: <strong><?= h($empresa_nome) ?></strong></div>
<?php endif; ?>
        </header>

        <div id="mensagem" class="mensagem"></div>
