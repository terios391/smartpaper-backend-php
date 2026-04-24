<?php
require 'conexion.php';
$productos = [];
try{
    $stmt = $conexion->query("SELECT id, nombre, precio FROM productos WHERE stock > 0 ORDER BY id DESC");
    $productos = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {

}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmartPaper - Tienda en Línea</title>
    <link rel="stylesheet" href="global.css">
    <link rel="stylesheet" href="componentes.css">
    <link rel="stylesheet" href="index.css">
</head>
<body>
    
    <?php include 'encabezado.php'; ?>

    <section class="movs_banner">
        <a href="#">
            <img class="movs_banner" src="assets/img/banner 5.png" alt="banner promocional">
        </a>
    </section>

    <div class="container">
        <?php if(count($productos) > 0): ?>
            <?php foreach($productos as $p): ?>
                <div class="galery">
                    <button class="btn_corazon">
                        <img src="assets/icons/favoritos.png" alt="Favoritos">
                    </button>
                    <a href="#" class="img_link">
                        <img src="assets/img/imagen_generica.png" alt="Producto">
                    </a>
                    <div class="desc">
                        <p class="titulo_prod"><?php echo htmlspecialchars($p['nombre']); ?></p>
                        <p class="precio">$<?php echo number_format($p['precio'], 2); ?></p> 
                    </div>
                    <button class="btn_comprar">Comprar</button>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <h2 style="text-align: center; width: 100%; margin-top: 50px; color: #888;">Cargando nuevo inventario...</h2>
        <?php endif; ?>
    </div>

    <section class="beneficios">
        <div class="beneficio_item">
            <img src="assets/icons/delivery_truck_shipping_courier_cargo_icon_188926.svg" alt="Envío gratis">
            <div>
                <h4>Envío gratis</h4>
                <p>en compras mayores a $999.00</p>
            </div>
        </div>
        <div class="beneficio_item">
            <img src="assets/icons/vecteezy_credit-card-payment-solid-line-icon-vector-illustration_7939722.svg" alt="Pago seguro">
            <div>
                <h4>Pago 100% seguro</h4>
                <p>Tus pagos están a salvo</p>
            </div>
        </div>
        <div class="beneficio_item">
            <img src="assets/icons/support-technology-svgrepo-com.svg" alt="Soporte 24/7">
            <div>
                <h4>Soporte 24/7</h4>
                <p>Contáctanos y te guiaremos</p>
            </div>
        </div>
    </section>

    <div class="cinta_roja">
        <p>Líder Nacional en Precios Bajos</p>
    </div>

    <?php include 'pie_de_pagina.php'; ?>

</body>
</html>