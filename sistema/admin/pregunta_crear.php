<?php
session_start();
require_once __DIR__.'/../core/Helpers.php';
if (!isset($_SESSION['admin'])) header('Location: /sistema/admin/login.php');
$db = db_connect();
if ($_SERVER['REQUEST_METHOD']==='POST'){
    $form = intval($_POST['id_formulario']??0);
    $preg = trim($_POST['pregunta']??'');
    $stmt = $db->prepare('INSERT INTO preguntas (id_formulario,pregunta) VALUES (?,?)'); $stmt->bind_param('is',$form,$preg); $stmt->execute();
    $id_p = $db->insert_id;
    $opts = $_POST['opciones'] ?? [];
    $corr = $_POST['correctas'] ?? [];
    $i=1;
    foreach($opts as $o){
        $txt = trim($o);
        if ($txt==='') continue;
        $es = in_array($i,$corr)?1:0;
        $stmt = $db->prepare('INSERT INTO opciones (id_pregunta,texto_opcion,es_correcta) VALUES (?,?,?)');
        $stmt->bind_param('isi',$id_p,$txt,$es); $stmt->execute();
        $i++;
    }
    header('Location: /sistema/admin/preguntas.php?form='.$form);
    exit;
}
