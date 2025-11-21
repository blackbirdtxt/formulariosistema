<?php
require_once __DIR__.'/../core/Model.php';
class Usuario extends Model {
    public function crear($nombre,$apellido,$usuario,$hash){
        $stmt = $this->db->prepare('INSERT INTO usuarios (nombre,apellido,usuario,clave) VALUES (?,?,?,?)');
        $stmt->bind_param('ssss',$nombre,$apellido,$usuario,$hash);
        return $stmt->execute();
    }
    public function existe($usuario){
        $stmt = $this->db->prepare('SELECT id_usuario FROM usuarios WHERE usuario=? LIMIT 1');
        $stmt->bind_param('s',$usuario); $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }
    public function obtener($id){
        $stmt = $this->db->prepare('SELECT id_usuario,nombre,apellido,usuario FROM usuarios WHERE id_usuario=? LIMIT 1');
        $stmt->bind_param('i',$id); $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }
}
