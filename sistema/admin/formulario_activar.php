<?php
session_start();
require_once __DIR__.'/../core/Helpers.php';
if (!isset($_SESSION['admin'])) header('Location: /sistema/admin/login.php');
$db = db_connect();
$id = intval($_GET['id']??0); $e = intval($_GET['e']??0);
$stmt = $db->prepare('UPDATE formularios SET activo=? WHERE id_formulario=?');
$stmt->bind_param('ii',$e,$id); $stmt->execute();
header('Location: /sistema/admin/formularios.php'); exit;
