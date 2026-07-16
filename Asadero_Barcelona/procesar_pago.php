<?php
include 'conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $total = mysqli_real_escape_string($conexion, $_POST['total']);
    $metodo = mysqli_real_escape_string($conexion, $_POST['metodo']);

    if ($total > 0) {
        $query = "INSERT INTO ventas (total, metodo_pago) VALUES ('$total', '$metodo')";
        if (mysqli_query($conexion, $query)) {
            echo "success";
        } else {
            echo "error";
        }
    }
}
?>