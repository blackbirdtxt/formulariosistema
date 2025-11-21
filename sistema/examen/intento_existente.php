<?php
session_start();
include __DIR__.'/../views/layout/header.php';
?><div class="alert alert-warning"><h4>Ya realizaste este examen</h4><p>Si deseas repetirlo, solicita al profesor que elimine tu intento.</p></div><a class="btn btn-secondary" href="/sistema/formularios/list.php">Volver</a><?php include __DIR__.'/../views/layout/footer.php'; ?>