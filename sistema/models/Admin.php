<?php
class Admin
{
    private $conn;
    private $table = "admin";

    public function __construct($db)
    {
        $this->conn = $db;
    }

    // Obtener administrador por usuario
    public function getByUsuario($usuario)
    {
        $sql = "SELECT * FROM {$this->table} WHERE usuario = ? LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $usuario);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }
}