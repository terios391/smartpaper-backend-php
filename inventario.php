<?php
session_start();
require 'conexion.php';

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

$mensaje = "";

if (isset($_GET['exito'])) {
    if ($_GET['exito'] == 'creado') {
        $mensaje = "<div style='background-color: #1c3a1c; border-left: 4px solid #4CAF50; padding: 10px; margin-bottom: 20px; font-size: 14px; border-radius: 4px; color: #fff;'>¡Producto registrado con éxito!</div>";
    } elseif ($_GET['exito'] == 'editado') {
        $mensaje = "<div style='background-color: #1c3a1c; border-left: 4px solid #4CAF50; padding: 10px; margin-bottom: 20px; font-size: 14px; border-radius: 4px; color: #fff;'>¡Producto actualizado correctamente!</div>";
    } elseif ($_GET['exito'] == 'borrado') {
        $mensaje = "<div style='background-color: #3a1c1c; border-left: 4px solid #ff4d4d; padding: 10px; margin-bottom: 20px; font-size: 14px; border-radius: 4px; color: #fff;'>¡Artículo eliminado del almacén!</div>";
    }
}

if (isset($_GET['borrar'])) {
    try {
        $stmt_img = $conexion->prepare("SELECT imagen FROM productos WHERE id = :id");
        $stmt_img->bindParam(':id', $_GET['borrar']);
        $stmt_img->execute();
        $prod = $stmt_img->fetch(PDO::FETCH_ASSOC);

        if ($prod && $prod['imagen'] !== 'imagen_generica.png') {
            $ruta = __DIR__ . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'img' . DIRECTORY_SEPARATOR . $prod['imagen'];
            clearstatcache();
            if (file_exists($ruta)) { @unlink($ruta); }
        }

        $sql = "DELETE FROM productos WHERE id = :id";
        $stmt = $conexion->prepare($sql);
        $stmt->bindParam(':id', $_GET['borrar']);
        $stmt->execute();
        
        header("Location: inventario.php?exito=borrado");
        exit;
    } catch(PDOException $e) {
        $mensaje = "<div style='color: #ff4d4d; margin-bottom: 15px;'>Error al borrar: " . $e->getMessage() . "</div>";
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['guardar_producto'])) {
    $nombre = trim($_POST['nombre']);
    $descripcion = trim($_POST['descripcion']);
    $precio = $_POST['precio'];
    $stock = $_POST['stock'];
    $nombre_imagen = 'imagen_generica.png';

    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
        $tmp = $_FILES['foto']['tmp_name'];
        $ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
        $permitidos = ['jpg', 'jpeg', 'png', 'webp'];
        if (in_array($ext, $permitidos)) {
            $nombre_imagen = uniqid('img_', true) . "." . $ext;
            $ruta = __DIR__ . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'img' . DIRECTORY_SEPARATOR . $nombre_imagen;
            move_uploaded_file($tmp, $ruta);
        }
    }

    if (!empty($nombre) && !empty($precio)) {
        try {
            $sql = "INSERT INTO productos (nombre, descripcion, precio, stock, imagen) VALUES (:nombre, :descripcion, :precio, :stock, :imagen)";
            $stmt = $conexion->prepare($sql);
            $stmt->execute([':nombre' => $nombre, ':descripcion' => $descripcion, ':precio' => $precio, ':stock' => $stock, ':imagen' => $nombre_imagen]);
            
            header("Location: inventario.php?exito=creado");
            exit;
        } catch(PDOException $e) { $mensaje = "<div style='color: #ff4d4d;'>Error: " . $e->getMessage() . "</div>"; }
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['actualizar_producto'])) {
    $id_editar = $_POST['id_producto'];
    $nombre = trim($_POST['nombre']);
    $descripcion = trim($_POST['descripcion']);
    $precio = $_POST['precio'];
    $stock = $_POST['stock'];
    $sql_imagen = "";
    $nueva_imagen = "";

    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
        $tmp = $_FILES['foto']['tmp_name'];
        $ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
        $permitidos = ['jpg', 'jpeg', 'png', 'webp'];

        if (in_array($ext, $permitidos)) {
            $nueva_imagen = uniqid('img_', true) . "." . $ext;
            $ruta_destino = __DIR__ . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'img' . DIRECTORY_SEPARATOR . $nueva_imagen;

            if (move_uploaded_file($tmp, $ruta_destino)) {
                $sql_imagen = ", imagen = :imagen";
                $stmt_v = $conexion->prepare("SELECT imagen FROM productos WHERE id = :id");
                $stmt_v->execute([':id' => $id_editar]);
                $old = $stmt_v->fetch(PDO::FETCH_ASSOC);

                if ($old && $old['imagen'] !== 'imagen_generica.png') {
                    $ruta_v = __DIR__ . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'img' . DIRECTORY_SEPARATOR . $old['imagen'];
                    clearstatcache();
                    if (file_exists($ruta_v)) { @unlink($ruta_v); }
                }
            }
        }
    }

    if (!empty($nombre) && !empty($precio)) {
        try {
            $sql = "UPDATE productos SET nombre = :nombre, descripcion = :descripcion, precio = :precio, stock = :stock $sql_imagen WHERE id = :id";
            $stmt = $conexion->prepare($sql);
            $params = [':nombre' => $nombre, ':descripcion' => $descripcion, ':precio' => $precio, ':stock' => $stock, ':id' => $id_editar];
            if ($sql_imagen !== "") { $params[':imagen'] = $nueva_imagen; }
            $stmt->execute($params);
            
            header("Location: inventario.php?exito=editado");
            exit;
        } catch(PDOException $e) { $mensaje = "<div style='color: #ff4d4d;'>Error: " . $e->getMessage() . "</div>"; }
    }
}

