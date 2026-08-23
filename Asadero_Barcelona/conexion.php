<?php

$host = "sql103.infinityfree.com";
$usuario = "if0_42726009";
$clave = "M6b6Cxe6wHNPQ";
$bd = "if0_42726009_asadero_barcelona";

$conexion = new mysqli($host, $usuario, $clave, $bd);

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

$conexion->set_charset("utf8mb4");

?>