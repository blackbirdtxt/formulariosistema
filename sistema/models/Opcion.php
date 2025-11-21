<?php
require_once __DIR__.'/../core/Model.php';
class Opcion extends Model {
    public function obtener($id_preg){
        $stmt = $this->db->prepare('SELECT * FROM opciones WHERE id_pregunta=? ORDER BY id_opcion ASC');
        $stmt->bind_param('i',$id_preg); $stmt->execute(); return $stmt->get_result();
    }
    public function crear($id_preg,$texto,$corr){
        $stmt = $this->db->prepare('INSERT INTO opciones (id_pregunta,texto_opcion,es_correcta) VALUES (?,?,?)');
        $stmt->bind_param('isi',$id_preg,$texto,$corr); return $stmt->execute();
    }
    public function eliminar($id){ $stmt = $this->db->prepare('DELETE FROM opciones WHERE id_opcion=? LIMIT 1'); $stmt->bind_param('i',$id); return $stmt->execute(); }
    public function esCorrecta($id_op){
        $stmt = $this->db->prepare('SELECT es_correcta FROM opciones WHERE id_opcion=? LIMIT 1'); $stmt->bind_param('i',$id_op); $stmt->execute();
        $r = $stmt->get_result()->fetch_assoc(); return $r && (int)$r['es_correcta']===1;
    }
}
