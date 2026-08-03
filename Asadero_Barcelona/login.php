<?php
session_start();
$conexion = new mysqli("localhost", "root", "", "asadero_barcelona");

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = trim($_POST['usuario']);
    $contrasena = trim($_POST['contrasena']);

    $stmt = $conexion->prepare("SELECT id, usuario, contrasena, rol FROM usuarios WHERE usuario = ?");
    $stmt->bind_param("s", $usuario);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($fila = $resultado->fetch_assoc()) {
        if ($contrasena == $fila['contrasena']) { 
            
            $rol_bd = strtolower(trim($fila['rol']));

            if (strpos($rol_bd, 'admin') !== false) {
                $rol_final = 'admin';
            } elseif (strpos($rol_bd, 'cocin') !== false) {
                $rol_final = 'cocina';
            } else {
                $rol_final = 'mesero';
            }

            $_SESSION['usuario'] = $fila['usuario'];
            $_SESSION['rol']     = $rol_final;

            if ($rol_final == 'cocina') {
                header("Location: admin.php");
            } else {
                header("Location: pedidos.php");
            }
            exit();

        } else {
            echo "<script>alert('Contraseña incorrecta'); window.location.href='login.html';</script>";
        }
    } else {
        echo "<script>alert('Usuario no encontrado'); window.location.href='login.html';</script>";
    }
}
?>