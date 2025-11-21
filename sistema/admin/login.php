<?php
require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../core/Auth.php";
require_once __DIR__ . "/../models/Admin.php";

session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = trim($_POST['usuario']);
    $clave = trim($_POST['clave']);

    $adminModel = new Admin($conn);
    $admin = $adminModel->getByUsuario($usuario);

    if ($admin && password_verify($clave, $admin['clave'])) {
        $_SESSION['admin_id'] = $admin['id'];
        header("Location: index.php");
        exit;
    } else {
        $error = "Credenciales incorrectas";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Admin Login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
<div class="container w-50">
    <h3>Administrador</h3>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">
        <label>Usuario</label>
        <input class="form-control mb-2" name="usuario" required>

        <label>Clave</label>
        <input class="form-control mb-2" type="password" name="clave" required>

        <button class="btn btn-primary">Entrar</button>
    </form>
</div>
</body>
</html>
