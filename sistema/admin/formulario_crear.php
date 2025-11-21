<?php
session_start();
require_once __DIR__.'/../core/Helpers.php';
if (!isset($_SESSION['admin'])) header('Location: /sistema/admin/login.php');
$db = db_connect();
if ($_SERVER['REQUEST_METHOD']==='POST'){
    $t = trim($_POST['titulo']??'');
    $d = trim($_POST['descripcion']??'');
    $stmt = $db->prepare('INSERT INTO formularios (titulo,descripcion,activo) VALUES (?,?,0)');
    $stmt->bind_param('ss',$t,$d); $stmt->execute();
    header('Location: /sistema/admin/formularios.php'); exit;
}
include __DIR__.'/../views/layout/header.php';
include __DIR__.'/../views/admin/formulario/crear.php';
include __DIR__.'/../views/layout/footer.php';
