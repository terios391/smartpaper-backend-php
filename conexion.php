<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$host = "localhost";
$dbname = "papeleria_db";
$username = "root";
$password = "";

try{
    $conexion = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    //echo "¡Conexion exitosa al sistema de smartpaper!";

} catch (PDOException $e) {
    echo "Error critico en la conexion:" . $e->getMessage();
}
?>