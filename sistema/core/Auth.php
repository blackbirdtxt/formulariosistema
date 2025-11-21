<?php
// core/Auth.php
require_once __DIR__.'/Helpers.php';
class Auth {
    protected $db;
    public function __construct($db){ $this->db = $db; }

    public function loginUser($usuario, $clave){
        $stmt = $this->db->prepare('SELECT id_usuario,nombre,apellido,clave FROM usuarios WHERE usuario=? LIMIT 1');
        $stmt->bind_param('s',$usuario); $stmt->execute();
        $res = $stmt->get_result();
        if ($row = $res->fetch_assoc()){
            if (password_verify($clave, $row['clave'])){
                session_regenerate_id(true);
                $_SESSION['usuario'] = (int)$row['id_usuario'];
                $_SESSION['nombre'] = $row['nombre'];
                $_SESSION['apellido'] = $row['apellido'];
                return true;
            }
        }
        return false;
    }

    public function loginAdmin($usuario, $clave){
        $stmt = $this->db->prepare('SELECT usuario,clave FROM admin WHERE usuario=? LIMIT 1');
        $stmt->bind_param('s',$usuario); $stmt->execute();
        $res = $stmt->get_result();
        if ($row = $res->fetch_assoc()){
            if (password_verify($clave, $row['clave'])){
                session_regenerate_id(true);
                $_SESSION['admin'] = $row['usuario'];
                return true;
            }
        }
        return false;
    }
}
