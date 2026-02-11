<?php
require_once '../includes/auth.php';
require_once '../funcoes/chamado.php';

$id = (int)($_GET['id'] ?? 0);

if(!$id){
    exit;
}

$mensagens = listarMensagens($pdo, $id);

foreach($mensagens as $m):
?>
<div class="msg <?= $m['tipo'] ?>">
    <div class="bubble">
        <?= nl2br(htmlspecialchars($m['mensagem'])) ?>
        <div class="time">
            <?= date('d/m H:i', strtotime($m['criado_em'])) ?>
        </div>
    </div>
</div>
<?php endforeach; ?>
