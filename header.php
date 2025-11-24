<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cleanest Distribuidora</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
   <link rel="stylesheet" href="/cleanest-distribuidora/assets/css/styles.css">
</head>
<body>
    <!-- HEADER -->
    <header class="header-compact">
        <div class="header-container">
            <div class="logo-section">
                <div class="logo-container">
                    <div class="logo">
                        <img src="imagenes/logoilustrator.svg" class="logo-image" alt="Cleanest Distribuidora">
                    </div>
                </div>
            </div>

            <div class="search-section">
                <div class="search-box">
                    <input type="text" placeholder="¿Qué estás buscando?">
                    <button class="search-button">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </div>
            <div class="actions-section">
                <div class="social-links">
                    <a href="#" class="social-link" title="Facebook">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="#" class="social-link" title="Instagram">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="#" class="social-link" title="WhatsApp">
                        <i class="fab fa-whatsapp"></i>
                    </a>
                </div>
                
                <div class="category-item">
                    <a href="contacto.php" class="category-link " data-page="contacto" style="background: var(--secondary-color); color:#0055a4; border-radius: 25px; padding: 0.5rem 1rem; margin-left: 1rem;">
                        <i class="fas fa-envelope"></i> Contáctanos
                    </a>
                </div>
                
                <div class="user-actions">
                    <a href="#" class="action-link" title="Mi Cuenta">
                        <i class="far fa-user"></i>
                    </a>
                    <a href="#" class="action-link cart-link" title="Carrito" onclick="mostrarCarrito()">
                        <i class="fas fa-shopping-cart"></i>
                        <span class="cart-badge">0</span>
                    </a>
                </div>
            </div>

            <!-- Botón menú móvil -->
            <div class="menu-toggle">
                <i class="fas fa-bars"></i>
            </div>
        </div>
        <!-- ===== CARRITO DE COMPRAS ===== -->
<div id="cart-sidebar" class="cart-sidebar">
    <div class="cart-header">
        <h3>
            <i class="fas fa-shopping-cart"></i>
            Tu Carrito de Compras
        </h3>
        <button class="close-cart" onclick="ocultarCarrito()">
            <i class="fas fa-times"></i>
        </button>
    </div>
    
    <div class="cart-content">
        <div id="cart-items" class="cart-items">
            <!-- Los productos del carrito se cargarán aquí dinámicamente -->
        </div>
        
        <div class="cart-footer">
            <div class="cart-total">
                <strong>Total: $<span id="cart-total-amount">0</span></strong>
            </div>
            <div class="cart-actions">
                <button class="btn btn-secondary" onclick="ocultarCarrito()">
                    <i class="fas fa-arrow-left"></i> Seguir Comprando
                </button>
                <button class="btn btn-primary" onclick="procesarCompra()">
                    <i class="fas fa-credit-card"></i> Proceder al Pago
                </button>
            </div>
        </div>
    </div>
</div>

<div class="cart-overlay" onclick="ocultarCarrito()"></div>
       <!-- MENÚ DE CATEGORÍAS -->
        <nav class="categories-menu">
             <div class="category-item">
                    <a href="contacto.php" class="category-link " data-page="contacto" style="background: var(--secondary-color); color:#0055a4; border-radius: 25px; padding: 0.5rem 1rem; margin-left: 1rem;">
                        <i class="fas fa-envelope"></i> Contáctanos
                    </a>
                </div>
                
                <div class="user-actions">
                    <a href="#" class="action-link" title="Mi Cuenta">
                        <i class="far fa-user"></i>
                    </a>
                    <a href="#" class="action-link cart-link" title="Carrito" onclick="mostrarCarrito()">
                        <i class="fas fa-shopping-cart"></i>
                        <span class="cart-badge">0</span>
                    </a>
                </div>
            </div>

            <!-- Botón menú móvil -->
            <div class="menu-toggle">
                <i class="fas fa-bars"></i>
            </div>
        </div>
        <!-- ===== CARRITO DE COMPRAS ===== -->
