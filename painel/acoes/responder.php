<?php
require_once '../includes/auth.php';

if($_SERVER['REQUEST_METHOD'] !== 'POST'){
    header('Location: ../index.php');
    exit;
}

$id_chamado = (int)($_POST['id_chamado'] ?? 0);
$mensagem   = trim($_POST['mensagem'] ?? '');

if($id_chamado <= 0 || $mensagem == ''){
    die('Dados inválidos');
}

try{

    $pdo->beginTransaction();

    // salva mensagem
    $sql = "INSERT INTO mensagens (id_chamado, id_usuario, mensagem)
            VALUES (:id_chamado, :id_usuario, :mensagem)";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':id_chamado' => $id_chamado,
        ':id_usuario' => $usuario_id,
        ':mensagem'   => $mensagem
    ]);

    // atualiza status do chamado
    $sql = "UPDATE chamados
            SET status = 'respondido',
                atualizado_em = NOW()
            WHERE id = :id";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $id_chamado]);

    $pdo->commit();

}catch(Exception $e){
    $pdo->rollBack();
    die("Erro ao enviar resposta");
}

header("Location: ../chamado.php?id=".$id_chamado);
exit;
