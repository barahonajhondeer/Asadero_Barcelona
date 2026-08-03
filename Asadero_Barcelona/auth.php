<?php
include 'conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = mysqli_real_escape_string($conexion, $_POST['usuario']);
    $contrasena = mysqli_real_escape_string($conexion, $_POST['contrasena']);

    // Buscamos al usuario en la base de datos
    $query = "SELECT * FROM usuarios WHERE usuario = '$usuario' AND contrasena = '$contrasena'";
    $resultado = mysqli_query($conexion, $query);

    if (mysqli_num_rows($resultado) == 1) {
        $datos_usuario = mysqli_fetch_assoc($resultado);
        
        session_start();
        $_SESSION['usuario'] = $datos_usuario['usuario'];
        $_SESSION['rol'] = $datos_usuario['rol']; 

      // CONTROL DE ROLES INTEGRADO AL FLUJO REAL
      $rol = strtolower($_SESSION['rol']); // Convertimos a minúsculas para evitar problemas de mayúsculas/minúsculas

      if ($rol == 'administrador') {
          // El administrador va a la gestión de usuarios
          header("Location: usuarios.php"); 
      } elseif ($rol == 'cocinero' || $rol == 'parrillero') {
          // El cocinero va directamente al monitor de cocina
          header("Location: admin.php"); 
      } else {
          // CUALQUIER OTRO ROL (COMO MESERO) VA A PEDIDOS.PHP (Antes era index.php)
          header("Location: pedidos.php"); 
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