<?php
session_start();
include('conexion.php');

if (!isset($conn) && isset($conexion)) {
    $conn = $conexion;
}

if (isset($_SESSION['usuario_logueado'])) {
    header("Location: pedidos.php");
    exit();
}

$error = '';

if (isset($_POST['ingresar'])) {

    $user = mysqli_real_escape_string($conn, $_POST['usuario']);
    $pass = $_POST['clave'];

    $query = "SELECT * FROM usuarios WHERE usuario = '$user'";
    $res = mysqli_query($conn, $query);

    if ($res && mysqli_num_rows($res) > 0) {

        $row = mysqli_fetch_assoc($res);

        if ($pass === $row['contrasena']) {

            $_SESSION['usuario_logueado'] = $row['nombre'];
            $_SESSION['usuario'] = $row['usuario'];
            $_SESSION['rol'] = $row['rol'];

            $rol = strtolower($row['rol']);

            if ($rol === 'administrador') {
                header("Location: usuarios.php");
            } elseif ($rol === 'cocinero' || $rol === 'parrillero') {
                header("Location: despachar.php");
            } else {
                header("Location: pedidos.php");
            }

            exit();

        } else {
            $error = "Contraseña incorrecta.";
        }

    } else {
        $error = "El usuario no existe.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login - Asadero Barcelona</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #e9ecef;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .login-box {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            width: 320px;
        }

        .login-box h2 {
            margin-top: 0;
            text-align: center;
            color: #333;
        }

        .input-group {
            margin-bottom: 15px;
        }

        .input-group label {
            display: block;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .input-group input {
            width: 100%;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }

        .btn {
            width: 100%;
            padding: 10px;
            background-color: #28a745;
            color: white;
            border: none;
            border-radius: 4px;
            font-weight: bold;
            cursor: pointer;
        }

        .error {
            color: #dc3545;
            font-size: 13px;
            margin-bottom: 15px;
            text-align: center;
        }
    </style>
</head>

<body>

<div class="login-box">

    <h2>🔥 Asadero Barcelona</h2>

    <?php if (!empty($error)): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="login.php">

        <div class="input-group">
            <label>Usuario:</label>
            <input
                type="text"
                name="usuario"
                required
                placeholder="Ej: alex12"
            >
        </div>

        <div class="input-group">
            <label>Contraseña:</label>
            <input
                type="password"
                name="clave"
                required
                placeholder="••••••••"
            >
        </div>

        <button type="submit" name="ingresar" class="btn">
            Iniciar Sesión
        </button>

    </form>

</div>

</body>
</html>