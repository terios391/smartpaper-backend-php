<header class="header">
    <nav class="nav">
        <div class="logo_container">
            <img class="LOGO" src="assets/icons/icono4.png" alt="SmartPaper">
            <h1>SmartPaper</h1>
        </div>

        <ul class="menu">
            <li><a href="index.php">Inicio</a></li>
            <li class="menu_desplegable">
                <a href="#">Categorías ▾</a> 
                <ul class="sub_menu">
                    <li><a href="#">Escolar</a></li>
                    <li><a href="#">Oficina</a></li>
                    <li><a href="#">Arte y Manualidades</a></li>
                </ul>
            </li>
            <li><a href="#">Mis compras</a></li>
        </ul>

        <div class="acciones_derecha">
            <img src="assets/icons/favoritos.png" alt="favoritos" class="icono_accion">
            <a href="#" class="carrito_contenedor" style="text-decoration: none;">
                <img src="assets/icons/carrito.png" alt="carrito" class="icono_accion">
                <span id="contador-carrito" class="badge_carrito">0</span>
            </a>
            <a href="login_cliente.php" class="cta">Iniciar sesión</a>
        </div>
    </nav>
    <div class="search_container">
        <input type="search" placeholder="Buscar productos..." class="search_input">
        <button type="submit" class="search_btn">
            <img src="assets/icons/search-button.png" alt="Buscar" class="icono_lupa">
        </button>
    </div>
</header>