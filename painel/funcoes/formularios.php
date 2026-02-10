<?php

function listarClientes($pdo){
    return $pdo->query("SELECT id,nome FROM clientes ORDER BY nome")->fetchAll();
}

function listarCategorias($pdo){
    return $pdo->query("SELECT id,nome FROM categorias ORDER BY nome")->fetchAll();
}

function listarAtendentes($pdo){
    return $pdo->query("SELECT id,nome FROM usuarios ORDER BY nome")->fetchAll();
}
