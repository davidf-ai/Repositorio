<?php
require_once "models/Proyecto.php";

class ProyectoController {
    private $modeloProyecto;

    public function __construct() {
        $this->modeloProyecto = new Proyecto();
    }

    public function listar() {
        $proyectos = $this->modeloProyecto->listarProyectos();
        $clientes  = $this->modeloProyecto->listarClientes();

        $proyectoEditar = null;
        if (isset($_GET['action']) && $_GET['action'] === 'editar' && isset($_GET['id'])) {
            $proyectoEditar = $this->modeloProyecto->obtenerProyectoPorId((int)$_GET['id']);
        }

        require_once "views/proyectos_lista.php";
    }

    public function guardar() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $cliente_id   = (int)($_POST['cliente_id']     ?? 0);
            $nombre       = trim($_POST['nombre_proyecto'] ?? '');
            $descripcion  = trim($_POST['descripcion']     ?? '');
            $fecha_inicio = $_POST['fecha_inicio']         ?? '';
            $estado       = $_POST['estado']               ?? 'Pendiente';
            $id           = isset($_POST['id']) && $_POST['id'] !== '' ? (int)$_POST['id'] : null;

            if ($id === null) {
                $this->modeloProyecto->registrarProyecto($cliente_id, $nombre, $descripcion, $fecha_inicio, $estado);
            } else {
                $this->modeloProyecto->actualizarProyecto($id, $cliente_id, $nombre, $descripcion, $fecha_inicio, $estado);
            }

            header("Location: index.php?page=proyectos");
            exit();
        }
    }

    public function eliminar() {
        if (isset($_GET['id'])) {
            $this->modeloProyecto->eliminarProyecto((int)$_GET['id']);
        }
        header("Location: index.php?page=proyectos");
        exit();
    }

    public function generarReporte() {
        $proyectos = $this->modeloProyecto->listarProyectos();
        require_once "views/reporte_pdf.php";
    }
}
