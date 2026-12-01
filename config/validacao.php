<?php
// Validações compartilhadas (cadastro, login, clientes, fornecedores).

function so_digitos(string $v): string
{
    return preg_replace("/\D/", "", $v);
}

// exige algo@dominio.tld (ex.: nome@gmail.com)
function email_valido(string $e): bool
{
    return (bool)filter_var($e, FILTER_VALIDATE_EMAIL)
        && preg_match('/^[^\s@]+@[^\s@]+\.[A-Za-z]{2,}$/', $e) === 1;
}

// CPF (11 dígitos) ou CNPJ (14 dígitos)
function documento_valido(string $d): bool
{
    return in_array(strlen(so_digitos($d)), [11, 14], true);
}

// telefone com DDD: 10 (fixo) ou 11 dígitos (celular)
function telefone_valido(string $t): bool
{
    return in_array(strlen(so_digitos($t)), [10, 11], true);
}
