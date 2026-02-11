<?php
require_once "../conexao.php";
session_start();

if(!isset($_SESSION['usuario_id'])){
    header("Location: ../login.php");
    exit;
}

$titulo = $_POST['titulo'];
$categoria = $_POST['categoria'];
$prioridade = $_POST['prioridade'];
$mensagem = $_POST['mensagem'];
$usuario = $_SESSION['usuario_id'];

try {

    // cria chamado
    $sql = $pdo->prepare("
        INSERT INTO chamados 
        (titulo, categoria, prioridade, usuario_id, status, data_abertura)
        VALUES (?, ?, ?, ?, 'aberto', NOW())
    ");
    $sql->execute([$titulo, $categoria, $prioridade, $usuario]);

    $chamado_id = $pdo->lastInsertId();

    // primeira mensagem
    $msg = $pdo->prepare("
        INSERT INTO mensagens 
        (chamado_id, autor_id, mensagem, tipo, data_envio)
        VALUES (?, ?, ?, 'cliente', NOW())
    ");
    $msg->execute([$chamado_id, $usuario, $mensagem]);

    header("Location: chamado.php?id=".$chamado_id);
    exit;

} catch (PDOException $e){
    echo "Erro ao abrir chamado: ".$e->getMessage();
}
