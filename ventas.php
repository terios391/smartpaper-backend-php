<?php
session_start();
require 'conexion.php';

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['registrar_venta'])) {
    $producto_id = $_POST['producto_id'];
    $cantidad = (int)$_POST['cantidad'];

    if (!empty($producto_id) && $cantidad > 0) {
        try {
            $stmt = $conexion->prepare("SELECT nombre, precio, stock FROM productos WHERE id = :id");
            $stmt->bindParam(':id', $producto_id);
            $stmt->execute();
            $producto = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($producto) {
                if ($producto['stock'] >= $cantidad) {
                    $total_venta = $producto['precio'] * $cantidad;

                    $conexion->beginTransaction();

                    $sql_venta = "INSERT INTO ventas (producto_id, cantidad, total) VALUES (:producto_id, :cantidad, :total)";
                    $stmt_venta = $conexion->prepare($sql_venta);
                    $stmt_venta->bindParam(':producto_id', $producto_id);
                    $stmt_venta->bindParam(':cantidad', $cantidad);
                    $stmt_venta->bindParam(':total', $total_venta);
                    $stmt_venta->execute();

                    $nuevo_stock = $producto['stock'] - $cantidad;
                    $sql_stock = "UPDATE productos SET stock = :nuevo_stock WHERE id = :id";
                    $stmt_stock = $conexion->prepare($sql_stock);
                    $stmt_stock->bindParam(':nuevo_stock', $nuevo_stock);
                    $stmt_stock->bindParam(':id', $producto_id);
                    $stmt_stock->execute();

                    $conexion->commit();

                    $mensaje = "<div style='background-color: #1c3a1c; border-left: 4px solid #4CAF50; padding: 10px; margin-bottom: 20px; border-radius: 4px;'>
                                ¡Venta exitosa! Se cobraron <b>$" . number_format($total_venta, 2) . "</b> por $cantidad x " . $producto['nombre'] . ".
                                </div>";
                } else {
                    $mensaje = "<div style='background-color: #3a1c1c; border-left: 4px solid #ff4d4d; padding: 10px; margin-bottom: 20px; border-radius: 4px;'>
                                Stock insuficiente. Solo te quedan " . $producto['stock'] . " unidades de este artículo.
                                </div>";
                }
            }
        } catch(PDOException $e) {
            $conexion->rollBack();
            $mensaje = "<div style='color: #ff4d4d;'>Error crítico: " . $e->getMessage() . "</div>";
        }
    }
}
if (isset($_GET['borrar_venta'])) {
    $id_venta = $_GET['borrar_venta'];

    try {
        $conexion->beginTransaction();

        $stmt_buscar = $conexion->prepare("SELECT producto_id, cantidad FROM ventas WHERE id = :id");
        $stmt_buscar->bindParam(':id', $id_venta);
        $stmt_buscar->execute();
        $venta = $stmt_buscar->fetch(PDO::FETCH_ASSOC);

        if ($venta) {
            $stmt_stock = $conexion->prepare("UPDATE productos SET stock = stock + :cantidad WHERE id = :producto_id");
            $stmt_stock->bindParam(':cantidad', $venta['cantidad']);
            $stmt_stock->bindParam(':producto_id', $venta['producto_id']);
            $stmt_stock->execute();

            $stmt_borrar = $conexion->prepare("DELETE FROM ventas WHERE id = :id");
            $stmt_borrar->bindParam(':id', $id_venta);
            $stmt_borrar->execute();

            $conexion->commit();
            $mensaje = "<div style='background-color: #1c3a1c; border-left: 4px solid #4CAF50; padding: 10px; margin-bottom: 20px; font-size: 14px; border-radius: 4px;'>¡Recibo cancelado y stock regresado al almacén!</div>";
        } else {
            $conexion->rollBack();
            $mensaje = "<div style='background-color: #3a1c1c; border-left: 4px solid #ff4d4d; padding: 10px; margin-bottom: 20px; font-size: 14px; border-radius: 4px;'>Error: El recibo no existe.</div>";
        }

    } catch (PDOException $e) {
        $conexion->rollBack();
        $mensaje = "<div style='color: #ff4d4d; margin-bottom: 15px;'>Error crítico al cancelar: " . $e->getMessage() . "</div>";
    }
}

$productos_disponibles = [];
try {
    $stmt = $conexion->query("SELECT id, nombre, precio, stock FROM productos WHERE stock > 0 ORDER BY nombre ASC");
    $productos_disponibles = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    $mensaje = "Error al cargar los productos.";
}

