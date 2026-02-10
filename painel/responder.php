<?php
require_once '../conexao.php';
require_once '../auth.php';

$chamado_id = $_POST['chamado_id'];
$mensagem = $_POST['mensagem'];
$usuario_id = $_SESSION['usuario_id'];

$stmt = $pdo->prepare("
    INSERT INTO respostas (chamado_id, usuario_id, mensagem)
    VALUES (?, ?, ?)
");
$stmt->execute([$chamado_id, $usuario_id, $mensagem]);

// muda status automaticamente
$pdo->prepare("UPDATE chamados SET status='Em atendimento' WHERE id=?")
    ->execute([$chamado_id]);

header("Location: ver_chamado.php?id=".$chamado_id);
