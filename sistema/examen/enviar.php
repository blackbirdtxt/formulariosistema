<?php
session_start();
require_once __DIR__.'/../core/Helpers.php';
require_once __DIR__.'/../models/Intento.php';
require_once __DIR__.'/../models/Respuesta.php';
require_once __DIR__.'/../models/Opcion.php';
$db = db_connect();
$intModel = new Intento($db);
$resModel = new Respuesta($db);
$optModel = new Opcion($db);
$id_form = intval($_POST['id_formulario']??0);
$id_user = $_SESSION['usuario']??0;
if (!$id_user) { header('Location: /sistema/auth/login.php'); exit; }
$id_int = $intModel->crear($id_user,$id_form);
if ($id_int===false){ header('Location: /sistema/examen/intento_existente.php'); exit; }
$correct=0; $total=0;
foreach($_POST as $k=>$v){
    if (strpos($k,'p_')===0){
        $id_p = intval(substr($k,2));
        $id_o = intval($v);
        $resModel->crear($id_int,$id_p,$id_o);
        if ($optModel->esCorrecta($id_o)) $correct++;
        $total++;
    }
}
$puntaje = $total>0? round(($correct/$total)*100) : 0;
$intModel->actualizarPuntaje($id_int,$puntaje);
header('Location: /sistema/examen/final.php?id='.$id_int);
exit;