$modo_edicion = false;
$id_producto_editar = '';
$datos_editar = [];

if (isset($_GET['editar'])) {
    $modo_edicion = true;
    $id_producto_editar = $_GET['editar'];
    
    $stmt = $conexion->prepare("SELECT * FROM productos WHERE id = :id");
    $stmt->bindParam(':id', $id_producto_editar);
    $stmt->execute();
    $datos_editar = $stmt->fetch(PDO::FETCH_ASSOC);
}

$stmt_listar = $conexion->query("SELECT * FROM productos ORDER BY id DESC");
$productos = $stmt_listar->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventario | Smartpaper</title>
    <style>
        * { margin: 0; 
        padding: 0; 
        box-sizing: border-box; 
        font-family: 'Segoe UI', sans-serif; 
    }
        body { 
            background-color: #121212; 
            color: #fff; 
            display: flex; 
            min-height: 100vh; }
        .sidebar { 
            width: 250px; 
            background-color: #1e1e1e; 
            padding: 20px; 
            border-right: 1px solid #333; 
        }
        .marca-team { 
            font-size: 12px; 
            color: #888; 
            text-transform: uppercase; 
            margin-bottom: 5px; 
        }
        .logo { 
            font-size: 22px; 
            font-weight: bold; 
            margin-bottom: 40px; 
        }
        .menu a { 
            display: block; 
            color: #bbb; 
            text-decoration: none; 
            padding: 12px; 
            margin-bottom: 10px; 
            border-radius: 4px; 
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
        .contenido { 
            flex: 1; 
            padding: 40px; 
            display: flex; 
            gap: 40px; 
        }
        .bloque { 
            background-color: #1e1e1e; 
            border: 1px solid #333; 
            border-radius: 8px; 
            padding: 30px; 
        }
        .bloque-formulario { 
            flex: 1; 
            position: sticky; 
            top: 40px; 
            height: fit-content; 
        }
        .bloque-inventario { 
            flex: 2; 
        }
        h2 { 
            margin-bottom: 
            25px; 
        }
        .form-label { 
            display: block; 
            color: #888; 
            font-size: 13px; 
            text-transform: uppercase; 
            margin-bottom: 8px; 
            margin-top: 15px; 
        }
        .input-group input, .input-group textarea { 
            width: 100%; 
            padding: 12px; 
            background-color: #2a2a2a; 
            border: 1px solid #444; 
            color: #fff; 
            border-radius: 4px; 
            font-size: 14px; 
        }
        .input-group textarea { 
            resize: none; 
            height: 80px; 
        }
        .fila-input { 
            display: flex; 
            gap: 15px; 
        }
        .preview-img { 
            width: 100px; 
            height: 100px; 
            object-fit: cover; 
            border-radius: 4px; 
            border: 1px solid #333; 
            margin-bottom: 10px; 
            display: block; 
        }
        .btn-guardar { 
            width: 100%; 
            padding: 10px; 
            background-color: #fff; 
            color: #000; 
            border: none; 
            font-weight: bold; 
            cursor: pointer; 
            border-radius: 4px; 
            transition: 0.2s; 
        }
        .btn-guardar:hover { 
            background-color: #ddd; 
        }
        .btn-actualizar { 
            background-color: #4CAF50; 
            color: #fff; 
        }
        .btn-actualizar:hover { 
            background-color: #45a049; 
        }
        .btn-cancelar { 
            display: block; 
            text-align: center; 
            margin-top: 15px; 
            color: #888; 
            text-decoration: none; 
            font-size: 14px; 
        }
        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 15px; 
        }
        th, td { 
            text-align: left; 
            border-bottom: 1px solid #333; 
        }
        th { 
            color: #888; 
            text-transform: uppercase; 
            font-size: 11px; 
            padding: 10px; 
            vertical-align: bottom;
        }
        td { 
            padding: 15px 10px; 
            vertical-align: top;
        }
        tr:hover { 
            background-color: #2a2a2a; 
        }
        .acciones { 
            display: flex; 
            flex-direction: column; 
            gap: 8px; 
            justify-content: center;
        }
        .acciones a { 
            text-decoration: none; 
            padding: 6px 10px; 
            border-radius: 4px; 
            font-size: 12px; 
            font-weight: bold; 
            text-align: center; 
            box-sizing: border-box; 
            width: 100%; 
        }
        .btn-editar { 
            background-color: #2a2a2a; 
            color: #fff; 
            border: 1px solid #444; 
        }
        .btn-editar:hover { 
            background-color: #3a3a3a; 
        }
        .btn-borrar { 
            background-color: #3a1c1c; 
            color: #ff4d4d; 
            border: 1px solid #ff4d4d;
        }
        .btn-borrar:hover { 
            background-color: #4a2c2c; 
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="marca-team">Astropede Team</div>
        <div class="logo">SMARTPAPER</div>
        <div class="menu">
            <a href="dashboard.php">Panel Principal</a>
            <a href="inventario.php" class="activo">Inventario</a>
            <a href="ventas.php">Ventas</a>
            <a href="empleados.php">Personal (Admin)</a>
        </div>
        <a href="logout.php" class="menu btn-salir">Cerrar Sesión</a>
    </div>
    <div class="contenido">
        <div class="bloque bloque-formulario">
            <h2><?php echo $modo_edicion ? "Editar Artículo" : "Añadir Artículo"; ?></h2>
            <form method="POST" enctype="multipart/form-data">
                <?php if($modo_edicion): ?>
                    <input type="hidden" name="id_producto" value="<?php echo $datos_editar['id']; ?>">
                <?php endif; ?>
                <div class="input-group">
                    <label class="form-label">Nombre del Producto</label>
                    <input type="text" name="nombre" value="<?php echo $modo_edicion ? htmlspecialchars($datos_editar['nombre']) : ''; ?>" required>
                </div>
                <div class="input-group">
                    <label class="form-label">Descripción</label>
                    <textarea name="descripcion"><?php echo $modo_edicion ? htmlspecialchars($datos_editar['descripcion']) : ''; ?></textarea>
                </div>
                <div class="fila-input">
                    <div class="input-group">
                        <label class="form-label">Precio ($)</label>
                        <input type="number" name="precio" value="<?php echo $modo_edicion ? $datos_editar['price'] : ''; ?>" step="0.01" required>
                    </div>
                    <div class="input-group">
                        <label class="form-label">Stock inicial</label>
                        <input type="number" name="stock" value="<?php echo $modo_edicion ? $datos_editar['stock'] : ''; ?>" required>
                    </div>
                </div>
                <div class="input-group">
                    <label class="form-label">Imagen del producto</label>
                    <?php if($modo_edicion): ?>
                        <img src="assets/img/<?php echo htmlspecialchars($datos_editar['imagen']); ?>" alt="Foto" class="preview-img">
                    <?php endif; ?>
                    <input type="file" name="foto" accept="image/*">
                </div>
                <div style="margin-top: 30px;">
                    <?php if($modo_edicion): ?>
                        <button type="submit" name="actualizar_producto" class="btn-guardar btn-actualizar" onclick="setTimeout(() => { this.disabled = true; this.innerHTML = 'Actualizando...'; }, 10);">Actualizar Cambios</button>
                        <a href="inventario.php" class="btn-cancelar">Cancelar edición</a>
                    <?php else: ?>
                        <button type="submit" name="guardar_producto" class="btn-guardar" onclick="setTimeout(() => { this.disabled = true; this.innerHTML = 'Guardando...'; }, 10);">Guardar Producto</button>
                    <?php endif; ?>
                </div>
            </form>
        </div>
        <div class="bloque bloque-inventario">
            <h2>Gestión de Almacén</h2>
            <?php echo $mensaje; ?>
            <table>
                <thead>
                    <tr>
                        <th style="width: 5%">ID</th>
                        <th style="width: 50%">Producto</th>
                        <th style="width: 15%">Precio</th>
                        <th style="width: 15%">Stock</th>
                        <th style="width: 15%">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($productos as $p): ?>
                        <tr>
                            <td>#<?php echo $p['id']; ?></td>
                            <td>
                                <div style="display: flex; align-items: flex-start; gap: 15px;">
                                    <img src="assets/img/<?php echo htmlspecialchars($p['imagen']); ?>" alt="Foto" style="width: 60px; height: 60px; object-fit: cover; border-radius: 4px; border: 1px solid #333;">
                                    <div>
                                        <strong style="display: block; font-size: 15px; margin-bottom: 3px;"><?php echo htmlspecialchars($p['nombre']); ?></strong>
                                        <span style="color: #888; font-size: 12px; line-height: 1.4; display: block;"><?php echo htmlspecialchars($p['descripcion']); ?></span>
                                    </div>
                                </div>
                            </td>
                            <td>$<?php echo number_format($p['precio'], 2); ?></td>
                            <td><?php echo $p['stock']; ?> uds.</td>
                            <td class="acciones">
                                <a href="inventario.php?editar=<?php echo $p['id']; ?>" class="btn-editar">Editar</a>
                                <a href="inventario.php?borrar=<?php echo $p['id']; ?>" class="btn-borrar" onclick="return confirm('¿Seguro que quieres eliminar este artículo del almacén?');">Borrar</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>