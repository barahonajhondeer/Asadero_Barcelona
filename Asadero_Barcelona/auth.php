<?php
include 'conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = $_POST['usuario'];
    $contrasena = $_POST['contrasena'];

    // Buscamos al usuario en la base de datos
    $query = "SELECT * FROM usuarios WHERE usuario = '$usuario' AND contrasena = '$contrasena'";
    $resultado = mysqli_query($conexion, $query);

    if (mysqli_num_rows($resultado) == 1) {
        $datos_usuario = mysqli_fetch_assoc($resultado);
        
        session_start();
        $_SESSION['usuario'] = $datos_usuario['usuario'];
        $_SESSION['rol'] = $datos_usuario['rol']; 

        // CONTROL DE ROLES INTELIGENTE
        if ($_SESSION['rol'] == 'administrador' || $_SESSION['rol'] == 'Administrador') {
            header("Location: admin.php"); 
        } else {
            header("Location: productos.php");
        }
        exit();
    } else {
        echo "<script>
            alert('❌ Usuario o contraseña incorrectos. Inténtalo de nuevo.');
            window.location.href = 'login.html';
        </script>";
    }
}
?>