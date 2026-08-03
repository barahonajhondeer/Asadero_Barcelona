<?php
session_start();

// 1. Verificar seguridad de sesión
if (!isset($_SESSION['usuario'])) {
    header("Location: login.html");
    exit();
}

include 'conexion.php';

// 2. Capturar datos de pedidos.php
$mesa = isset($_POST['mesa']) ? $_POST['mesa'] : 'Sin Mesa';
$productos = isset($_POST['productos']) ? $_POST['productos'] : '';
$metodo_pago = isset($_POST['metodo_pago']) ? $_POST['metodo_pago'] : 'Efectivo';

// 3. Capturar notas e integrarlas junto con el Método de Pago
$notas = isset($_POST['notas']) ? $_POST['notas'] : '';

// Concatenamos el método de pago al detalle del pedido
$detalle_final = $productos . " | 💳 Pago: " . $metodo_pago;

if (!empty($notas)) {
    $detalle_final .= " | 📝 Nota: " . $notas;
}

$estado = 'Pendiente';

// 4. Guardar en la base de datos
if (!empty($productos)) {
    $query = "INSERT INTO pedidos (mesa, productos, estado) VALUES ('$mesa', '$detalle_final', '$estado')";
    
    if (mysqli_query($conexion, $query)) {
        echo "<script>
                alert('¡Pedido enviado con éxito! 🍗🔥 (Pago: $metodo_pago)');
                window.location.href = 'pedidos.php';
              </script>";
        exit();
    } else {
        echo "Error al guardar el pedido: " . mysqli_error($conexion);
    }
} else {
    echo "<script>
            alert('El carrito está vacío. Selecciona productos antes de enviar.');
            window.location.href = 'pedidos.php';
          </script>";
    exit();
}
?>