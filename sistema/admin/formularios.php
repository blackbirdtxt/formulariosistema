<?php
session_start();
require_once __DIR__.'/../core/Helpers.php';
if (!isset($_SESSION['admin'])) header('Location: /sistema/admin/login.php');
$db = db_connect();
$rows = $db->query('SELECT * FROM formularios ORDER BY id_formulario DESC')->fetch_all(MYSQLI_ASSOC);
$formularios = $rows;
include __DIR__.'/../views/layout/header.php';
include __DIR__.'/../views/admin/formulario/index.php';
include __DIR__.'/../views/layout/footer.php';
