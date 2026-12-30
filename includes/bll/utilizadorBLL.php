<?php

require_once __DIR__ . '/../dal/utilizadorDAL.php';
require_once __DIR__ . '/../session.php';
require_once __DIR__ . '/carrinhoBLL.php';

$erros   = [];
$valores = ['nome' => '', 'email' => '', 'telefone' => '', 'morada' => ''];
$sucesso = false;

function registarUtilizador(array $dados): array
{
    $erros = [];

    $nome              = trim($dados['nome'] ?? '');
    $email             = trim($dados['email'] ?? '');
    $telefone          = trim($dados['telefone'] ?? '');
    $morada            = trim($dados['morada'] ?? '');
    $password          = $dados['password'] ?? '';
    $passwordConfirmar = $dados['password_confirmar'] ?? '';
    $termos            = isset($dados['termos']);

    if ($nome === '' || mb_strlen($nome) < 3) {
        $erros[] = 'Indica o teu nome completo (mínimo 3 caracteres).';
    }
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erros[] = 'Indica um email válido.';
    }
    if ($telefone !== '' && !preg_match('/^[0-9 +]{6,30}$/', $telefone)) {
        $erros[] = 'O telefone contém caracteres inválidos.';
    }
    if (mb_strlen($password) < 8) {
        $erros[] = 'A palavra-passe deve ter pelo menos 8 caracteres.';
    }
    if ($password !== $passwordConfirmar) {
        $erros[] = 'As palavras-passe não coincidem.';
    }
    if (!$termos) {
        $erros[] = 'Tens de aceitar os Termos de Utilização.';
    }

    if (empty($erros) && utilizadorDAL_obterPorEmail($email) !== null) {
        $erros[] = 'Já existe uma conta com este email.';
    }

    if (!empty($erros)) {
        return $erros;
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);

    $ok = utilizadorDAL_inserirConsumidor([
        'nome'     => $nome,
        'email'    => $email,
        'password' => $hash,
        'telefone' => $telefone !== '' ? $telefone : null,
        'morada'   => $morada   !== '' ? $morada   : null,
    ]);

    if (!$ok) {
        $erros[] = 'Ocorreu um erro ao criar a conta. Tenta novamente.';
    }

    return $erros;
}

function autenticarUtilizador(string $email, string $password, bool $lembrar = false): array
{
    $erros = [];

    $email = trim($email);
    if ($email === '' || $password === '') {
        $erros[] = 'Preenche o email e a palavra-passe.';
        return $erros;
    }

    $utilizador = utilizadorDAL_obterPorEmail($email);

    if ($utilizador === null || !password_verify($password, $utilizador['password'])) {
        $erros[] = 'Email ou palavra-passe incorretos.';
        return $erros;
    }

    if ((int) $utilizador['ativo'] === 0) {
        $erros[] = 'Esta conta está desativada. Contacta o suporte.';
        return $erros;
    }

    session_regenerate_id(true);
    $_SESSION['utilizador_id']   = $utilizador['id'];
    $_SESSION['utilizador_nome'] = $utilizador['nome'];
    $_SESSION['utilizador_tipo'] = utilizadorDAL_obterTipo($utilizador['id']);

    if ($lembrar) {
        setcookie(session_name(), session_id(), time() + 60 * 60 * 24 * 30, '/');
    }

    if ($_SESSION['utilizador_tipo'] === 'consumidor') {
        carrinhoBLL_fundirConvidadoNoLogin((int) $utilizador['id']);
    }

    return $erros;
}

function utilizadorAutenticado(): bool
{
    return isset($_SESSION['utilizador_id']);
}

function obterPerfilUtilizador(int $id): ?array
{
    return utilizadorDAL_obterPorId($id);
}

