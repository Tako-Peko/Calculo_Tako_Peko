<?php
session_start();

// Validar que el usuario haya iniciado sesión
if (!isset($_SESSION['id_usuario'])) {
    header("Location: ../login.html"); // Ajustado: subimos un nivel para llegar a login
    exit;
}

// Opcional: Validar que sea contador para mayor seguridad
if ($_SESSION['rol'] !== 'Contador') {
    header("Location: ../login.html");
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel del Contador</title>
    <style>
        body { font-family: sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 40px auto; padding: 0 20px; }
        .header { display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #eee; padding-bottom: 20px; }
        .card { background: #f9f9f9; padding: 20px; border-radius: 8px; margin-top: 20px; }
        .btn-logout { color: #d9534f; text-decoration: none; font-size: 0.9em; }
        .badge { background: #e0e0e0; padding: 4px 8px; border-radius: 4px; font-weight: bold; }
    </style>
</head>
<body>

<div class="header">
    <h3>Panel Contable</h3>
    <a href="../logout.php" class="btn-logout">Cerrar sesión</a> </div>

<div class="card">
    <p><strong>Usuario:</strong> <?php echo htmlspecialchars($_SESSION['usuario']); ?></p>
    <p><strong>Rol:</strong> <span class="badge"><?php echo $_SESSION['rol']; ?></span></p>
    
    <p style="color: #0056b3;">✓ Acceso al módulo de gestión contable y financiera.</p>
</div>

</body>
</html>