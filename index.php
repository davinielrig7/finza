<?php

require_once "config/conexao.php";

echo "<h1>Finance OS</h1>";
echo "<p>PHP está funcionando.</p>";

if ($conexao->ping()) {
    echo "<p>MySQL conectado com sucesso!</p>";
} else {
    echo "<p>Erro na conexão com o MySQL.</p>";
}