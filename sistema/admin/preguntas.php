<?php
session_start();
require_once __DIR__.'/../core/Helpers.php';
if (!isset($_SESSION['admin'])) header('Location: /sistema/admin/login.php');
$db = db_connect();
$form = intval($_GET['form']??0);
$pregs = $db->query('SELECT * FROM preguntas WHERE id_formulario='.$form.' ORDER BY id_pregunta DESC');
include __DIR__.'/../views/layout/header.php';
include __DIR__.'/../views/admin/pregunta/index.php';
include __DIR__.'/../views/layout/footer.php';
