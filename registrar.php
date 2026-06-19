<?php
require 'conexion.php';
$tipos = $pdo->query("SELECT * FROM tipos_usuario")->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $usuario = trim($_POST['usuario']);
    $clave = trim($_POST['clave']);
    $id_tipo = $_POST['id_tipo'];

    if (!empty($usuario) && !empty($clave) && !empty($id_tipo)) {
        $stmt = $pdo->prepare("INSERT INTO usuario (usuario, clave, id_tipo) VALUES (?, ?, ?)");
        if ($stmt->execute([$usuario, $clave, $id_tipo])) {
            header("Location: login.html");
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro</title>
    <style>
        body { font-family: Arial; display: flex; justify-content: center; align-items: center; height: 100vh; background-color: #f0f2f5; }
        .box { background: white; padding: 30px; border-radius: 8px; width: 300px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        input, select { width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        button { width: 100%; padding: 10px; background-color: #28a745; color: white; border: none; border-radius: 4px; cursor: pointer; }
    </style>
</head>
<body>
    <div class="box">
        <h2>Crear Cuenta</h2>
        <form method="POST">
            <input type="text" name="usuario" placeholder="Usuario" required>
            <input type="password" name="clave" placeholder="Contraseña" required>
            <select name="id_tipo" required>
                <option value="">Selecciona rol</option>
                <?php foreach ($tipos as $t): ?>
                    <option value="<?php echo $t['id_tipo']; ?>"><?php echo $t['nombre_tipo']; ?></option>
                <?php endforeach; ?>
            </select>
            <button type="submit">Registrarse</button>
        </form>
    </div>
</body>
</html>