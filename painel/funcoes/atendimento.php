<?php

function assumirChamado($pdo, $idChamado, $idUsuario)
{
    // Verifica se já tem atendente
    $sql = $pdo->prepare("SELECT id_atendente, status FROM chamados WHERE id = ?");
    $sql->execute([$idChamado]);
    $chamado = $sql->fetch();

    if (!$chamado) return false;

    // Se ninguém assumiu ainda
    if (empty($chamado['id_atendente'])) {

        $update = $pdo->prepare("
            UPDATE chamados 
            SET id_atendente = ?, status = 'andamento', atualizado_em = NOW()
            WHERE id = ?
        ");

        $update->execute([$idUsuario, $idChamado]);
    }

    return true;
}