<div id="cart-sidebar" class="cart-sidebar">
    <div class="cart-header">
        <h3>
            <i class="fas fa-shopping-cart"></i>
            Tu Carrito de Compras
        </h3>
        <button class="close-cart" onclick="ocultarCarrito()">
            <i class="fas fa-times"></i>
        </button>
    </div>
    
    <div class="cart-content">
        <div id="cart-items" class="cart-items">
            <!-- Los productos del carrito se cargarán aquí dinámicamente -->
        </div>
        
        <div class="cart-footer">
            <div class="cart-total">
                <strong>Total: $<span id="cart-total-amount">0</span></strong>
            </div>
            <div class="cart-actions">
                <button class="btn btn-secondary" onclick="ocultarCarrito()">
                    <i class="fas fa-arrow-left"></i> Seguir Comprando
                </button>
                <button class="btn btn-primary" onclick="procesarCompra()">
                    <i class="fas fa-credit-card"></i> Proceder al Pago
                </button>
            </div>
        </div>
    </div>
</div>

<div class="cart-overlay" onclick="ocultarCarrito()"></div>
        <!-- MENÚ DE CATEGORÍAS -->
        <nav class="categories-menu">
            <div class="categories-container">
                <ul class="categories-list">
                    <!-- Aseo -->
                    <li class="category-item">
                        <a href="#aseo" class="category-link nav-link">
                            <i class="fas fa-soap"></i>
                            <span>Aseo</span>
                            <i class="fas fa-chevron-down dropdown-arrow"></i>
                        </a>
                        
                        <div class="dropdown-menu">
                            <div class="dropdown-content">
                                <h3>Productos de Aseo</h3>
                                <div class="dropdown-columns">
                                    <div class="dropdown-column">
                                        <h4><i class="fas fa-home"></i> Limpieza Hogar</h4>
                                        <div class="dropdown-items">
                                            <a href="#aseo" class="nav-link">
                                                <i class="fas fa-pump-soap"></i> Detergentes
                                            </a>
                                            <a href="#aseo" class="nav-link">
                                                <i class="fas fa-spray-can"></i> Desinfectantes
                                            </a>
                                            <a href="#aseo" class="nav-link">
                                                <i class="fas fa-broom"></i> Limpiadores
                                            </a>
                                        </div>
                                    </div>
                                    <div class="dropdown-column">
                                        <h4><i class="fas fa-user"></i> Cuidado Personal</h4>
                                        <div class="dropdown-items">
                                            <a href="#aseo" class="nav-link">
                                                <i class="fas fa-soap"></i> Jabones
                                            </a>
                                            <a href="#aseo" class="nav-link">
                                                <i class="fas fa-shower"></i> Shampoos
                                            </a>
                                            <a href="#aseo" class="nav-link">
                                                <i class="fas fa-tooth"></i> Pastas Dentales
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>

                    <!-- Complementos -->
                    <li class="category-item">
                        <a href="#complementos" class="category-link nav-link">
                            <i class="fas fa-tools"></i>
                            <span>Complementos</span>
                            <i class="fas fa-chevron-down dropdown-arrow"></i>
                        </a>
                        <div class="dropdown-menu">
                            <div class="dropdown-content">
                                <h3>Complementos y Accesorios</h3>
                                <div class="dropdown-columns">
                                    <div class="dropdown-column">
                                        <h4><i class="fas fa-spray-can"></i> Ambientadores</h4>
                                        <div class="dropdown-items">
                                            <a href="#complementos" class="nav-link">
                                                <i class="fas fa-spray-can"></i> Aerosoles
                                            </a>
                                            <a href="#complementos" class="nav-link">
                                                <i class="fas fa-gem"></i> Gel
                                            </a>
                                        </div>
                                    </div>
                                    <div class="dropdown-column">
                                        <h4><i class="fas fa-shopping-bag"></i> Bolsas</h4>
                                        <div class="dropdown-items">
                                            <a href="#complementos" class="nav-link">
                                                <i class="fas fa-trash"></i> Basura
                                            </a>
                                            <a href="#complementos" class="nav-link">
                                                <i class="fas fa-shopping-bag"></i> Compras
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>

                    <!-- Desechables -->
                    <li class="category-item">
                        <a href="#desechables" class="category-link nav-link">
                            <i class="fas fa-toilet-paper"></i>
                            <span>Desechables</span>
                            <i class="fas fa-chevron-down dropdown-arrow"></i>
                        </a>
                        <div class="dropdown-menu">
                            <div class="dropdown-content">
                                <h3>Productos Desechables</h3>
                                <div class="dropdown-columns">
                                    <div class="dropdown-column">
                                        <h4><i class="fas fa-toilet-paper"></i> Papel Higiénico</h4>
                                        <div class="dropdown-items">
                                            <a href="#desechables" class="nav-link">
                                                <i class="fas fa-roll"></i> Rollos
                                            </a>
                                            <a href="#desechables" class="nav-link">
                                                <i class="fas fa-box"></i> Paquetes
                                            </a>
                                        </div>
                                    </div>
                                    <div class="dropdown-column">
                                        <h4><i class="fas fa-napkin"></i> Servilletas</h4>
                                        <div class="dropdown-items">
                                            <a href="#desechables" class="nav-link">
                                                <i class="fas fa-utensils"></i> Servilletas de Mesa
                                            </a>
                                            <a href="#desechables" class="nav-link">
                                                <i class="fas fa-hands"></i> Servilletas de Mano
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>

                    <!-- Lavado -->
                    <li class="category-item">
                        <a href="#lavado" class="category-link nav-link">
                            <i class="fas fa-tshirt"></i>
                            <span>Lavado</span>
                            <i class="fas fa-chevron-down dropdown-arrow"></i>
                        </a>
                        <div class="dropdown-menu">
                            <div class="dropdown-content">
                                <h3>Productos de Lavado</h3>
                                <div class="dropdown-columns">
                                    <div class="dropdown-column">
                                        <h4><i class="fas fa-pump-soap"></i> Detergentes</h4>
                                        <div class="dropdown-items">
                                            <a href="#lavado" class="nav-link">
                                                <i class="fas fa-tshirt"></i> Detergente Líquido
                                            </a>
                                            <a href="#lavado" class="nav-link">
                                                <i class="fas fa-soap"></i> Detergente en Polvo
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>

                    <!-- Limpieza -->
                    <li class="category-item">
                        <a href="#limpieza" class="category-link nav-link">
                            <i class="fas fa-broom"></i>
                            <span>Limpieza</span>
                            <i class="fas fa-chevron-down dropdown-arrow"></i>
                        </a>
                        <div class="dropdown-menu">
                            <div class="dropdown-content">
                                <h3>Productos de Limpieza</h3>
                                <div class="dropdown-columns">
                                    <div class="dropdown-column">
                                        <h4><i class="fas fa-spray-can"></i> Limpieza General</h4>
                                        <div class="dropdown-items">
                                            <a href="#limpieza" class="nav-link">
                                                <i class="fas fa-spray-can"></i> Limpiador Multiusos
                                            </a>
                                            <a href="#limpieza" class="nav-link">
                                                <i class="fas fa-oil-can"></i> Desengrasante
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>
                </ul>
            </div>
        </nav>
    </header>

    <!-- CARRITO DE COMPRAS (SOLO UNA VEZ - MOVIDO AQUÍ) -->
    <div id="cart-sidebar" class="cart-sidebar">
        <div class="cart-header">
            <h3>
                <i class="fas fa-shopping-cart"></i>
                Tu Carrito de Compras
            </h3>
            <button class="close-cart" onclick="ocultarCarrito()">
                <i class="fas fa-times"></i>
            </button>
        </div>
        
        <div class="cart-content">
            <div id="cart-items" class="cart-items">
                <!-- Los productos del carrito se cargarán aquí dinámicamente -->
            </div>
            
            <div class="cart-footer">
                <div class="cart-total">
                    <strong>Total: $<span id="cart-total-amount">0</span></strong>
                </div>
                <div class="cart-actions">
                    <button class="btn btn-secondary" onclick="ocultarCarrito()">
                        <i class="fas fa-arrow-left"></i> Seguir Comprando
                    </button>
                    <button class="btn btn-primary" onclick="procesarCompra()">
                        <i class="fas fa-credit-card"></i> Proceder al Pago
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- OVERLAY DEL CARRITO (SOLO UNA VEZ) -->
    <div class="cart-overlay" onclick="ocultarCarrito()"></div>
        </nav>
    </header>