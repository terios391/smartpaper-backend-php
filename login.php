<?php
session_start();
require 'conexion.php';

$mensaje_error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = isset($_POST['username']) ? trim($_POST['username']) : "";
    $pass = isset($_POST['password']) ? trim($_POST['password']) : "";

    $sql = "SELECT id, username, password_hash, tipo_usuario FROM usuarios WHERE username = :username";
    $stmt = $conexion->prepare($sql);
    $stmt->bindParam(':username', $user);
    $stmt->execute();

    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($usuario && password_verify($pass, $usuario['password_hash'])){
        $_SESSION['usuario_id'] = $usuario['id'];
        $_SESSION['username'] = $usuario['username'];
        $_SESSION['rol'] = $usuario['tipo_usuario'];

        header("Location: dashboard.php");
        exit;
    } else {
        $mensaje_error = "Credenciales incorrectas, padrino.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Acceso | Smartpaper</title>
        <style>
            * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
            body {
                background-color: #121212;
                color: #ffffff;
                display: flex;
                justify-content: center;
                align-items: center;
                height: 100vh;
            }
            .login-container {
                background-color: #1e1e1e;
                padding: 40px;
                border-radius: 8px;
                width: 100%;
                max-width: 400px;
                box-shadow: 0 4px 15px rgba(0, 0, 0, 0.5);
                border: 1px solid #333;
            }
            .marca {
                text-align: center;
                font-size: 12px;
                letter-spacing: 2px;
                color: #888;
                margin-bottom: 5px;
                text-transform: uppercase;
            }
            h2 { text-align: center; margin-bottom: 30px; font-weight: 600; letter-spacing: 1px; }
            
            .input-group { margin-bottom: 20px; }
            .input-group label { display: block; margin-bottom: 8px; font-size: 14px; color: #bbb; }
            .input-group input {
                width: 100%;
                padding: 12px;
                background-color: #2a2a2a;
                border: 1px solid #444;
                color: #fff;
                border-radius: 4px;
                outline: none;
                transition: border-color 0.3s;
            }
            
            /* --- MAGIA DEL BOTÓN DE CONTRASEÑA --- */
            .password-wrapper {
                position: relative;
                display: flex;
                align-items: center;
            }
            /* Hacemos espacio a la derecha para que el texto no se encime con el ojito */
            .password-wrapper input {
                padding-right: 45px; 
            }
            .btn-toggle-pass {
                position: absolute;
                right: 10px;
                background: none;
                border: none;
                color: #888;
                font-size: 18px;
                cursor: pointer;
                transition: color 0.3s;
            }
            .btn-toggle-pass:hover { color: #fff; }
            /* ------------------------------------- */

            .btn-login {
                width: 100%;
                padding: 12px;
                background-color: #ffffff;
                color: #000000;
                border: none;
                border-radius: 4px;
                font-size: 16px;
                font-weight: bold;
                cursor: pointer;
                transition: background-color 0.3s, transform 0.1s;
            }
            .btn-login:hover { background-color: #e0e0e0; }
            .btn-login:active { transform: scale(0.98); }
        </style>
    </head>
    <body>
        <div class="login-container">
            <div class="marca">Astropede Team</div>
            <h2>SMARTPAPER</h2>

            <?php if($mensaje_error != ""): ?>
                <div style="background-color: #3a1c1c; border-left: 4px solid #ff4d4d; padding: 10px; margin-bottom: 20px; font-size: 14px; border-radius: 4px;">
                    <?php echo $mensaje_error; ?>
                </div>
            <?php endif; ?>

            <form action="" method="POST">
                <div class="input-group">
                    <label for="username">Usuario</label>
                    <input type="text" id="username" name="username" required autocomplete="off">
                </div>

                <div class="input-group">
                    <label for="password">Contraseña</label>
                    <div class="password-wrapper">
                        <input type="password" id="password" name="password" required>
                        <button type="button" class="btn-toggle-pass" id="toggleBtn" onclick="mostrarOcultar()">👁️</button>
                    </div>
                </div>

                <button type="submit" class="btn-login">Ingresar al Sistema</button>
            </form>
        </div>

        <script>
            function mostrarOcultar() {
                // Atrapamos la caja de texto y el botón
                const inputPass = document.getElementById("password");
                const botonOjo = document.getElementById("toggleBtn");

                // Si está oculta, la mostramos y cambiamos el ícono a un monito tapándose
                if (inputPass.type === "password") {
                    inputPass.type = "text";
                    botonOjo.textContent = "🙈";
                } else {
                    // Si ya se ve, la volvemos a ocultar
                    inputPass.type = "password";
                    botonOjo.textContent = "👁️";
                }
            }
        </script>
    </body>
</html>