<?php
session_start();
require_once __DIR__.'/../core/Helpers.php';
if (!isset($_SESSION['admin'])) header('Location: /sistema/admin/login.php');
$db = db_connect(); $id = intval($_GET['id']??0); $stmt = $db->prepare('DELETE FROM intentos WHERE id_intento=? LIMIT 1'); $stmt->bind_param('i',$id); $stmt->execute();
header('Location: /sistema/admin/intentos.php'); exit;
