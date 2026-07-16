<?php
include 'conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre']; 
    $usuario = $_POST['usuario'];
    $contrasena = $_POST['contrasena'];
    $rol = $_POST['rol'];

    // NOTA PARA LA UNIVERSITARIA: Revisar si en phpMyAdmin la columna se llama 'nombre'
    $query = "INSERT INTO usuarios (nombre, usuario, contrasena, rol) VALUES ('$nombre', '$usuario', '$contrasena', '$rol')";
    
    if (mysqli_query($conexion, $query)) {
        echo "<script>
            alert('¡Empleado registrado con éxito!');
            window.location.href = 'login.html';
        </script>";
        exit();
    } else {
        echo "Error en la base de datos: " . mysqli_error($conexion);
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de Personal - Asadero Barcelona</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f6f9; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .card { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); width: 360px; border-top: 5px solid #800020; }
        h2 { text-align: center; color: #800020; margin-bottom: 20px; }
        label { font-weight: bold; display: block; margin-top: 15px; margin-bottom: 5px; color: #333; }
        input, select { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; background-color: #f9f9f9; }
        input:focus, select:focus { background-color: #edf2f7; outline: none; }
        .btn { width: 100%; background-color: #004b93; color: white; border: none; padding: 12px; margin-top: 25px; border-radius: 4px; font-size: 16px; font-weight: bold; cursor: pointer; }
        .btn:hover { background-color: #00366b; }
        .footer-link { text-align: center; margin-top: 15px; display: block; color: #004b93; text-decoration: none; font-size: 14px; }
    </style>
</head>
<body>

<div class="card">
    <h2>📝 Registro de Personal</h2>
    <form action="registro.php" method="POST">
        
        <label>Nombre Completo:</label>
        <input type="text" name="nombre" placeholder="Ej. Carlos Alvarado" required>

        <label>Nombre de Usuario:</label>
        <input type="text" name="usuario" placeholder="Ej. carlos12" required>

        <label>Contraseña:</label>
        <input type="password" name="contrasena" placeholder="••••" required>

        <label>Puesto / Rol:</label>
        <select name="rol" required>
            <option value="Mesero">Mesero</option>
            <option value="Administrador">Administrador</option>
        </select>

        <button type="submit" class="btn">Registrar Empleado</button>
    </form>
    
    <a href="index.php" class="footer-link">Regresar a la Portada</a>
</div>

</body>
</html>