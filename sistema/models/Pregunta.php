<?php
require_once __DIR__.'/../core/Model.php';
class Pregunta extends Model {
    public function obtenerPorFormulario($id_form){
        $stmt = $this->db->prepare('SELECT * FROM preguntas WHERE id_formulario=? ORDER BY id_pregunta ASC');
        $stmt->bind_param('i',$id_form); $stmt->execute();
        return $stmt->get_result();
    }
    public function crear($id_form,$texto){
        $stmt = $this->db->prepare('INSERT INTO preguntas (id_formulario,pregunta) VALUES (?,?)');
        $stmt->bind_param('is',$id_form,$texto); $stmt->execute();
        return $this->db->insert_id;
    }
    public function actualizar($id,$texto){
        $stmt = $this->db->prepare('UPDATE preguntas SET pregunta=? WHERE id_pregunta=?');
        $stmt->bind_param('si',$texto,$id); return $stmt->execute();
    }
    public function eliminar($id){
        $stmt = $this->db->prepare('DELETE FROM preguntas WHERE id_pregunta=? LIMIT 1');
        $stmt->bind_param('i',$id); return $stmt->execute();
    }
}
