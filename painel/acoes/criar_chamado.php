<?php
require_once '../includes/auth.php';

$titulo      = trim($_POST['titulo']);
$descricao   = trim($_POST['descricao']);
$id_cliente  = (int)$_POST['id_cliente'];
$id_usuario  = (int)$_POST['id_usuario'];
$id_categoria= (int)$_POST['id_categoria'];
$prioridade  = $_POST['prioridade'];

$sql = "INSERT INTO chamados
(titulo,descricao,id_cliente,id_usuario,id_categoria,prioridade,status)
VALUES
(:titulo,:descricao,:cliente,:usuario,:categoria,:prioridade,'aberto')";

$stmt = $pdo->prepare($sql);
$stmt->execute([
':titulo'=>$titulo,
':descricao'=>$descricao,
':cliente'=>$id_cliente,
':usuario'=>$id_usuario,
':categoria'=>$id_categoria,
':prioridade'=>$prioridade
]);

$id = $pdo->lastInsertId();

header("Location: ../chamado.php?id=".$id);
