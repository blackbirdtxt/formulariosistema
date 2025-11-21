<?php
require_once __DIR__.'/../core/Model.php';
class Formulario extends Model {
    public function obtenerTodosActivos(){
        return $this->db->query('SELECT * FROM formularios WHERE activo=1 ORDER BY id_formulario DESC');
    }
    public function obtener($id){
        $stmt = $this->db->prepare('SELECT * FROM formularios WHERE id_formulario=? LIMIT 1');
        $stmt->bind_param('i',$id); $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }
    public function crear($titulo,$descripcion){
        $stmt = $this->db->prepare('INSERT INTO formularios (titulo,descripcion,activo) VALUES (?,?,0)');
        $stmt->bind_param('ss',$titulo,$descripcion); return $stmt->execute();
    }
    public function actualizar($id,$titulo,$descripcion){
        $stmt = $this->db->prepare('UPDATE formularios SET titulo=?, descripcion=? WHERE id_formulario=?');
        $stmt->bind_param('ssi',$titulo,$descripcion,$id); return $stmt->execute();
    }
    public function activar($id,$val){
        $stmt = $this->db->prepare('UPDATE formularios SET activo=? WHERE id_formulario=?');
        $stmt->bind_param('ii',$val,$id); return $stmt->execute();
    }
    public function eliminar($id){
        $stmt = $this->db->prepare('DELETE FROM formularios WHERE id_formulario=? LIMIT 1');
        $stmt->bind_param('i',$id); return $stmt->execute();
    }
}