$historial_ventas = [];
try {
    $sql_historial = "SELECT v.id, p.nombre, v.cantidad, v.total, v.fecha_venta 
                    FROM ventas v 
                    LEFT JOIN productos p ON v.producto_id = p.id 
                    ORDER BY v.fecha_venta DESC LIMIT 10";
    $stmt_hist = $conexion->query($sql_historial);
    $historial_ventas = $stmt_hist->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Punto de Venta | Smartpaper</title>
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
            min-height: 100vh; 
        }
        
        .sidebar { 
            width: 250px; 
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
            transition: 0.3s; 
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
        
        .grid-container { 
            display: grid; 
            grid-template-columns: 1fr 2fr; 
            gap: 30px; 
        }
        .panel { 
            background-color: #1e1e1e; 
            padding: 25px; 
            border-radius: 8px; 
            border: 1px solid #333; 
            align-self: start;
        }
        
        .input-group { 
            margin-bottom: 15px; 
        }
        .input-group label { 
            display: block; 
            margin-bottom: 5px; 
            font-size: 14px; color: #bbb; 
        }
        .input-group select, .input-group input { 
            width: 100%; padding: 10px; 
            background-color: #2a2a2a; 
            border: 1px solid #444; 
            color: #fff; border-radius: 4px; outline: none; }
        
        .btn-guardar { 
            width: 100%; 
            padding: 15px; 
            background-color: #fff; 
            color: #000; 
            border: none; 
            font-size: 16px; 
            font-weight: bold; 
            cursor: pointer; 
            border-radius: 4px; 
            transition: 0.2s; 
            margin-top: 10px;
        }
        .btn-guardar:hover { 
            background-color: #ddd; 
            transform: scale(0.98);
        }
        
        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 15px; 
        }
        th, td { 
            text-align: left; 
            padding: 12px; 
            border-bottom: 1px solid #333; 
            font-size: 14px; 
        }
        th { 
            color: #888; 
            text-transform: uppercase; 
            font-size: 12px; 
            letter-spacing: 1px; 
        }
        tr:hover { 
            background-color: #2a2a2a; 
        }
        .total-verde { 
            color: #4CAF50; 
            font-weight: bold; 
        }
        .btn-borrar { 
            background-color: #3a1c1c; 
            color: #ff4d4d; 
            border: 1px solid #ff4d4d; 
            padding: 5px 10px; 
            text-decoration: none; 
            border-radius: 4px; 
            font-size: 12px; 
            font-weight: bold; 
            transition: 0.2s;
        }
        .btn-borrar:hover { 
            background-color: #ff4d4d; 
            color: #fff; 
        }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="marca-team">Astropede Team</div>
        <div class="logo">SMARTPAPER</div>
        <div class="menu">
            <a href="dashboard.php">Panel Principal</a>
            <a href="inventario.php">Inventario</a>
            <a href="ventas.php" class="activo">Ventas</a>
            <a href="empleados.php">Personal (Admin)</a>
        </div>
        <a href="logout.php" class="menu btn-salir">Cerrar Sesión</a>
    </div>

    <div class="contenido">
        <div class="header-top">
            <h2>Punto de Venta</h2>
        </div>
        
        <?php echo $mensaje; ?>

        <div class="grid-container">
            <div class="panel">
                <h3 style="margin-bottom: 20px;">🛒 Registrar Venta</h3>
                <form action="ventas.php" method="POST">
                    
                    <div class="input-group">
                        <label>Seleccionar Artículo</label>
                        <select name="producto_id" required>
                            <option value="">-- Elige un producto --</option>
                            <?php foreach($productos_disponibles as $p): ?>
                                <option value="<?php echo $p['id']; ?>">
                                    <?php echo htmlspecialchars($p['nombre']); ?> ($<?php echo $p['precio']; ?>) - Disp: <?php echo $p['stock']; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="input-group">
                        <label>Cantidad a vender</label>
                        <input type="number" name="cantidad" value="1" min="1" required>
                    </div>
                    
                    <button type="submit" name="registrar_venta" class="btn-guardar">Cobrar Artículo</button>
                </form>
            </div>

            <div class="panel">
                <h3 style="margin-bottom: 20px;">🧾 Últimos Recibos</h3>
                <div style="overflow-x: auto;">


            <table>
                <thead>
                    <tr>
                        <th>N° Recibo</th>
                        <th>Articulo</th>
                        <th>Cant.</th>
                        <th>Total pagado</th>
                        <th>Fecha</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($historial_ventas)> 0): ?>
                        <?php foreach($historial_ventas as $v): ?>
                            <tr>
                                <td>#<?php echo $v['id']; ?></td>
                                <td><strong><?php echo htmlspecialchars($v['nombre'] ?? 'Producto Borrado'); ?></strong></td>
                                <td>x<?php echo $v['cantidad']; ?></td>
                                <td class="total-verde">$<?php echo number_format($v['total'], 2); ?></td>
                                <td style="color: #888; font-size: 12px;"><?php echo date('d/m/Y H:i', strtotime($v['fecha_venta'])); ?></td>
                                <td>
                                    <a href="ventas.php?borrar_venta=<?php echo $v['id']; ?>" class="btn-borrar" onclick="return confirm('¿Seguro que quieres cancelar este ticket? Los artículos regresarán al inventario.');">Cancelar</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" style="text-align: center; color: #888; padding: 20px;">Aún no hay ventas registradas. ¡A vender se ha dicho!</td>
                                </tr>
                                <?php endif; ?>
                </tbody>
            </table>
                </div>
            </div>
        </div>
    </div>

</body>
</html>