<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/bll/perguntaBLL.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php#contactos');
    exit;
}

$consumidorId = sessaoIniciada() ? utilizadorId() : null;
$nome     = $_POST['nome'] ?? '';
$email    = $_POST['email'] ?? '';
$assunto  = $_POST['assunto'] ?? '';
$mensagem = $_POST['mensagem'] ?? '';

$erros = criarPergunta($consumidorId, $nome, $email, $assunto, $mensagem);

if (!empty($erros)) {
    $_SESSION['contacto_erro'] = implode(' ', $erros);
    header('Location: ../index.php#contactos');
    exit;
}

header('Location: ../index.php?contacto=ok#contactos');
exit;
?>
