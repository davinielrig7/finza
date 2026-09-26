    <?php

    $host = "127.0.0.1";
    $usuario = "root";
    $senha = "";
    $banco = "Finza";
    $porta = 3307;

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