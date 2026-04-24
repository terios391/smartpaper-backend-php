<?php
session_start();
require 'conexion.php';

if (!isset($_SESSION['usuario_id'])){
    header("Location: login.php");
    exit;
}

$total_productos = 0;
try{
    $stmt = $conexion->query("SELECT COUNT(id) as total FROM productos");
    $total_productos = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
} catch(PDOException $e) {}

$total_ventas = 0;
$ingresos_totales = 0;
try{
    $stmt = $conexion->query("SELECT COUNT(id) as num_ventas, SUM(total) as ingresos FROM ventas");
    $datos = $stmt->fetch(PDO::FETCH_ASSOC);
    $total_ventas = $datos['num_ventas'] ?? 0;
    $ingresos_totales = $datos['ingresos'] ?? 0;
} catch(PDOException $e) {}

$productos_bajos = [];
try{
    $stmt = $conexion->query("SELECT nombre, stock, imagen FROM productos WHERE stock <= 5 ORDER BY stock ASC");
    $productos_bajos = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Control | Smartpaper</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        body {
            background-color: #121212;
            color: #ffffff;
            display: flex;
        }
        .sidebar {
            width: 250px;
            height: 100vh;
            background-color: #1e1e1e;
            padding: 20px;
            border-right: 1px solid #333;
            display: flex;
            flex-direction: column;
        }
        .marca-team {
            font-size: 12px;
            letter-spacing: 2px;
            color: #888;
            text-transform: uppercase;
            margin-bottom: 5px;
        }
        .logo {
            font-size: 22px;
            font-weight: bold;
            margin-bottom: 40px;
            letter-spacing: 1px;
        }
        .menu a {
            display: block;
            color: #bbb;
            text-decoration: none;
            padding: 12px 10px;
            margin-bottom: 10px;
            border-radius: 4px;
            transition: background-color 0.3s, color 0.3s;
        }
        .menu a:hover, .menu a.activo {
            background-color: #2a2a2a;
            color: #fff;
        }
        .btn-salir {
            margin-top: auto;
            background-color: #3a1c1c;
            color: #ff4d4d;
            text-align: center;
        }
        .btn-salir:hover {
            background-color: #ff4d4d;
            color: #fff;
        }
        .contenido {
            flex: 1;
            padding: 40px;
        }
        .header-top {
            border-bottom: 1px solid #333;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .tarjetas-grid{
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 40px;
        }
        .tarjeta {
            background-color: #1e1e1e;
            padding: 25px;
            border-radius: 8px;
            border: 1px solid #333;
            border-left: 4px solid #4CAF50;
        }
        .tarjeta h3 { 
            color: #888; 
            font-size: 14px; 
            text-transform: uppercase; 
            margin-bottom: 10px; 
        }
        .tarjeta .numero { 
            font-size: 36px; 
            font-weight: 
            bold; 
        }
        
        .tarjeta.azul { 
            border-left-color: #2196F3; 
        }
        .tarjeta.morada { 
            border-left-color: #9c27b0; 
        }
        .panel-alertas {
            background-color: #1e1e1e; 
            padding: 25px; 
            border-radius: 8px; 
            border: 1px solid #333;
        }
        .lista-alertas { 
            list-style: none; 
            margin-top: 15px; 
        }
        .lista-alertas li {
            display: 
            flex; align-items: center; 
            justify-content: space-between;
            padding: 12px; 
            border-bottom: 1px solid #333;
        }
        .lista-alertas li:last-child { 
            border-bottom: none; }
        .stock-critico { 
            background-color: #3a1c1c; 
            color: #ff4d4d; 
            padding: 4px 8px; 
            border-radius: 4px; 
            font-weight: bold; 
            font-size: 12px;}
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="marca-team">Astropede Team</div>
        <div class="logo">SMARTPAPER</div>
        <div class="menu">
            <a href="dashboard.php" class="activo">Panel Principal</a>
            <a href="inventario.php">Inventario</a>
            <a href="ventas.php">Ventas</a>
            <a href="empleados.php">Personal (Admin)</a>
        </div>
        <a href="logout.php" class="menu btn-salir">Cerrar Sesión</a>
    </div>

    <div class="contenido">
        <div class="header-top">
            <h2>Resumen del Negocio</h2>
            <p style="color: #888; margin-top: 5px;">Bienvenido de nuevo. Aquí están los números de hoy.</p>
        </div>

        <div class="tarjetas-grid">
            <div class="tarjeta azul">
                <h3>📦 Artículos en Catálogo</h3>
                <div class="numero"><?php echo $total_productos; ?></div>
            </div>
            
            <div class="tarjeta morada">
                <h3>🧾 Ventas Realizadas</h3>
                <div class="numero"><?php echo $total_ventas; ?></div>
            </div>

            <div class="tarjeta">
                <h3>💰 Ingresos Totales</h3>
                <div class="numero">$<?php echo number_format($ingresos_totales, 2); ?></div>
            </div>
        </div>

        <div class="panel-alertas">
            <h3 style="color: #ff4d4d;">⚠️ Alertas de Inventario (Stock Bajo)</h3>
            <ul class="lista-alertas">
                <?php if(count($productos_bajos) > 0): ?>
                    <?php foreach($productos_bajos as $p): ?>
                        <li>
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <img src="assets/img/<?php echo htmlspecialchars($p['imagen']); ?>" alt="Foto" style="width: 35px; height: 35px; object-fit: cover; border-radius: 4px; border: 1px solid #333;">
                                <strong><?php echo htmlspecialchars($p['nombre']); ?></strong>
                            </div>
                            <span class="stock-critico">Quedan <?php echo $p['stock']; ?> uds.</span>
                        </li>
                    <?php endforeach; ?>
                <?php else: ?>
                    <li style="color: #888;">Todo en orden. Ningún producto tiene stock bajo por ahora.</li>
                <?php endif; ?>
            </ul>
        </div>

    </div>

</body>
</html>