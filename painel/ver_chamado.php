<?php
require_once '../conexao.php';
require_once '../auth.php';

$id = $_GET['id'] ?? 0;
$chamado_id = $_GET['id'] ?? null;

if(!$chamado){
    die("Chamado não encontrado");
}

// dados do chamado
$stmt = $pdo->prepare("
    SELECT c.*, u.nome AS usuario
    FROM chamados c
    JOIN usuarios u ON u.id = c.usuario_id
    WHERE c.id = ?
");
$stmt->execute([$id]);
$chamado = $stmt->fetch(PDO::FETCH_ASSOC);



// respostas

$stmtMsg = $pdo->prepare("
    SELECT m.*, u.nome 
    FROM mensagens_chamado m
    JOIN usuarios u ON u.id = m.usuario_id
    WHERE m.chamado_id = ?
    ORDER BY m.data_envio ASC
");
$stmtMsg->execute([$chamado_id]);
$mensagens = $stmtMsg->fetchAll(PDO::FETCH_ASSOC);
?> 
<!DOCTYPE html>
<html lang="pt-BR">  
<head>
<meta charset="UTF-8">
<title>Ver Chamado</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="assets/css/painel.css" rel="stylesheet">
</head>
<body>

<?php include 'includes/menu.php'; ?>
<?php include 'includes/topo.php'; ?>

<div class="content">

<h2>Chamado #<?= $chamado['id'] ?> - <?= htmlspecialchars($chamado['titulo']) ?></h2>

<p><b>Usuário:</b> <?= $chamado['usuario'] ?></p>
<p><b>Status:</b> <?= $chamado['status'] ?></p>
<p><b>Descrição:</b><br><?= nl2br(htmlspecialchars($chamado['descricao'])) ?></p>

<hr>

<div class="chat-box">
    <?php if(count($mensagens) == 0): ?>
        <div class="sem-msg">Nenhuma mensagem ainda</div>
    <?php endif; ?>

    <?php foreach($mensagens as $msg): ?>
        <div class="msg">
            <div class="msg-header">
                <strong><?= htmlspecialchars($msg['nome']) ?></strong>
                <span><?= date('d/m/Y H:i', strtotime($msg['data_envio'])) ?></span>
            </div>

            <div class="msg-body">
                <?= nl2br(htmlspecialchars($msg['mensagem'])) ?>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<h3>Respostas</h3>

<?php foreach($respostas as $r): ?>
<div style="border:1px solid #ccc; margin:10px; padding:10px;">
    <b><?= $r['nome'] ?></b><br>
    <?= nl2br(htmlspecialchars($r['mensagem'])) ?>
</div>
<?php endforeach; ?>

<hr>

<form method="POST" action="responder_chamado.php">
    <input type="hidden" name="chamado_id" value="<?= $chamado_id ?>">

    <textarea name="mensagem" required placeholder="Digite sua resposta..."></textarea>

    <button type="submit">Responder</button>
</form>

<form method="POST" action="responder.php">
    <input type="hidden" name="chamado_id" value="<?= $chamado_id ?>">

    <div class="card shadow">
        <div class="card-body">

            <textarea name="mensagem" class="form-control mb-2"
                rows="3" placeholder="Digite sua resposta..." required></textarea>

            <button class="btn btn-success">
                Enviar resposta
            </button>

        </div>
    </div>
</form>



