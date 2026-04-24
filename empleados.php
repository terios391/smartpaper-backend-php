<?php
session_start();
require 'conexion.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] !== 'admin') {
    header("Location: dashboard.php");
    exit;
}

$mensaje = "";


if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['crear_usuario'])) {
    $nuevo_user = trim($_POST['username']);
    $nueva_pass = trim($_POST['password']);
    $nuevo_rol = $_POST['tipo_usuario'];

    if (!empty($nuevo_user) && !empty($nueva_pass)) {
        try {
            $pass_encriptada = password_hash($nueva_pass, PASSWORD_DEFAULT);
            $sql = "INSERT INTO usuarios (username, password_hash, tipo_usuario) VALUES (:username, :password, :tipo)";
            $stmt = $conexion->prepare($sql);
            $stmt->bindParam(':username', $nuevo_user);
            $stmt->bindParam(':password', $pass_encriptada);
            $stmt->bindParam(':tipo', $nuevo_rol);
            $stmt->execute();

            $mensaje = "<div style='background-color: #1c3a1c; border-left: 4px solid #4CAF50; padding: 10px; margin-bottom: 20px; font-size: 14px; border-radius: 4px;'>¡Empleado registrado y listo para trabajar!</div>";
        } catch(PDOException $e) {
            $mensaje = "<div style='background-color: #3a1c1c; border-left: 4px solid #ff4d4d; padding: 10px; margin-bottom: 20px; font-size: 14px; border-radius: 4px;'>Error: El nombre de usuario ya existe o hubo un fallo de conexión.</div>";
        }
    }
}

if (isset($_GET['borrar'])) {
    $id_borrar = $_GET['borrar'];
    if ($id_borrar == $_SESSION['usuario_id']) {
        $mensaje = "<div style='background-color: #3a1c1c; border-left: 4px solid #ff4d4d; padding: 10px; margin-bottom: 20px; font-size: 14px; border-radius: 4px;'>¡Padrino, no te puedes despedir a ti mismo del sistema!</div>";
    } else {
        try {
            $stmt = $conexion->prepare("DELETE FROM usuarios WHERE id = :id");
            $stmt->bindParam(':id', $id_borrar);
            $stmt->execute();
            $mensaje = "<div style='background-color: #1c3a1c; border-left: 4px solid #4CAF50; padding: 10px; margin-bottom: 20px; font-size: 14px; border-radius: 4px;'>Acceso del empleado revocado.</div>";
        } catch(PDOException $e) {
            $mensaje = "Error al eliminar usuario.";
        }
    }
}

$empleados = [];
try {
    $stmt = $conexion->query("SELECT id, username, tipo_usuario FROM usuarios ORDER BY id ASC");
    $empleados = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    $mensaje = "Error al cargar la lista.";
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Equipo | Smartpaper</title>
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
            display: flex; flex-direction: column; 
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
            font-size: 14px; 
            color: #bbb; 
        }
        .input-group input, .input-group select { 
            width: 100%; 
            padding: 10px; 
            background-color: #2a2a2a; 
            border: 1px solid #444; 
            color: #fff; 
            border-radius: 4px; 
            outline: none; 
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
        
        .badge-admin { 
            background-color: #4CAF50; 
            color: #000; 
            padding: 3px 8px; 
            border-radius: 12px; 
            font-size: 11px; 
            font-weight: bold; 
        }
        .badge-vendedor { 
            background-color: #2196F3; 
            color: #fff; 
            padding: 3px 8px; 
            border-radius: 12px; 
            font-size: 11px; 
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
            <a href="ventas.php">Ventas</a>
            <a href="empleados.php" class="activo">Personal (Admin)</a>
        </div>
        <a href="logout.php" class="menu btn-salir">Cerrar Sesión</a>
    </div>

    <div class="contenido">
        <div class="header-top">
            <h2>Gestión de Personal</h2>
        </div>
        
        <?php echo $mensaje; ?>

        <div class="grid-container">
            <div class="panel">
                <h3 style="margin-bottom: 20px;">👤 Alta de Empleado</h3>
                <form action="empleados.php" method="POST">
                    
                    <div class="input-group">
                        <label>Nombre de Usuario</label>
                        <input type="text" name="username" required autocomplete="off">
                    </div>
                    
                    <div class="input-group">
                        <label>Contraseña de Acceso</label>
                        <input type="password" name="password" required>
                    </div>

                    <div class="input-group">
                        <label>Rol en el Sistema</label>
                        <select name="tipo_usuario" required>
                            <option value="vendedor">Vendedor (Solo caja registradora)</option>
                            <option value="admin">Administrador (Acceso total)</option>
                        </select>
                    </div>
                    
                    <button type="submit" name="crear_usuario" class="btn-guardar">Registrar en el sistema</button>
                </form>
            </div>

            <div class="panel">
                <h3 style="margin-bottom: 20px;">Plantilla Laboral</h3>
                <div style="overflow-x: auto;">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Usuario</th>
                                <th>Rol</th>
                                <th>Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($empleados as $emp): ?>
                                <tr>
                                    <td>#<?php echo $emp['id']; ?></td>
                                    <td><strong><?php echo htmlspecialchars($emp['username']); ?></strong></td>
                                    <td>
                                        <?php if($emp['tipo_usuario'] == 'admin'): ?>
                                            <span class="badge-admin">ADMINISTRADOR</span>
                                        <?php else: ?>
                                            <span class="badge-vendedor">VENDEDOR</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if($emp['id'] != $_SESSION['usuario_id']): ?>
                                            <a href="empleados.php?borrar=<?php echo $emp['id']; ?>" class="btn-borrar" onclick="return confirm('¿Dar de baja a este empleado definitivamente?');">Revocar Acceso</a>
                                        <?php else: ?>
                                            <span style="color: #888; font-size: 12px; font-style: italic;">Tú (Intocable)</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</body>
</html>