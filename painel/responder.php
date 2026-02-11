<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/../conexao.php';

$chamado_id = (int) $_POST['chamado_id'];
$mensagem   = trim($_POST['mensagem']);

if ($mensagem == '') {
    header("Location: ver_chamado.php?id=".$chamado_id);
    exit;
}

$stmt = $pdo->prepare("
    INSERT INTO mensagens_chamado (chamado_id, usuario_id, mensagem)
    VALUES (?, ?, ?)
");
$stmt->execute([$chamado_id, $usuario_id, $mensagem]);

header("Location: ver_chamado.php?id=".$chamado_id);