<?php 
require_once 'includes/auth.php'; 

require_once 'funcoes/dashboard.php';

$total_abertos   = contarChamadosAbertos($pdo);
$total_fechados  = contarChamadosFechados($pdo);
$total_clientes  = contarClientes($pdo);
$total_usuarios  = contarUsuarios($pdo);

$chamados_recentes = ultimosChamados($pdo);


?>




<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Painel - <?php echo $nome_sistema; ?></title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

<style>
:root{
    --cor-primaria: <?php echo $cor_primaria; ?>;
    --cor-secundaria: <?php echo $cor_secundaria; ?>;
}
</style>

<link rel="stylesheet" href="assets/css/painel.css">
</head>
<body>

<?php include 'includes/menu.php'; ?>
<?php include 'includes/topo.php'; ?>

<div class="content">

    <h3 class="mb-4">Olá, <?php echo $usuario_nome; ?> 👋</h3>

    <div class="row g-4">

        <div class="col-md-3">
            <div class="card bg-primary text-white shadow">
                <div class="card-body">
                    <h6>Chamados Abertos</h6>
                    <h2><?= $total_abertos ?></h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card bg-success text-white shadow">
                <div class="card-body">
                    <h6>Concluídos</h6>
                    <h2><?= $total_fechados ?></h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card bg-warning text-white shadow">
                <div class="card-body">
                    <h6>Clientes</h6>
                    <h2><?= $total_clientes ?></h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card bg-danger text-white shadow">
                <div class="card-body">
                    <h6>Usuários</h6>
                    <h2><?= $total_usuarios ?></h2>
                </div>
            </div>
        </div>

    </div>
    <br>
    <a href="<?= PAINEL_URL ?>novo_chamado.php" class="btn btn-primary">Novo Chamado</a>

    <div class="card mt-4 shadow">
    <div class="card-header bg-dark text-white">
        <i class="bi bi-ticket-detailed"></i> Últimos Chamados
    </div>

    <div class="table-responsive">
        <table class="table table-dark table-hover mb-0 align-middle">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Título</th>
                    <th>Cliente</th>
                    <th>Categoria</th>
                    <th>Prioridade</th>
                    <th>Status</th>
                    <th>Data</th>
                </tr>
            </thead>
            <tbody>

            <?php foreach($chamados_recentes as $c): ?>

                <tr>
                    <td>#<?= $c['id'] ?></td>

                    <td><?= htmlspecialchars($c['titulo']) ?></td>

                    <td><?= htmlspecialchars($c['cliente']) ?></td>

                    <td>
                        <span class="badge"
                        style="background: <?= $c['cor'] ?? '#6c757d' ?>">
                        <?= htmlspecialchars($c['categoria']) ?>
                        </span>
                    </td>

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
                        <?= date('d/m/Y H:i', strtotime($c['criado_em'])) ?>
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
