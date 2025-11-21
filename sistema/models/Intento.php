<?php
require_once __DIR__.'/../core/Model.php';
class Intento extends Model {
    public function buscar($id_user,$id_form){
        $stmt = $this->db->prepare('SELECT id_intento,puntaje,estado FROM intentos WHERE id_usuario=? AND id_formulario=? LIMIT 1');
        $stmt->bind_param('ii',$id_user,$id_form); $stmt->execute(); return $stmt->get_result()->fetch_assoc();
    }
    public function crear($id_user,$id_form){
        $stmt = $this->db->prepare('INSERT INTO intentos (id_usuario,id_formulario,fecha,estado) VALUES (?,?,NOW(),"iniciado")');
        $stmt->bind_param('ii',$id_user,$id_form);
        if (!$stmt->execute()){
            if ($this->db->errno==1062) return false;
        }
        return $this->db->insert_id;
    }
    public function actualizarPuntaje($id_int,$puntaje){ $stmt = $this->db->prepare('UPDATE intentos SET puntaje=?, estado="completado" WHERE id_intento=?'); $stmt->bind_param('ii',$puntaje,$id_int); return $stmt->execute(); }
    public function eliminar($id){ $stmt=$this->db->prepare('DELETE FROM intentos WHERE id_intento=? LIMIT 1'); $stmt->bind_param('i',$id); return $stmt->execute(); }
    public function obtener($id){ $stmt=$this->db->prepare('SELECT * FROM intentos WHERE id_intento=? LIMIT 1'); $stmt->bind_param('i',$id); $stmt->execute(); return $stmt->get_result()->fetch_assoc(); }
}
