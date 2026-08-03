<?php
header('Content-Type: application/json');
$conexion = new mysqli("localhost", "root", "", "asadero_barcelona");

if ($conexion->connect_error) {
    echo json_encode(['total' => 0]);
    exit();
}

$res = $conexion->query("SELECT COUNT(*) AS total FROM pedidos WHERE estado = 'pendiente' OR estado IS NULL OR estado = 'en proceso'");
$total = $res ? $res->fetch_assoc()['total'] : 0;

echo json_encode(['total' => (int)$total]);
?>