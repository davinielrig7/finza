<?php
require_once __DIR__ . "/config/auth.php";
$empresa_id = exigir_login_pagina();
$empresa_nome = $_SESSION["empresa_nome"] ?? "Minha Empresa";
$pagina_atual = "fornecedor";
$titulo = "Fornecedores";
$singular = "Fornecedor";
$crud = [
    "campos" => [
        ["name" => "nome", "label" => "Nome", "required" => true, "max" => 255, "full" => true],
        ["name" => "documento", "label" => "CPF/CNPJ", "max" => 18, "mascara" => "documento", "placeholder" => "000.000.000-00"],
        ["name" => "email", "label" => "E-mail", "type" => "email", "max" => 255, "placeholder" => "nome@gmail.com"],
        ["name" => "telefone", "label" => "Telefone", "max" => 15, "mascara" => "telefone", "placeholder" => "(00) 00000-0000"],
    ],
    "colunas" => [
        ["campo" => "nome", "rotulo" => "Nome"],
        ["campo" => "documento", "rotulo" => "CPF/CNPJ"],
        ["campo" => "email", "rotulo" => "E-mail"],
        ["campo" => "telefone", "rotulo" => "Telefone"],
    ],
    "api" => "backend/fornecedores.php",
    "chave" => "fornecedores",
];
include __DIR__ . "/partials/crud-pagina.php";
