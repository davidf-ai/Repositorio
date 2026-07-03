<?php

class Usuario {
    private $conn;
    private $table = "usuarios";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function registrarUsuario($nombre, $email, $password) {
        $query = "INSERT INTO {$this->table} (nombre, email, password_hash)
                  VALUES (:nombre, :email, :password_hash)";
        try {
            $stmt = $this->conn->prepare($query);
            $hash = password_hash($password, PASSWORD_BCRYPT);
            $stmt->bindParam(':nombre',        $nombre);
            $stmt->bindParam(':email',         $email);
            $stmt->bindParam(':password_hash', $hash);
            return $stmt->execute();
        } catch (PDOException $e) {
            return false;
        }
    }

    public function validarUsuario($email, $password) {
        $query = "SELECT * FROM {$this->table} WHERE email = :email LIMIT 1";
        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':email', $email);
            $stmt->execute();
            if ($stmt->rowCount() > 0) {
                $user = $stmt->fetch(PDO::FETCH_ASSOC);
                if (password_verify($password, $user['password_hash'])) {
                    return $user;
                }
            }
            return false;
        } catch (PDOException $e) {
            return false;
        }
    }
}
