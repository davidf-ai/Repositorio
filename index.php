<?php

session_start();
require_once "config/Conexion.php";

$page = $_GET['page'] ?? 'login';

$paginasPublicas = ['login', 'auth', 'registro', 'guardar_registro'];
if (!isset($_SESSION['usuario_id']) && !in_array($page, $paginasPublicas)) {
    header("Location: index.php?page=login");
    exit();
}

switch ($page) {

    case 'login':
        require_once "views/login.php";
        break;

    case 'auth':
        require_once "controllers/LoginController.php";
        (new LoginController())->procesarLogin();
        break;

    case 'registro':
        require_once "controllers/LoginController.php";
        (new LoginController())->mostrarRegistro();
        break;

    case 'guardar_registro':
        require_once "controllers/LoginController.php";
        (new LoginController())->guardarRegistro();
        break;

    case 'dashboard':
        require_once "views/dashboard.php";
        break;

    case 'clientes':
        require_once "controllers/ClienteController.php";
        $ctrl = new ClienteController();
        if (isset($_GET['action']) && $_GET['action'] === 'guardar') {
            $ctrl->guardar();
        } else {
            $ctrl->listar();
        }
        break;

    case 'proyectos':
        require_once "controllers/ProyectoController.php";
        $ctrl = new ProyectoController();
        $action = $_GET['action'] ?? '';
        if ($action === 'guardar') {
            $ctrl->guardar();
        } elseif ($action === 'eliminar') {
            $ctrl->eliminar();
        } else {
            $ctrl->listar();
        }
        break;

    case 'reporte':
        require_once "controllers/ProyectoController.php";
        (new ProyectoController())->generarReporte();
        break;

    case 'logout':
        session_destroy();
        header("Location: index.php?page=login");
        exit();

    default:
        http_response_code(404);
        echo "<h2 style='font-family:sans-serif;color:#fff;text-align:center;padding:4rem'>404 - Página no encontrada</h2>";
        break;
}
