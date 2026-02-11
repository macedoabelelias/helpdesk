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

    // descobrir quem é o dono do chamado
    $sql = $pdo->prepare("SELECT id_cliente FROM chamados WHERE id = ?");
    $sql->execute([$id_chamado]);
    $chamado = $sql->fetch();

    if(!$chamado){
        throw new Exception("Chamado não encontrado");
    }

    // define tipo da mensagem e novo status
    if($chamado['id_cliente'] == $usuario_id){
        $tipo = 'cliente';
        $novoStatus = 'aberto'; // cliente respondeu → volta pra fila
    } else {
        $tipo = 'atendente';
        $novoStatus = 'respondido'; // atendente respondeu → aguardando cliente
    }

    // salva mensagem
    $sql = "INSERT INTO mensagens (id_chamado, id_usuario, tipo, mensagem)
            VALUES (:id_chamado, :id_usuario, :tipo, :mensagem)";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':id_chamado' => $id_chamado,
        ':id_usuario' => $usuario_id,
        ':tipo'       => $tipo,
        ':mensagem'   => $mensagem
    ]);

    // atualiza status do chamado
    $sql = "UPDATE chamados
            SET status = :status,
                atualizado_em = NOW()
            WHERE id = :id";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':status' => $novoStatus,
        ':id'     => $id_chamado
    ]);

    $pdo->commit();

}catch(Exception $e){
    $pdo->rollBack();
    die("Erro ao enviar resposta: ".$e->getMessage());
}

header("Location: ../chamado.php?id=".$id_chamado);
exit;
