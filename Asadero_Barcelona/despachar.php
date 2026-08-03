<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: login.html");
    exit();
}

$conexion = new mysqli("localhost", "root", "", "asadero_barcelona");

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['id_pedido'])) {
    $id_pedido = intval($_POST['id_pedido']);

    // Cambia el estado a 'entregado' en la base de datos
    $stmt = $conexion->prepare("UPDATE pedidos SET estado = 'entregado' WHERE id = ?");
    $stmt->bind_param("i", $id_pedido);

    if ($stmt->execute()) {
        header("Location: admin.php"); // Vuelve a recargar el monitor
        exit();
    } else {
        echo "<script>alert('Error al despachar el pedido'); window.location.href='admin.php';</script>";
    }
} else {
    header("Location: admin.php");
    exit();
}
?>