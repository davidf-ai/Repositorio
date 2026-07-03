<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TecnoSoluciones S.A.</title>
    <link rel="stylesheet" href="assets/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<?php
$currentPage = $_GET['page'] ?? 'dashboard';
$usuario_nombre = $_SESSION['usuario_nombre'] ?? $_SESSION['usuario'] ?? 'Usuario';
?>

<header class="navbar">
    <span class="brand">
        <i class="fas fa-code" style="color:var(--cyan);margin-right:.4rem"></i>
        Tecno<span>Soluciones</span> S.A.
    </span>
    <nav>
        <a href="index.php?page=dashboard"
           class="<?= $currentPage === 'dashboard' ? 'active' : '' ?>">
            <i class="fas fa-home"></i> Inicio
        </a>
        <a href="index.php?page=clientes"
           class="<?= $currentPage === 'clientes' ? 'active' : '' ?>">
            <i class="fas fa-users"></i> Clientes
        </a>
        <a href="index.php?page=proyectos"
           class="nav-highlight <?= $currentPage === 'proyectos' ? 'active' : '' ?>">
            <i class="fas fa-project-diagram"></i> Proyectos
        </a>
        <a href="index.php?page=reporte" target="_blank">
            <i class="fas fa-file-pdf"></i> Reporte PDF
        </a>
        <a href="index.php?page=logout" class="nav-logout">
            <i class="fas fa-sign-out-alt"></i> Salir
        </a>
    </nav>
</header>

<div class="main-content">
