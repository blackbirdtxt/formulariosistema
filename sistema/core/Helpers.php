<?php
// core/Helpers.php
function db_connect(){
    $cfg = require __DIR__ . '/../config/database.php';
    $db = new mysqli($cfg->host, $cfg->user, $cfg->pass, $cfg->db);
    if ($db->connect_errno) {
        error_log('DB connect error: '.$db->connect_error);
        exit('Error de conexión a la base de datos.');
    }
    $db->set_charset($cfg->charset);
    return $db;
}

function e($s){ return htmlspecialchars($s, ENT_QUOTES|ENT_SUBSTITUTE, 'UTF-8'); }

function csrf_generate(){
    if (!isset($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16));
    return $_SESSION['csrf'];
}
function csrf_check($t){ return isset($_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $t); }

function redirect($url){ header('Location: '.$url); exit; }
