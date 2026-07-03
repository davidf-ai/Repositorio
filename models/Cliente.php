<?php

class Cliente {
    private $conn;
    private $table = "clientes";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function listarTodos() {
        $query = "SELECT * FROM {$this->table} ORDER BY razon_social ASC";
        try {
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }

    public function registrar($ruc_dni, $razon_social, $telefono, $email) {
        $query = "INSERT INTO {$this->table} (ruc_dni, razon_social, telefono, email)
                  VALUES (:ruc_dni, :razon_social, :telefono, :email)";
        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':ruc_dni',      $ruc_dni);
            $stmt->bindParam(':razon_social', $razon_social);
            $stmt->bindParam(':telefono',     $telefono);
            $stmt->bindParam(':email',        $email);
            return $stmt->execute();
        } catch (PDOException $e) {
            return false;
        }
    }

    public function contar() {
        $stmt = $this->conn->query("SELECT COUNT(*) FROM {$this->table}");
        return $stmt->fetchColumn();
    }
}
