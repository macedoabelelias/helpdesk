<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['id']) || !isset($_SESSION['email'])) {
    header('Location: ../index.php');
    exit;
}

$usuario_id = (int) $_SESSION['id'];
$usuario_nome = htmlspecialchars($_SESSION['nome'] ?? '', ENT_QUOTES, 'UTF-8');
$usuario_email = htmlspecialchars($_SESSION['email'] ?? '', ENT_QUOTES, 'UTF-8');
$usuario_nivel = htmlspecialchars($_SESSION['nivel'] ?? '', ENT_QUOTES, 'UTF-8');
$usuario_empresa = (int) ($_SESSION['id_empresa'] ?? 0);

require_once __DIR__ . '/../../conexao.php';




