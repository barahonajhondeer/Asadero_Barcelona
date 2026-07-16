<?php
include 'conexion.php';

// Traer la lista de usuarios guardados
$query = "SELECT id, nombre, usuario, rol FROM usuarios";
$resultado = mysqli_query($conexion, $query);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Usuarios - Asadero El Barcelona</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #f4f6f9; margin: 30px; }
        .container { background: white; padding: 25px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); }
        h2 { color: #a71930; border-bottom: 3px solid #dba11c; padding-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { background-color: #a71930; color: white; padding: 12px; text-align: left; }
        td { padding: 12px; border-bottom: 1px solid #ddd; color: #333; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        tr:hover { background-color: #f1f1f1; }
        .badge { padding: 5px 10px; border-radius: 15px; font-size: 12px; font-weight: bold; text-transform: uppercase; }
        .admin { background-color: #ffebee; color: #c62828; }
        .mesero { background-color: #e8f5e9; color: #2e7d32; }
        .btn-volver { display: inline-block; margin-top: 20px; background-color: #004d98; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px; font-weight: bold; }
        .btn-volver:hover { background-color: #00366a; }
    </style>
</head>
<body>

<div class="container">
    <h2>👥 Personal Registrado - Asadero El Barcelona</h2>
    
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre Completo</th>
                <th>Usuario</th>
                <th>Rol / Puesto</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if(mysqli_num_rows($resultado) > 0) {
                while($row = mysqli_fetch_assoc($resultado)) {
                    $clase_rol = ($row['rol'] == 'administrador') ? 'admin' : 'mesero';
                    echo "<tr>";
                    echo "<td>" . $row['id'] . "</td>";
                    echo "<td>" . $row['nombre'] . "</td>";
                    echo "<td>" . $row['usuario'] . "</td>";
                    echo "<td><span class='badge $clase_rol'>" . $row['rol'] . "</span></td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='4' style='text-align:center;'>No hay empleados registrados todavía.</td></tr>";
            }
            ?>
        </tbody>
    </table>

    <a href="registro.php" class="btn-volver">➕ Registrar Otro</a>
</div>

</body>
</html>