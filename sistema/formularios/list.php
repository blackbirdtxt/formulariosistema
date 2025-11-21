<?php
session_start();
require_once __DIR__.'/../core/Helpers.php';
$db = db_connect();
if (!isset($_SESSION['usuario'])) { header('Location: /sistema/auth/login.php'); exit; }
$rs = $db->query('SELECT * FROM formularios WHERE activo=1');
include __DIR__.'/../views/layout/header.php';
include __DIR__.'/../views/formularios/list.php';
include __DIR__.'/../views/layout/footer.php';
