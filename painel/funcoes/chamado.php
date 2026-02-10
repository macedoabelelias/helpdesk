<?php

function buscarChamado($pdo, $id){

    $sql = "
    SELECT c.*, cli.nome cliente
    FROM chamados c
    LEFT JOIN clientes cli ON cli.id = c.id_cliente
    WHERE c.id = :id
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    $stmt->execute();

    return $stmt->fetch();
}

function listarMensagens($pdo, $id){

    $sql = "
    SELECT *,
    CASE
        WHEN id_usuario IS NOT NULL THEN 'atendente'
        ELSE 'cliente'
    END tipo
    FROM mensagens
    WHERE id_chamado = :id
    ORDER BY id ASC
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    $stmt->execute();

    return $stmt->fetchAll();
}
