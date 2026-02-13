<?php
require_once 'includes/auth.php';

$id = (int)($_GET['id'] ?? 0);

require_once 'funcoes/chamado.php';
require_once 'funcoes/atendimento.php';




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
</div>

    <?php foreach($mensagens as $msg): 
        $eu = ($msg['usuario_id'] == $usuario_id);
    ?>
    <?php endforeach; ?>


<div class="chat-container">
    <div class="chat-box" id="chatBox">

        <?php if(!empty($mensagens)): ?>

            <?php foreach($mensagens as $msg): 
                $eu = ($msg['usuario_id'] == $usuario_id);
            ?>

                <div class="msg <?= $eu ? 'me' : 'other' ?>">

                    <div class="bubble">

                        <?php if(!$eu && !empty($msg['nome'])): ?>
                            <div class="name">
                                <?= htmlspecialchars($msg['nome']) ?>
                            </div>
                        <?php endif; ?>

                        <div class="text">
                            <?= nl2br(htmlspecialchars($msg['mensagem'])) ?>
                        </div>

                        <div class="time">
                            <?= date('H:i', strtotime($msg['data_envio'])) ?>
                        </div>

                    </div>

                </div>

            <?php endforeach; ?>

        <?php endif; ?>

    </div>
</div>



    <form method="post" action="acoes/responder.php" class="mt-3">
        <input type="hidden" name="id_chamado" value="<?= $chamado['id'] ?>">

        <div class="input-group">
            <textarea name="mensagem" class="form-control" placeholder="Digite sua resposta..." required></textarea>
            <button class="btn btn-primary">Enviar</button>
        </div>
    </form>



<script>
const chamadoId = <?= $chamado['id'] ?>;
const chatBox = document.getElementById("chat-box");

let ultimaQtd = 0;
let primeiraCarga = true;

const audio = new Audio('../assets/sounds/notify.mp3');

async function carregarMensagens(){
    const resp = await fetch("ajax/mensagens.php?id="+chamadoId);
    const html = await resp.text();

    const temp = document.createElement('div');
    temp.innerHTML = html;

    const qtdAtual = temp.children.length;

    // chegou mensagem nova
    if(!primeiraCarga && qtdAtual > ultimaQtd){
        audio.play();
    }

    primeiraCarga = false;
    ultimaQtd = qtdAtual;

    const scrollBottom = chatBox.scrollTop + chatBox.clientHeight >= chatBox.scrollHeight - 50;

    chatBox.innerHTML = html;

    if(scrollBottom){
        chatBox.scrollTop = chatBox.scrollHeight;
    }
}

carregarMensagens();
setInterval(carregarMensagens, 3000);
</script>

<script>
let ultimaMensagem = "<?= end($mensagens)['criado_em'] ?? '1970-01-01 00:00:00' ?>";

setInterval(() => {

    fetch(`${BASE_URL}ajax/atualizar_chat.php?id=<?= $chamado['id'] ?>&ultima=${ultimaMensagem}`)

    .then(r => r.json())
    .then(dados => {

        if(dados.length === 0) return;

        let chat = document.querySelector('.chat-box');

        dados.forEach(m => {

            let div = document.createElement('div');
            div.className = 'msg ' + m.tipo;

            div.innerHTML = `
                <div class="bubble">
                    ${m.mensagem.replace(/\n/g,'<br>')}
                    <div class="time">
                        ${new Date(m.criado_em).toLocaleString('pt-BR')}
                    </div>
                </div>
            `;

            chat.appendChild(div);
            chat.scrollTop = chat.scrollHeight;

            ultimaMensagem = m.criado_em;
        });

    });

}, 2000);
</script>

<script>
const BASE_URL = "<?= BASE_URL ?>";
</script>

<script src="assets/js/painel.js"></script> 

<script>
const chat = document.getElementById("chatBox");
if(chat){
    chat.scrollTop = chat.scrollHeight;
}
</script>

</body>
</html>           