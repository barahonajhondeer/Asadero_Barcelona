<?php
// Asegurarnos de que la sesión esté iniciada
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Si no hay sesión iniciada, redirige al login por seguridad
if (!isset($_SESSION['usuario'])) {
    header("Location: login.html");
    exit();
}

$rol_actual = isset($_SESSION['rol']) ? $_SESSION['rol'] : 'mesero';
?>

<!-- BARRA DE NAVEGACIÓN ADAPTABLE POR ROL -->
<nav class="navbar">
    <span class="usuario-logeado">👤 Hola, <strong><?php echo $_SESSION['usuario']; ?></strong> (<?php echo ucfirst($rol_actual); ?>)</span>
    
    <!-- 1. El Mesero y el Administrador pueden acceder a Tomar Pedidos -->
    <?php if ($rol_actual == 'admin' || $rol_actual == 'mesero'): ?>
        <a href="pedidos.php" class="btn-nav">📋 Tomar Pedido</a>
    <?php endif; ?>

    <!-- 2. La Cocina y el Administrador pueden acceder al Monitor -->
    <?php if ($rol_actual == 'admin' || $rol_actual == 'cocina'): ?>
        <a href="admin.php" class="btn-nav">👨‍🍳 Monitor Cocina</a>
    <?php endif; ?>

    <!-- 3. Solo el Administrador puede ver Reportes / Historial -->
    <?php if ($rol_actual == 'admin'): ?>
        <a href="historial.php" class="btn-nav">📊 Reportes y Ventas</a>
    <?php endif; ?>

    <!-- Salir de la sesión -->
    <a href="logout.php" class="btn-salir">🚪 Cerrar Sesión</a>
</nav>