<?php
session_start();
require_once __DIR__.'/../core/Helpers.php';
if (!isset($_SESSION['admin'])) header('Location: /sistema/admin/login.php');
$db = db_connect();
$sql = 'SELECT i.*, u.nombre, u.apellido, f.titulo FROM intentos i JOIN usuarios u ON u.id_usuario=i.id_usuario JOIN formularios f ON f.id_formulario=i.id_formulario ORDER BY i.fecha DESC';
$r = $db->query($sql);
include __DIR__.'/../views/layout/header.php';
include __DIR__.'/../views/admin/intentos/index.php';
include __DIR__.'/../views/layout/footer.php';
