<?php require_once "views/header.php"; ?>

<?php
require_once "config/Conexion.php";
require_once "models/Proyecto.php";
require_once "models/Cliente.php";
$db        = Conexion::conectar();
$modProy   = new Proyecto();
$modCli    = new Cliente($db);
$totalProyectos  = $modProy->contar();
$totalClientes   = $modCli->contar();
$enDesarrollo    = $modProy->contarPorEstado('En Desarrollo');
$finalizados     = $modProy->contarPorEstado('Finalizado');
?>

<div class="dashboard-header">
    <h1>Panel de Control</h1>
    <p>Bienvenido, <strong><?= htmlspecialchars($usuario_nombre) ?></strong>. 
       Desde aquí puedes administrar clientes, proyectos y generar reportes ejecutivos.</p>
</div>

<div class="cards-row">
    <div class="dash-card">
        <div class="icon blue"><i class="fas fa-folder-open"></i></div>
        <div class="info">
            <h3><?= $totalProyectos ?></h3>
            <p>Proyectos registrados</p>
        </div>
    </div>
    <div class="dash-card">
        <div class="icon cyan"><i class="fas fa-users"></i></div>
        <div class="info">
            <h3><?= $totalClientes ?></h3>
            <p>Clientes activos</p>
        </div>
    </div>
    <div class="dash-card">
        <div class="icon amber"><i class="fas fa-spinner"></i></div>
        <div class="info">
            <h3><?= $enDesarrollo ?></h3>
            <p>En desarrollo</p>
        </div>
    </div>
    <div class="dash-card">
        <div class="icon green"><i class="fas fa-check-circle"></i></div>
        <div class="info">
            <h3><?= $finalizados ?></h3>
            <p>Finalizados</p>
        </div>
    </div>
</div>

<div style="display:flex;gap:1rem;flex-wrap:wrap;margin-top:0.5rem">
    <a href="index.php?page=proyectos" class="btn-primary">
        <i class="fas fa-project-diagram"></i> Gestionar Proyectos
    </a>
    <a href="index.php?page=clientes" class="btn-cyan">
        <i class="fas fa-users"></i> Gestionar Clientes
    </a>
    <a href="index.php?page=reporte" target="_blank" class="btn-pdf">
        <i class="fas fa-file-pdf"></i> Generar Reporte PDF
    </a>
</div>

<?php require_once "views/footer.php"; ?>
