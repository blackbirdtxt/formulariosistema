<?php
session_start();
require_once __DIR__.'/../core/Helpers.php';
if (!isset($_SESSION['admin'])) header('Location: /sistema/admin/login.php');
$db = db_connect();
$id = intval($_GET['id']??0);
if ($_SERVER['REQUEST_METHOD']==='POST'){
    $t = trim($_POST['titulo']??''); $d = trim($_POST['descripcion']??'');
    $stmt = $db->prepare('UPDATE formularios SET titulo=?, descripcion=? WHERE id_formulario=?');
    $stmt->bind_param('ssi',$t,$d,$id); $stmt->execute();
    header('Location: /sistema/admin/formularios.php'); exit;
}
$form = $db->query('SELECT * FROM formularios WHERE id_formulario='.$id)->fetch_assoc();
include __DIR__.'/../views/layout/header.php';
include __DIR__.'/../views/admin/formulario/editar.php';
include __DIR__.'/../views/layout/footer.php';
