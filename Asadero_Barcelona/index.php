<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bienvenido - Asadero Barcelona</title>
    <style>
        body { 
            font-family:'Segoe UI', Arial, sans-serif; 
            background-color: #f4f6f9; 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            height: 100vh; 
            margin: 0; 
        }
        .card { 
            background: white; 
            padding: 45px 40px; 
            border-radius: 12px; 
            box-shadow: 0 8px 24px rgba(0,0,0,0.1); 
            width: 380px; 
            text-align: center; 
            border-top: 5px solid #800020; /* Color vino tinto */
        }
        .card img {
            width: 90px;
            height: auto;
            margin-bottom: 15px;
        }
        h1 { 
            color: #800020; 
            margin-bottom: 5px;
            font-size: 28px; 
        }
        p { 
            color: #666; 
            margin-bottom: 35px; 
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
            border-radius: 6px; 
            font-size: 18px; 
            font-weight: bold; 
            box-sizing: border-box; 
            transition: 0.3s;
        }
        .btn-login:hover { background-color: #00366b; }
        
        .btn-registro { 
            display: block; 
            width: 100%; 
            background-color: #ffffff; 
            color: #a71930; 
            border: 2px solid #a71930;
            text-decoration: none; 
            padding: 13px; 
            border-radius: 6px; 
            font-size: 18px; 
            font-weight: bold; 
            box-sizing: border-box;
            transition: 0.3s; 
        }
        .btn-registro:hover { 
            background-color: #f9e6e6; 
        }
    </style>
</head>
<body>

<div class="card">
<img src="img/foto.png" alt="Logo Barcelona" onerror="this.style.display='none'">
    <h1>🍗 Asadero Barcelona</h1>
    <p>Sistema de Gestión y Pedidos</p>
    
    <a href="login.html" class="btn-login">🔑 Iniciar Sesión</a>
    <a href="registro.php" class="btn-registro">📝 Registrar Personal</a>
</div>

</body>
</html>