function atualizarPerfilUtilizador(int $id, array $dados, ?array $ficheiroFoto): array
{
    $erros = [];

    $nome     = trim($dados['nome'] ?? '');
    $email    = trim($dados['email'] ?? '');
    $telefone = trim($dados['telefone'] ?? '');
    $morada   = trim($dados['morada'] ?? '');
    $metodo   = trim($dados['metodo_pagamento'] ?? '');

    if ($nome === '' || mb_strlen($nome) < 3) {
        $erros[] = 'Indica o teu nome completo (mínimo 3 caracteres).';
    }
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erros[] = 'Indica um email válido.';
    }
    if ($telefone !== '' && !preg_match('/^[0-9 +]{6,30}$/', $telefone)) {
        $erros[] = 'O telefone contém caracteres inválidos.';
    }

    if (!empty($erros)) {
        return ['erros' => $erros, 'sucesso' => false];
    }

    $ok = utilizadorDAL_atualizarPerfil($id, [
        'nome'             => $nome,
        'email'            => $email,
        'telefone'         => $telefone !== '' ? $telefone : null,
        'morada'           => $morada   !== '' ? $morada   : null,
        'metodo_pagamento' => $metodo   !== '' ? $metodo   : null,
    ]);

    if (!$ok) {
        return ['erros' => ['Ocorreu um erro ao atualizar o perfil.'], 'sucesso' => false];
    }

    if ($ficheiroFoto && ($ficheiroFoto['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK) {
        $permitidos = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
        $mime = mime_content_type($ficheiroFoto['tmp_name']);
        if (!isset($permitidos[$mime])) {
            return ['erros' => ['A foto de perfil tem de ser JPG, PNG ou WEBP.'], 'sucesso' => false];
        }
        if ($ficheiroFoto['size'] > 3 * 1024 * 1024) {
            return ['erros' => ['A foto de perfil não pode exceder 3 MB.'], 'sucesso' => false];
        }
        $caminho = guardarFotoPerfil($ficheiroFoto, $permitidos[$mime], $id);
        if ($caminho === '') {
            return ['erros' => ['Não foi possível guardar a foto de perfil.'], 'sucesso' => false];
        }
        utilizadorDAL_atualizarFoto($id, $caminho);
        $_SESSION['utilizador_nome'] = $nome;
    }

    $_SESSION['utilizador_nome'] = $nome;

    return ['erros' => [], 'sucesso' => true];
}

function guardarFotoPerfil(array $ficheiro, string $ext, int $utilizadorId): string
{
    $pastaBase = dirname(__DIR__, 2) . '/uploads/perfis';
    if (!is_dir($pastaBase) && !mkdir($pastaBase, 0775, true) && !is_dir($pastaBase)) {
        return '';
    }
    $nome = 'perfil_' . $utilizadorId . '_' . time() . '.' . $ext;
    $destinoFisico = $pastaBase . '/' . $nome;
    if (!move_uploaded_file($ficheiro['tmp_name'], $destinoFisico)) {
        return '';
    }
    return 'uploads/perfis/' . $nome;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $script = basename($_SERVER['SCRIPT_NAME']);

    if ($script === 'registar.php') {
        $valores = [
            'nome'     => trim($_POST['nome']     ?? ''),
            'email'    => trim($_POST['email']    ?? ''),
            'telefone' => trim($_POST['telefone'] ?? ''),
            'morada'   => trim($_POST['morada']   ?? ''),
        ];

        $erros = registarUtilizador($_POST);

        if (empty($erros)) {
            $sucesso = true;
            $valores = ['nome' => '', 'email' => '', 'telefone' => '', 'morada' => ''];
        }
    }

    if ($script === 'login.php') {
        $valores = ['email' => trim($_POST['email'] ?? '')];

        $erros = autenticarUtilizador(
            $_POST['email']    ?? '',
            $_POST['password'] ?? '',
            isset($_POST['lembrar'])
        );

        if (empty($erros)) {
            if (ehTipo('admin')) {
                header('Location: admin/painel.php');
            } elseif (ehTipo('cat')) {
                header('Location: cat/painel.php');
            } elseif (ehTipo('responsavel')) {
                header('Location: loja/painel.php');
            } else {
                header('Location: ../index.php');
            }
            exit;
        }
    }
}