<?php
session_start();
require_once __DIR__.'/../core/Helpers.php';
require_once __DIR__.'/core/Auth.php';
$db = db_connect();
$auth = new Auth($db);
$msg='';
if ($_SERVER['REQUEST_METHOD']==='POST'){
    if ($auth->loginUser($_POST['usuario']??'', $_POST['clave']??'')){
        header('Location: /sistema/formularios/list.php'); exit;
    } else $msg='Usuario o clave incorrectos';
}
include __DIR__.'/../views/layout/header.php';
include __DIR__.'/../views/auth/login.php';
include __DIR__.'/../views/layout/footer.php';
