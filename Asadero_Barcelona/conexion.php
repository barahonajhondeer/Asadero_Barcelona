<?php
// Conexión limpia a la base de datos
$conexion = mysqli_connect("localhost", "root", "", "asadero_barcelona");

// Si hay error, que nos avise
if (!$conexion) {
    die("Error al conectar con la base de datos: " . mysqli_connect_error());
}
?>