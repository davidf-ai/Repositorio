<?php

class Proyecto {
    private $db;

    public function __construct() {
        $this->db = Conexion::conectar();
    }

    public function listarProyectos() {
        $sql = "SELECT p.*, c.razon_social AS cliente_nombre
                FROM proyectos p
                INNER JOIN clientes c ON p.cliente_id = c.id
                ORDER BY p.id DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function listarClientes() {
        $sql = "SELECT id, razon_social FROM clientes ORDER BY razon_social ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function registrarProyecto($cliente_id, $nombre, $descripcion, $fecha_inicio, $estado) {
        $sql = "INSERT INTO proyectos (cliente_id, nombre_proyecto, descripcion, fecha_inicio, estado)
                VALUES (:cliente_id, :nombre, :descripcion, :fecha_inicio, :estado)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'cliente_id'   => $cliente_id,
            'nombre'       => $nombre,
            'descripcion'  => $descripcion,
            'fecha_inicio' => $fecha_inicio,
            'estado'       => $estado,
        ]);
    }

    public function obtenerProyectoPorId($id) {
        $sql  = "SELECT * FROM proyectos WHERE id = :id LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    public function actualizarProyecto($id, $cliente_id, $nombre, $descripcion, $fecha_inicio, $estado) {
        $sql = "UPDATE proyectos
                SET cliente_id    = :cliente_id,
                    nombre_proyecto = :nombre,
                    descripcion   = :descripcion,
                    fecha_inicio  = :fecha_inicio,
                    estado        = :estado
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'id'           => $id,
            'cliente_id'   => $cliente_id,
            'nombre'       => $nombre,
            'descripcion'  => $descripcion,
            'fecha_inicio' => $fecha_inicio,
            'estado'       => $estado,
        ]);
    }

    public function eliminarProyecto($id) {
        $sql  = "DELETE FROM proyectos WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(['id' => $id]);
    }

    public function contarPorEstado($estado) {
        $sql  = "SELECT COUNT(*) FROM proyectos WHERE estado = :estado";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['estado' => $estado]);
        return $stmt->fetchColumn();
    }

    public function contar() {
        $stmt = $this->db->query("SELECT COUNT(*) FROM proyectos");
        return $stmt->fetchColumn();
    }
}
