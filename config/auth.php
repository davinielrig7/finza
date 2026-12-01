<?php
// Sessão + helpers compartilhados.
// Páginas (.php):      exigir_login_pagina();
// Endpoints (backend): $empresa_id = exigir_login_api();

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function exigir_login_pagina(): string
{
    if (empty($_SESSION["empresa_id"])) {
        header("Location: login-usuario.php");
        exit;
    }
    return $_SESSION["empresa_id"];
}

function exigir_login_api(): string
{
    header("Content-Type: application/json; charset=utf-8");

    if (empty($_SESSION["empresa_id"])) {
        responder(false, "Sessão expirada. Faça login novamente.", 401);
    }
    return $_SESSION["empresa_id"];
}

function responder(bool $sucesso, string $mensagem, int $status = 200, array $extra = []): void
{
    http_response_code($status);
    echo json_encode(
        array_merge(["sucesso" => $sucesso, "mensagem" => $mensagem], $extra),
        JSON_UNESCAPED_UNICODE
    );
    exit;
}

function gerar_uuid(): string
{
    $d = random_bytes(16);
    $d[6] = chr((ord($d[6]) & 0x0f) | 0x40);
    $d[8] = chr((ord($d[8]) & 0x3f) | 0x80);
    return vsprintf("%s%s-%s-%s-%s-%s%s%s", str_split(bin2hex($d), 4));
}

// "" -> null (colunas opcionais)
function nulo_se_vazio($v)
{
    $v = is_string($v) ? trim($v) : $v;
    return ($v === "" || $v === null) ? null : $v;
}

function data_valida(?string $d): bool
{
    if ($d === null || $d === "") return false;
    $o = DateTime::createFromFormat("Y-m-d", $d);
    return $o && $o->format("Y-m-d") === $d;
}

function brl(float $v): string
{
    return "R$ " . number_format($v, 2, ",", ".");
}

function h($v): string
{
    return htmlspecialchars((string)$v, ENT_QUOTES, "UTF-8");
}
