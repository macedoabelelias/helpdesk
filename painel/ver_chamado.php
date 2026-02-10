<?php
require_once '../conexao.php';
require_once '../auth.php';

$id = $_GET['id'] ?? 0;

// dados do chamado
$stmt = $pdo->prepare("
    SELECT c.*, u.nome AS usuario
    FROM chamados c
    JOIN usuarios u ON u.id = c.usuario_id
    WHERE c.id = ?
");
$stmt->execute([$id]);
$chamado = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$chamado){
    die("Chamado não encontrado");
}

// respostas
$respostas = $pdo->prepare("
    SELECT r.*, u.nome
    FROM respostas r
    JOIN usuarios u ON u.id = r.usuario_id
    WHERE r.chamado_id = ?
    ORDER BY r.id ASC
");
$respostas->execute([$id]);
?>
<h2>Chamado #<?= $chamado['id'] ?> - <?= htmlspecialchars($chamado['titulo']) ?></h2>

<p><b>Usuário:</b> <?= $chamado['usuario'] ?></p>
<p><b>Status:</b> <?= $chamado['status'] ?></p>
<p><b>Descrição:</b><br><?= nl2br(htmlspecialchars($chamado['descricao'])) ?></p>

<hr>

<h3>Respostas</h3>

<?php foreach($respostas as $r): ?>
<div style="border:1px solid #ccc; margin:10px; padding:10px;">
    <b><?= $r['nome'] ?></b><br>
    <?= nl2br(htmlspecialchars($r['mensagem'])) ?>
</div>
<?php endforeach; ?>

<hr>

<form method="POST" action="responder.php">
    <input type="hidden" name="chamado_id" value="<?= $id ?>">
    <textarea name="mensagem" required style="width:100%; height:100px;"></textarea><br><br>
    <button type="submit">Responder</button>
</form>
