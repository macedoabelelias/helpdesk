<?php

function listarChamados($pdo, $status = 'aberto'){

    $sql = "
    SELECT 
        c.id,
        c.titulo,
        c.status,
        c.prioridade,
        c.criado_em,
        c.atualizado_em,
        c.ultimo_autor,
        u.nome as cliente,
        a.nome as atendente
    FROM chamados c
    JOIN usuarios u ON u.id = c.id_cliente
    LEFT JOIN usuarios a ON a.id = c.id_atendente
    ";

    // filtro
    if($status != 'todos'){
        $sql .= " WHERE c.status = :status ";
    }

    // ordem
    $sql .= " ORDER BY 
                CASE c.status
                    WHEN 'aberto' THEN 1
                    WHEN 'andamento' THEN 2
                    WHEN 'respondido' THEN 3
                    WHEN 'fechado' THEN 4
                END,
                c.atualizado_em DESC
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

