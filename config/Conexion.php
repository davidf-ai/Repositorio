<?php

class Conexion {
    private static $host     = "localhost";
    private static $port     = "3306";
    private static $dbName   = "tecnosoluciones_db";
    private static $usuario  = "root";
    private static $password = "1234";
    private static $conexion = null;

    public static function conectar() {
        if (self::$conexion === null) {
            try {
                $dsn = "mysql:host=" . self::$host
                     . ";port=" . self::$port
                     . ";dbname=" . self::$dbName
                     . ";charset=utf8mb4";

                $opciones = [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ];

                self::$conexion = new PDO($dsn, self::$usuario, self::$password, $opciones);
            } catch (PDOException $e) {
                die("Error crítico de conexión: " . $e->getMessage());
            }
        }
        return self::$conexion;
    }
}
