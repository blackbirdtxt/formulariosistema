<?php
session_start();
require_once __DIR__.'/../core/Helpers.php';
$db = db_connect();
$msg='';
if ($_SERVER['REQUEST_METHOD']==='POST'){
    $nombre = trim($_POST['nombre']??'');
    $apellido = trim($_POST['apellido']??'');
    $usuario = trim($_POST['usuario']??'');
    $clave = $_POST['clave']??'';
    if ($nombre==''||$apellido==''||$usuario==''||$clave=='') $msg='Completa todos los campos';
    else {
        $hash = password_hash($clave, PASSWORD_DEFAULT);
        $stmt = $db->prepare('SELECT id_usuario FROM usuarios WHERE usuario=?');
        $stmt->bind_param('s',$usuario); $stmt->execute();
        if ($stmt->get_result()->num_rows>0) $msg='Usuario ya existe';
        else {
            $stmt = $db->prepare('INSERT INTO usuarios (nombre,apellido,usuario,clave) VALUES (?,?,?,?)');
            $stmt->bind_param('ssss',$nombre,$apellido,$usuario,$hash); $stmt->execute();
            header('Location: /sistema/auth/login.php?msg=Registrado'); exit;
        }
    }
}
include __DIR__.'/../views/layout/header.php';
include __DIR__.'/../views/auth/register.php';
include __DIR__.'/../views/layout/footer.php';
