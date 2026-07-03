<?php
require_once "models/Cliente.php";
require_once "config/Conexion.php";

class ClienteController {
    private $modeloCliente;

    public function __construct() {
        $db = Conexion::conectar();
        $this->modeloCliente = new Cliente($db);
    }

    public function listar() {
        $clientes = $this->modeloCliente->listarTodos();
        require_once "views/clientes.php";
    }

    public function guardar() {
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $ruc_dni      = trim($_POST['ruc_dni']      ?? '');
            $razon_social = trim($_POST['razon_social'] ?? '');
            $telefono     = trim($_POST['telefono']     ?? '');
            $email        = trim($_POST['email']        ?? '');

            $ok = $this->modeloCliente->registrar($ruc_dni, $razon_social, $telefono, $email);

            if ($ok) {
                header("Location: index.php?page=clientes&guardado=1");
            } else {
                header("Location: index.php?page=clientes&error=1");
            }
            exit();
        }
    }
}
