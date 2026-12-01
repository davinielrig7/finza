<?php
require_once __DIR__ . "/config/auth.php";
$empresa_id = exigir_login_pagina();
$empresa_nome = $_SESSION["empresa_nome"] ?? "Minha Empresa";
$pagina_atual = "funcionario";
$titulo = "Funcionários";
$singular = "Funcionário";
$crud = [
    "api" => "backend/funcionarios.php",
    "chave" => "funcionarios",
    "campos" => [
        ["name" => "nome", "label" => "Nome", "required" => true, "max" => 255, "full" => true],
        ["name" => "cargo", "label" => "Cargo", "max" => 255],
        ["name" => "salario", "label" => "Salário", "type" => "number", "required" => true],
        ["name" => "beneficios", "label" => "Benefícios", "max" => 255],
        ["name" => "custo_estimado", "label" => "Custo estimado", "type" => "number"],
    ],
    "colunas" => [
        ["campo" => "nome", "rotulo" => "Nome"],
        ["campo" => "cargo", "rotulo" => "Cargo"],
        ["campo" => "salario", "rotulo" => "Salário", "tipo" => "moeda"],
        ["campo" => "beneficios", "rotulo" => "Benefícios"],
        ["campo" => "custo_estimado", "rotulo" => "Custo estimado", "tipo" => "moeda"],
    ],
];
include __DIR__ . "/partials/crud-pagina.php";
