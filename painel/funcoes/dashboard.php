<?php

function contarChamadosAbertos($pdo){
    return (int)$pdo->query("SELECT COUNT(*) FROM chamados WHERE status = 'aberto'")->fetchColumn();
}

function contarChamadosFechados($pdo){
    return (int)$pdo->query("SELECT COUNT(*) FROM chamados WHERE status = 'fechado'")->fetchColumn();
}

function contarClientes($pdo){
    return (int)$pdo->query("SELECT COUNT(*) FROM clientes")->fetchColumn();
}

function contarUsuarios($pdo){
    return (int)$pdo->query("SELECT COUNT(*) FROM usuarios")->fetchColumn();
}

function ultimosChamados($pdo, $limite = 8){

    $sql = "
    SELECT
        c.id,
        c.titulo,
        c.status,
        c.prioridade,
        c.criado_em,
        cli.nome AS cliente,
        u.nome AS atendente,
        cat.nome AS categoria,
        cat.cor
    FROM chamados c
    LEFT JOIN clientes cli ON cli.id = c.id_cliente
    LEFT JOIN usuarios u ON u.id = c.id_usuario
    LEFT JOIN categorias cat ON cat.id = c.id_categoria
    ORDER BY c.id DESC
    LIMIT :limite
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':limite', (int)$limite, PDO::PARAM_INT);
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function corPrioridade($p){
    return match($p){
        'baixa'   => 'secondary',
        'media'   => 'primary',
        'alta'    => 'warning text-dark',
        'urgente' => 'danger',
        default   => 'secondary'
    };
}

function corStatus($s){
    return match($s){
        'aberto'     => 'danger',
        'andamento'  => 'warning text-dark',
        'respondido' => 'info',
        'fechado'    => 'success',
        default      => 'secondary'
    };
}


