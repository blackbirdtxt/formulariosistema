<?php
session_start();
require_once __DIR__.'/../core/Helpers.php';
if (!isset($_SESSION['admin'])) header('Location: /sistema/admin/login.php');
include __DIR__.'/../views/layout/header.php';
include __DIR__.'/../views/admin/index.php';
include __DIR__.'/../views/layout/footer.php';
