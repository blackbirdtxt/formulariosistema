<?php
session_start();
session_unset(); session_destroy();
header('Location: /sistema/admin/login.php'); exit;
