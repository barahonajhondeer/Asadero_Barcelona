<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }

// Si el usuario ya inició sesión y no especificó que quiere salir, redirige a tomar pedidos
if (isset($_SESSION['usuario_logueado'])) {
    header("Location: pedidos.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bienvenido - Asadero Barcelona</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        body {
            background: linear-gradient(rgba(0, 0, 0, 0.75), rgba(0, 0, 0, 0.75)), 
                        url('https://images.unsplash.com/photo-1555396273-367ea4eb4db5?q=80&w=1000&auto=format&fit=crop');
            background-size: cover;
            background-position: center;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            color: white;
            text-align: center;
        }
        .hero-card {
            background: rgba(33, 37, 41, 0.9);
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.5);
            max-width: 450px;
            width: 90%;
            border: 2px solid #ffc107;
        }
        .logo-title {
            font-size: 32px;
            color: #ffc107;
            margin-bottom: 10px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .subtitle {
            font-size: 16px;
            color: #ddd;
            margin-bottom: 30px;
        }
        .btn-container {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }
        .btn {
            padding: 12px 20px;
            font-size: 16px;
            font-weight: bold;
            border-radius: 6px;
            text-decoration: none;
            transition: all 0.3s ease;
            display: block;
        }
        .btn-login {
            background-color: #28a745;
            color: white;
            border: 1px solid #28a745;
        }
        .btn-login:hover {
            background-color: #218838;
        }
        .btn-register {
            background-color: transparent;
            color: #ffc107;
            border: 2px solid #ffc107;
        }
        .btn-register:hover {
            background-color: #ffc107;
            color: #212529;
        }
    </style>
</head>
<body>

    <div class="hero-card">
        <div class="logo-title">🔥 Asadero Barcelona</div>
        <p class="subtitle">¡El mejor sabor a la parrilla! Sistema de Control y Pedidos.</p>
        
        <div class="btn-container">
            <a href="login.php" class="btn btn-login">🔑 Iniciar Sesión</a>
            <a href="registro.php" class="btn btn-register">📝 Registrarse</a>
        </div>
    </div>

</body>
</html>