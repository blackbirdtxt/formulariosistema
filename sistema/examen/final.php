<?php
session_start();
require_once __DIR__.'/../core/Helpers.php';
require_once __DIR__.'/../models/Intento.php';
$db = db_connect();
$model = new Intento($db);
$id = intval($_GET['id']??0);
$int = $model->obtener($id);
$puntaje = $int['puntaje']??0;
include __DIR__.'/../views/layout/header.php';
include __DIR__.'/../views/examen/final.php';
include __DIR__.'/../views/layout/footer.php';
