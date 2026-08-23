<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
if (!isset($_SESSION['usuario_logueado'])) { header("Location: login.php"); exit(); }
?>
<div style="background: #343a40; color: white; padding: 12px 20px; display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; border-radius: 6px;">
    <div>
        <strong style="font-size: 18px; color: #ffc107;">🔥 Asadero Barcelona</strong>
        <span style="margin-left: 20px;">
            <a href="pedidos.php" style="color: white; text-decoration: none; margin-right: 15px;">🛒 Tomar Pedido</a>
            <a href="despachar.php" style="color: #ffc107; text-decoration: none; margin-right: 15px;">👨‍🍳 Despacho / Cocina</a>
            <a href="productos.php" style="color: white; text-decoration: none; margin-right: 15px;">🥩 Menú y Stock</a>
            <a href="reporte.php" style="color: white; text-decoration: none;">📊 Reporte Diario</a>
        </span>
    </div>
    <div>
        <span style="margin-right: 15px; font-size: 14px;">👤 <?= htmlspecialchars($_SESSION['usuario_logueado']) ?></span>
        <a href="logout.php" style="background: #dc3545; color: white; padding: 5px 10px; border-radius: 4px; text-decoration: none; font-size: 13px;">Cerrar Sesión</a>
    </div>
</div>