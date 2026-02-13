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
    SELECT 
        m.id,
        m.id_usuario AS usuario_id,
        m.mensagem,
        m.criado_em AS data_envio,
        u.nome
    FROM mensagens m
    LEFT JOIN usuarios u ON u.id = m.id_usuario
    WHERE m.id_chamado = :id
    ORDER BY m.id ASC
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}


function buscarNovasMensagens($pdo, $id_chamado, $ultima_data){

    $sql = "SELECT m.*, 
                   CASE WHEN u.tipo = 'admin' THEN 'atendente' ELSE 'cliente' END as tipo
            FROM mensagens m
            JOIN usuarios u ON u.id = m.id_usuario
            WHERE m.id_chamado = :id
            AND m.criado_em > :ultima
            ORDER BY m.id ASC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':id' => $id_chamado,
        ':ultima' => $ultima_data
    ]);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

