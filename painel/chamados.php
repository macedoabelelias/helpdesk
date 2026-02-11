<?php
require_once 'includes/auth.php';
require_once 'funcoes/chamados.php';



$filtro = $_GET['status'] ?? 'aberto';

$lista = listarChamados($pdo, $filtro);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Chamados</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="assets/css/painel.css" rel="stylesheet">
</head>
<body>

<?php include 'includes/menu.php'; ?>
<?php include 'includes/topo.php'; ?>

<div class="content">

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4>Fila de Atendimento</h4>
    <a href="<?= PAINEL_URL ?>novo_chamado.php" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> Novo Chamado
    </a>
</div>

<div class="mb-3">
    <a class="btn btn-sm btn-outline-light" href="?status=aberto">Abertos</a>
    <a class="btn btn-sm btn-outline-warning" href="?status=andamento">Andamento</a>
    <a class="btn btn-sm btn-outline-info" href="?status=respondido">Respondidos</a>
    <a class="btn btn-sm btn-outline-success" href="?status=fechado">Fechados</a>
    <a class="btn btn-sm btn-outline-secondary" href="?status=todos">Todos</a>
</div>

<div class="card shadow">
<div class="table-responsive">
<table class="table table-dark table-hover mb-0 align-middle">

<thead>
<tr>
<th>#</th>
<th>Título</th>
<th>Cliente</th>
<th>Atendente</th>
<th>Prioridade</th>
<th>Status</th>
<th>Atualizado</th>
</tr>
</thead>

<tbody>

<?php foreach($lista as $c): 

$destacar = '';
if($c['status'] != 'fechado' && $c['ultimo_autor'] != $_SESSION['id']){
    $destacar = 'table-warning';
}

?>
<tr 
onclick="window.location='chamado.php?id=<?= $c['id'] ?>'" 
style="cursor:pointer"
class="<?= $destacar ?>">

<tr 
onclick="window.location='chamado.php?id=<?= $c['id'] ?>'" 
style="cursor:pointer"
class="<?= $c['ultimo_autor'] != $_SESSION['id'] && $c['status'] != 'fechado' ? 'table-warning' : '' ?>">



<td>#<?= $c['id'] ?></td>
<td><?= htmlspecialchars($c['titulo']) ?></td>
<td><?= htmlspecialchars($c['cliente']) ?></td>
<td><?= htmlspecialchars($c['atendente'] ?? '-') ?></td>

<td>
<span class="badge bg-<?= corPrioridade($c['prioridade']) ?>">
<?= ucfirst($c['prioridade']) ?>
</span>
</td>

<td>
<span class="badge bg-<?= corStatus($c['status']) ?>">
<?= ucfirst($c['status']) ?>
</span>
</td>

<td>
<?= date('d/m H:i', strtotime($c['atualizado_em'] ?? $c['criado_em'])) ?>
</td>

</tr>
<?php endforeach; ?>

</tbody>
</table>
</div>
</div>

</div>
</body>
</html>
