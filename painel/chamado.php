<?php
require_once 'includes/auth.php';
require_once 'funcoes/chamado.php';
require_once 'funcoes/atendimento.php';


$id = (int)($_GET['id'] ?? 0);

if($id <= 0){
    die("Chamado inválido");
}

// assume automaticamente o chamado
assumirChamado($pdo, $id, $_SESSION['id']);


$chamado = buscarChamado($pdo, $id);
$mensagens = listarMensagens($pdo, $id);

if(!$chamado){
    echo "Chamado não encontrado";
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Chamado #<?= $chamado['id'] ?></title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="assets/css/painel.css" rel="stylesheet">
</head>
<body>

<?php include 'includes/menu.php'; ?>
<?php include 'includes/topo.php'; ?>

<div class="content">

    <div class="card shadow mb-3">
        <div class="card-body">
            <h4>#<?= $chamado['id'] ?> - <?= htmlspecialchars($chamado['titulo']) ?></h4>
            <small>
                Cliente: <?= htmlspecialchars($chamado['cliente']) ?> |
                Status: <?= ucfirst($chamado['status']) ?>
            </small>
        </div>
    </div>

    <div class="chat-box">

        <?php foreach($mensagens as $m): ?>
            <div class="msg <?= $m['tipo'] ?>">
                <div class="bubble">
                    <?= nl2br(htmlspecialchars($m['mensagem'])) ?>
                    <div class="time">
                        <?= date('d/m H:i', strtotime($m['criado_em'])) ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>

    </div>

    <form method="post" action="acoes/responder.php" class="mt-3">
        <input type="hidden" name="id_chamado" value="<?= $chamado['id'] ?>">

        <div class="input-group">
            <textarea name="mensagem" class="form-control" placeholder="Digite sua resposta..." required></textarea>
            <button class="btn btn-primary">Enviar</button>
        </div>
    </form>

</div>
</body>
</html>
