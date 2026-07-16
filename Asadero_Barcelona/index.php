<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Bienvenido - Asadero Barcelona</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            background-color: #f4f6f9; 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            height: 100vh; 
            margin: 0; 
        }
        .card { 
            background: white; 
            padding: 40px; 
            border-radius: 8px; 
            box-shadow: 0 4px 12px rgba(0,0,0,0.1); 
            width: 380px; 
            text-align: center; 
            border-top: 5px solid #800020; /* Color vino tinto */
        }
        h1 { 
            color: #800020; 
            margin-bottom: 5px; 
        }
        p { 
            color: #666; 
            margin-bottom: 30px; 
            font-size: 16px;
        }
        .btn-login { 
            display: block; 
            width: 100%; 
            background-color: #004b93; 
            color: white; 
            text-decoration: none; 
            padding: 15px; 
            margin-bottom: 15px; 
            border-radius: 4px; 
            font-size: 18px; 
            font-weight: bold; 
            box-sizing: border-box; 
        }
        .btn-login:hover { background-color: #00366b; }
        
        .btn-registro { 
            display: block; 
            width: 100%; 
            background-color: #ffffff; 
            color: #800020; 
            border: 2px solid #800020;
            text-decoration: none; 
            padding: 15px; 
            border-radius: 4px; 
            font-size: 18px; 
            font-weight: bold; 
            box-sizing: border-box; 
        }
        .btn-registro:hover { 
            background-color: #f9e6e6; 
        }
    </style>
</head>
<body>

<div class="card">
    <h1>🍗 Asadero Barcelona</h1>
    <p>Sistema de Gestión y Pedidos</p>
    
    <a href="login.html" class="btn-login">Iniciar Sesión</a>
    <a href="registro.php" class="btn-registro">Registrar Personal</a>
</div>

</body>
</html>