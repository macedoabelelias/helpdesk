<?php

function listarChamados($pdo, $status){

    $where = "";
    if($status != 'todos'){
        $where = "WHERE c.status = :status";
    }

    $sql = "
    SELECT
        c.id,
        c.titulo,
        c.status,
        c.prioridade,
        c.criado_em,
        c.atualizado_em,

        cli.nome AS cliente,
        u.nome AS atendente

    FROM chamados c
    LEFT JOIN clientes cli ON cli.id = c.id_cliente
    LEFT JOIN usuarios u ON u.id = c.id_atendente

    $where
    ORDER BY c.id DESC
    ";

    $stmt = $pdo->prepare($sql);

    if($status != 'todos'){
        $stmt->bindValue(':status', $status);
    }

    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function buscarChamado($pdo, $id)
{
    $sql = $pdo->prepare("
        SELECT c.*, u.nome as cliente, a.nome as atendente
        FROM chamados c
        JOIN usuarios u ON u.id = c.id_cliente
        LEFT JOIN usuarios a ON a.id = c.id_atendente
        WHERE c.id = ?
    ");

    $sql->execute([$id]);
    return $sql->fetch();
}

