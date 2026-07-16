<?php
include 'conexion.php';

// Traer las categorías únicas disponibles
$query_cat = "SELECT DISTINCT categoria FROM productos";
$resultado_cat = mysqli_query($conexion, $query_cat);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menú de Pedidos - Asadero El Barcelona</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #f4f6f9; margin: 0; padding: 0; display: block; }
        
        /* Contenedor principal dividido en dos: Menú y Comanda */
        .wrapper { display: block; max-width: 1300px; margin: 0 auto; padding: 20px; }
        .main-content { width: 65%; float: left; }
        .sidebar-comanda { width: 32%; float: right; background: white; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); border-top: 5px solid #004d98; padding: 20px; position: sticky; top: 20px; box-sizing: border-box; }
        .clear { clear: both; }

        header { background-color: #a71930; color: white; padding: 15px; text-align: center; border-bottom: 5px solid #dba11c; margin-bottom: 20px; }
        header h1 { margin: 0; font-size: 24px; }
        .btn-logout { background: #cc0000; color: white; text-decoration: none; padding: 6px 12px; border-radius: 5px; font-weight: bold; font-size: 14px; float: right; margin-top: -30px; }

        .titulo-categoria { color: #004d98; border-bottom: 2px solid #004d98; padding-bottom: 5px; font-size: 18px; margin: 25px 0 15px 0; text-transform: uppercase; font-weight: bold; }
        .grid-productos { display: block; }
        .card-producto { background: white; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.05); overflow: hidden; text-align: center; border: 1px solid #ddd; width: 30%; float: left; margin-right: 3%; margin-bottom: 20px; box-sizing: border-box; transition: 0.3s; }
        .card-producto:hover { transform: translateY(-3px); box-shadow: 0 6px 12px rgba(0,0,0,0.1); }
        .card-producto img { width: 100%; height: 140px; object-fit: cover; background-color: #eee; }
        .info { padding: 10px; }
        .info h3 { margin: 5px 0; color: #333; font-size: 15px; height: 35px; overflow: hidden; }
        .precio { color: #a71930; font-weight: bold; font-size: 16px; margin-bottom: 10px; }
        .btn-agregar { background-color: #004d98; color: white; border: none; padding: 8px 12px; border-radius: 5px; font-weight: bold; cursor: pointer; width: 100%; font-size: 13px; }
        .btn-agregar:hover { background-color: #00366a; }

        /* Estilos de la Comanda Factura */
        .sidebar-comanda h2 { color: #a71930; margin-top: 0; font-size: 20px; border-bottom: 2px solid #dba11c; padding-bottom: 10px; }
        .tabla-comanda { width: 100%; border-collapse: collapse; margin-top: 15px; font-size: 14px; }
        .tabla-comanda th { border-bottom: 2px solid #ccc; text-align: left; padding: 5px; }
        .tabla-comanda td { padding: 8px 5px; border-bottom: 1px solid #eee; }
        .total-box { margin-top: 20px; font-size: 18px; font-weight: bold; text-align: right; color: #a71930; background: #fff8e1; padding: 10px; border-radius: 5px; border: 1px solid #dba11c; }
        
        .metodo-pago { margin-top: 20px; }
        .metodo-pago label { display: block; font-weight: bold; margin-bottom: 5px; color: #333; font-size: 14px; }
        .metodo-pago select { width: 100%; padding: 8px; border-radius: 5px; border: 1px solid #ccc; }
        .btn-pagar { background-color: #2e7d32; color: white; border: none; padding: 12px; border-radius: 5px; font-weight: bold; cursor: pointer; width: 100%; font-size: 16px; margin-top: 20px; }
        .btn-pagar:hover { background-color: #1b5e20; }
        .btn-limpiar { background: none; border: none; color: #cc0000; cursor: pointer; font-size: 12px; float: right; margin-top: 5px; text-decoration: underline; }
    </style>
</head>
<body>

<header>
    <h1>🍽️ Panel de Pedidos y Caja - Asadero El Barcelona</h1>
    <a href="login.html" class="btn-logout">Cerrar Sesión</a>
</header>

<div class="wrapper">
    <div class="main-content">
        <?php
        if (mysqli_num_rows($resultado_cat) > 0) {
            while($cat = mysqli_fetch_assoc($resultado_cat)) {
                $nombre_categoria = $cat['categoria'];
                echo "<div class='titulo-categoria'>📁 $nombre_categoria</div>";
                echo "<div class='grid-productos'>";

                $query_prod = "SELECT * FROM productos WHERE categoria = '$nombre_categoria'";
                $resultado_prod = mysqli_query($conexion, $query_prod);

                while($row = mysqli_fetch_assoc($resultado_prod)) {
                    echo "<div class='card-producto'>";
                    echo "<img src='img/" . $row['imagen'] . "' alt='" . $row['nombre'] . "' onerror=\"this.src='img/foto.png';\">";
                    echo "<div class='info'>";
                    echo "<h3>" . $row['nombre'] . "</h3>";
                    echo "<div class='precio'>$" . number_format($row['precio'], 2) . "</div>";
                    echo "<button class='btn-agregar' onclick=\"agregarAlPedido('" . $row['nombre'] . "', " . $row['precio'] . ")\">🛒 Agregar a la Orden</button>";
                    echo "</div>";
                    echo "</div>";
                }
                echo "<div class='clear'></div>";
                echo "</div>"; 
            }
        }
        ?>
    </div>

    <div class="sidebar-comanda">
        <h2>🧾 Comanda Actual 
            <button class="btn-limpiar" onclick="limpiarPedido()">Borrar Todo</button>
        </h2>
        
        <table class="tabla-comanda">
            <thead>
                <tr>
                    <th>Cant.</th>
                    <th>Producto</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody id="items-pedido">
                <tr>
                    <td colspan="3" style="text-align: center; color: #999; padding: 20px;">No hay productos agregados.</td>
                </tr>
            </tbody>
        </table>

        <div class="total-box">
            Total a Pagar: $<span id="total-cuenta">0.00</span>
        </div>

        <div class="metodo-pago">
            <label>Forma de Pago:</label>
            <select id="forma-pago">
                <option value="Efectivo">💵 Efectivo</option>
                <option value="Tarjeta">💳 Tarjeta de Débito/Crédito</option>
                <option value="Transferencia">📱 Transferencia Bancaria</option>
            </select>
        </div>

        <button class="btn-pagar" onclick="procesarPago()">🔒 Registrar y Finalizar Pago</button>
    </div>

    <div class="clear"></div>
</div>

<script>
let comanda = [];

function agregarAlPedido(nombre, precio) {
    const existe = comanda.find(item => item.nombre === nombre);
    if (existe) {
        existe.cantidad++;
    } else {
        comanda.push({ nombre: nombre, precio: precio, quantity: 1, cantidad: 1 });
    }
    actualizarTabla();
}

function actualizarTabla() {
    const tbody = document.getElementById('items-pedido');
    const totalSpan = document.getElementById('total-cuenta');
    
    if (comanda.length === 0) {
        tbody.innerHTML = `<tr><td colspan="3" style="text-align: center; color: #999; padding: 20px;">No hay productos agregados.</td></tr>`;
        totalSpan.innerText = '0.00';
        return;
    }

    tbody.innerHTML = '';
    let granTotal = 0;

    comanda.forEach(item => {
        let totalItem = item.precio * item.cantidad;
        granTotal += totalItem;

        tbody.innerHTML += `
            <tr>
                <td>${item.cantidad}x</td>
                <td>${item.nombre}</td>
                <td>$${totalItem.toFixed(2)}</td>
            </tr>
        `;
    });

    totalSpan.innerText = granTotal.toFixed(2);
}

function limpiarPedido() {
    comanda = [];
    actualizarTabla();
}

function procesarPago() {
    if (comanda.length === 0) {
        alert('⚠️ La comanda está vacía. Agrega productos antes de facturar.');
        return;
    }

    const totalCuenta = document.getElementById('total-cuenta').innerText;
    const metodoPago = document.getElementById('forma-pago').value;

    const datos = new FormData();
    datos.append('total', totalCuenta);
    datos.append('metodo', metodoPago);

    fetch('procesar_pago.php', {
        method: 'POST',
        body: datos
    })
    .then(res => res.text())
    .then(data => {
        if(data.trim() === "success") {
            alert(`✅ ¡Venta Guardada en la Base de Datos!\n\n💰 Total Cobrado: $${totalCuenta}\n💳 Método: ${metodoPago}\n\nLa comanda se registró con éxito.`);
            limpiarPedido();
        } else {
            alert('❌ Hubo un error al guardar la venta en el sistema.');
        }
    })
    .catch(err => console.error(err));
}
</script>

</body>
</html>