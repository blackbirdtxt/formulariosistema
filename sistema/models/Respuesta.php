<?php
require_once __DIR__.'/../core/Model.php';
class Respuesta extends Model {
    public function crear($id_int,$id_preg,$id_op){
        $stmt = $this->db->prepare('INSERT INTO respuestas (id_intento,pregunta_id,opcion_id,fecha_respuesta) VALUES (?,?,?,NOW())');
        $stmt->bind_param('iii',$id_int,$id_preg,$id_op); return $stmt->execute();
    }
    public function obtenerPorIntento($id_int){
        $stmt = $this->db->prepare('SELECT p.pregunta,o.texto_opcion AS resp_user, oc.texto_opcion AS resp_correcta, o.es_correcta FROM respuestas r JOIN preguntas p ON p.id_pregunta=r.pregunta_id JOIN opciones o ON o.id_opcion=r.opcion_id LEFT JOIN opciones oc ON oc.id_pregunta=p.id_pregunta AND oc.es_correcta=1 WHERE r.id_intento=?');
        $stmt->bind_param('i',$id_int); $stmt->execute(); return $stmt->get_result();
    }
}
