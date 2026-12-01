<?php

    // PHP 8.1+ lança exceção por padrão; o código do projeto trata erros pelo retorno (false)
mysqli_report(MYSQLI_REPORT_OFF);

$host = "127.0.0.1";
$usuario = "root";
$senha = "";
$banco = "finza";
$porta = 3306;

    $conexao = new mysqli(
        $host,
        $usuario,
        $senha,
        $banco,
        $porta
    );

    if ($conexao->connect_error) {
        die("Erro na conexão com o banco: " . $conexao->connect_error);
    }

    $conexao->set_charset("utf8mb4");

    ?>
