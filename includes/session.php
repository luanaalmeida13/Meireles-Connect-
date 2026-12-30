<?php
ini_set('display_errors', '0');
error_reporting(E_ALL);

function meirelesErroFatal(): void {
    $erro = error_get_last();
    if ($erro === null || !in_array($erro['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR], true)) {
        return;
    }
    error_log('Erro fatal: ' . $erro['message'] . ' em ' . $erro['file'] . ':' . $erro['line']);
    if (!headers_sent()) {
        http_response_code(500);
        $ehAjax = ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'XMLHttpRequest'
            || str_contains($_SERVER['CONTENT_TYPE'] ?? '', 'application/json');
        if ($ehAjax) {
            header('Content-Type: application/json; charset=UTF-8');
            echo json_encode(['sucesso' => false, 'erro' => 'Ocorreu um erro. Tenta novamente.']);
        } else {
            echo '<h1>Ocorreu um erro</h1><p>Por favor tenta novamente dentro de instantes.</p>';
        }
    }
}
register_shutdown_function('meirelesErroFatal');

if (session_status() === PHP_SESSION_NONE) {
    $httpsAtivo = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'secure'   => $httpsAtivo,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

function sessaoIniciada(): bool {
    return isset($_SESSION['utilizador_id']);
}

function utilizadorId(): ?int {
    return $_SESSION['utilizador_id'] ?? null;
}

function utilizadorNome(): ?string {
    return $_SESSION['utilizador_nome'] ?? null;
}

function utilizadorTipo(): ?string {
    return $_SESSION['utilizador_tipo'] ?? null;
}

function ehTipo(string $tipo): bool {
    return utilizadorTipo() === $tipo;
}

function terminarSessao(): void {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
}