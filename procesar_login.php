<?php
session_start();
require 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $usuario = trim($_POST['usuario']);
    $clave = trim($_POST['clave']);

    if (!empty($usuario) && !empty($clave)) {
        // Obtenemos el usuario y el nombre del rol
        $stmt = $pdo->prepare("
            SELECT u.id_usuario, u.usuario, u.clave, t.nombre_tipo as rol
            FROM usuario u
            JOIN tipos_usuario t ON u.id_tipo = t.id_tipo
            WHERE u.usuario = :usuario
        ");

        $stmt->bindParam(':usuario', $usuario);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && $user['clave'] === $clave) {
            $_SESSION['id_usuario'] = $user['id_usuario'];
            $_SESSION['usuario'] = $user['usuario'];
            $_SESSION['rol'] = $user['rol'];

            // Mapa de roles a carpetas
            $mapa_roles = [
                'Administrador' => 'Admin',
                'Contador' => 'Cont',
                'Asesor/Vendedor' => 'Vend'
            ];

            $rol = $user['rol'];
            
            // Si el rol existe en el mapa, redirigimos a su carpeta
            if (array_key_exists($rol, $mapa_roles)) {
                $carpeta = $mapa_roles[$rol];
                header("Location: $carpeta/dashboard.php");
                exit;
            } else {
                // Si el rol no tiene carpeta definida
                header("Location: login.html?error=rol_invalido");
                exit;
            }

        } else {
            header("Location: login.html?error=1");
            exit;
        }
    } else {
        header("Location: login.html?error=vacio");
        exit;
    }
}
?>