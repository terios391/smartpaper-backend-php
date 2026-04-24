<?php
require 'conexion.php';
$usuario = "julio";
$password_plana = "astropede2026";
$tipo = "admin";

$password_encriptada = password_hash ($password_plana, PASSWORD_DEFAULT);

try{
    $sql = "INSERT INTO usuarios (username, password_hash, tipo_usuario) VALUES (:username, :password, :tipo)";
    $stmt = $conexion->prepare ($sql);

    $stmt->bindParam(':username', $usuario);
    $stmt->bindParam(':password', $password_encriptada);
    $stmt->bindParam(':tipo', $tipo);

    $stmt->execute();

    echo "<h2>¡Misión cumplida!</h2>";
    echo "<p>Usuario Administrador creado en la base de datos.</p>";
    echo "<ul>";
    echo "<li><b>Usuario:</b> " . $usuario . "</li>";
    echo "<li><b>Contraseña:</b> " . $password_plana . "</li>";
    echo "</ul>";
    echo "<p style='color: red;'><b>IMPORTANTE:</b> Ve a Visual Studio Code y elimina este archivo (setup.php) de inmediato. Dejarlo vivo es un riesgo de seguridad.</p>";
    echo "<a href='index.php'>Ir al Login</a>";

} catch(PDOException $e){
    echo "Hubo un detalle: " . $e->getMessage();
}
?>