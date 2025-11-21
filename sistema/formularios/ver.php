<?php
session_start();
require_once __DIR__.'/../core/Helpers.php';
require_once __DIR__.'/../models/Intento.php';
require_once __DIR__.'/../models/Pregunta.php';
require_once __DIR__.'/../models/Opcion.php';
$db = db_connect();
$intModel = new Intento($db);
$pregModel = new Pregunta($db);
$optModel = new Opcion($db);
$id = intval($_GET['id']??0);
if ($id<=0) { echo 'Formulario inválido'; exit; }
$ex = $intModel->buscar($_SESSION['usuario'],$id);
if ($ex && $ex['estado']!=='iniciado'){ header('Location: /sistema/examen/intento_existente.php'); exit; }
$form = $db->query('SELECT * FROM formularios WHERE id_formulario='.$id)->fetch_assoc();
$preguntas = $pregModel->obtenerPorFormulario($id);
include __DIR__.'/../views/layout/header.php';
include __DIR__.'/../views/formularios/ver.php';
include __DIR__.'/../views/layout/footer.php';
