<?php
require_once "models/Usuario.php";
require_once "config/Conexion.php";

class LoginController {
    private $modeloUsuario;

    public function __construct() {
        $db = Conexion::conectar();
        $this->modeloUsuario = new Usuario($db);
    }

    public function mostrarLogin() {
        require_once "views/login.php";
    }

    public function procesarLogin() {
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $email    = trim($_POST['email']    ?? '');
            $password = trim($_POST['password'] ?? '');

            $usuarioValido = $this->modeloUsuario->validarUsuario($email, $password);

            if ($usuarioValido) {
                if (session_status() === PHP_SESSION_NONE) session_start();
                $_SESSION['usuario_id']     = $usuarioValido['id'];
                $_SESSION['usuario']        = $usuarioValido['nombre'];
                $_SESSION['usuario_nombre'] = $usuarioValido['nombre'];
                header("Location: index.php?page=dashboard");
            } else {
                header("Location: index.php?page=login&error=1");
            }
            exit();
        }
    }

    public function mostrarRegistro() {
        require_once "views/registro.php";
    }

    public function guardarRegistro() {
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $nombre   = trim($_POST['nombre']   ?? '');
            $email    = trim($_POST['email']    ?? '');
            $password = trim($_POST['password'] ?? '');

            $ok = $this->modeloUsuario->registrarUsuario($nombre, $email, $password);

            if ($ok) {
                header("Location: index.php?page=login&registrado=1");
            } else {
                header("Location: index.php?page=registro&error=1");
            }
            exit();
        }
    }
}
