<?php
session_start();

/* URLS DO SISTEMA */
define('SITE_URL', '/helpdesk/');
define('PAINEL_URL', '/helpdesk/painel/');

/* SE NÃO ESTIVER LOGADO → LOGIN */
if (!isset($_SESSION['id'])) {
   header("Location: " . SITE_URL . "index.php");
    exit;
}

/* DADOS DO USUÁRIO */
$usuario_id      = (int) $_SESSION['id'];
$usuario_nome    = htmlspecialchars($_SESSION['nome'] ?? '', ENT_QUOTES, 'UTF-8');
$usuario_email   = htmlspecialchars($_SESSION['email'] ?? '', ENT_QUOTES, 'UTF-8');
$usuario_nivel   = htmlspecialchars($_SESSION['nivel'] ?? '', ENT_QUOTES, 'UTF-8');
$usuario_empresa = (int) ($_SESSION['id_empresa'] ?? 0);

/* CONEXÃO COM BANCO */
require_once __DIR__ . '/../../conexao.php';

/* GARANTE QUE CONECTOU */
if (!isset($pdo)) {
    die('Erro crítico: conexão com banco não carregada.');
}