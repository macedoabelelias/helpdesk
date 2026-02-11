<?php
require_once '../includes/auth.php';
require_once '../funcoes/chamado.php';

$id = (int)($_GET['id'] ?? 0);
$ultima = $_GET['ultima'] ?? '1970-01-01 00:00:00';

$mensagens = buscarNovasMensagens($pdo, $id, $ultima);

header('Content-Type: application/json');
echo json_encode($mensagens);
