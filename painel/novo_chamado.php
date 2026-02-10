<?php
require_once 'includes/auth.php';
require_once 'funcoes/formularios.php';

$clientes   = listarClientes($pdo);
$categorias = listarCategorias($pdo);
$usuarios   = listarAtendentes($pdo);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Novo Chamado</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="assets/css/painel.css" rel="stylesheet">
</head>
<body>

<?php include 'includes/menu.php'; ?>
<?php include 'includes/topo.php'; ?>

<div class="content">

<div class="card shadow">
<div class="card-body">

<h4 class="mb-4">Abrir Novo Chamado</h4>

<form method="post" action="acoes/criar_chamado.php">

<div class="row g-3">

<div class="col-md-6">
<label>Cliente</label>
<select name="id_cliente" class="form-select" required>
<option value="">Selecione...</option>
<?php foreach($clientes as $c): ?>
<option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['nome']) ?></option>
<?php endforeach; ?>
</select>
</div>

<div class="col-md-6">
<label>Categoria</label>
<select name="id_categoria" class="form-select">
<?php foreach($categorias as $cat): ?>
<option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['nome']) ?></option>
<?php endforeach; ?>
</select>
</div>

<div class="col-md-6">
<label>Atendente</label>
<select name="id_usuario" class="form-select">
<?php foreach($usuarios as $u): ?>
<option value="<?= $u['id'] ?>"><?= htmlspecialchars($u['nome']) ?></option>
<?php endforeach; ?>
</select>
</div>

<div class="col-md-6">
<label>Prioridade</label>
<select name="prioridade" class="form-select">
<option value="baixa">Baixa</option>
<option value="media" selected>Média</option>
<option value="alta">Alta</option>
<option value="urgente">Urgente</option>
</select>
</div>

<div class="col-12">
<label>Título</label>
<input type="text" name="titulo" class="form-control" required>
</div>

<div class="col-12">
<label>Descrição</label>
<textarea name="descricao" class="form-control" rows="5" required></textarea>
</div>

</div>

<button class="btn btn-primary mt-4">Criar Chamado</button>

</form>
</div>
</div>

</div>
</body>
</html>
