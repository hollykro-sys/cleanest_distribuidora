<?php include 'header.php'; ?>

    <!-- CONTENEDOR PRINCIPAL -->
    <div id="page-container">
        <!-- Página de Limpieza -->
        <section id="limpieza-page" class="page active">
            <div class="products-page-content">
                <div class="page-header">
                    <h1><i class="fas fa-broom"></i> Productos de Limpieza</h1>
                    <p>Productos especializados para cada superficie y necesidad de limpieza</p>
                </div>

                <div class="breadcrumb">
                    <a href="index.php" class="breadcrumb-home">Inicio</a>
                    <span class="breadcrumb-separator">/</span>
                    <span class="breadcrumb-current">Limpieza</span>
                </div>

                <div class="products-grid">
                    <!-- Limpiadores Multiusos -->
                    <div class="category-section">
                        <h2><i class="fas fa-spray-can"></i> Limpiadores Multiusos</h2>
                        <div class="products-row">
                            <div class="product-card" data-product-id="limpieza-001">
                                <div class="product-image">
                                    <img src="imagenes/limpieza/limpiador-multiusos.jpg" alt="Limpiador Multiusos" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex'">
                                    <div class="image-placeholder">
                                        <i class="fas fa-spray-can"></i>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <h3>Limpiador Multiusos</h3>
                                    <p class="product-description">Para todas las superficies del hogar</p>
                                    <div class="product-price">$12.000</div>
                                    <button class="add-to-cart-btn">
                                        <i class="fas fa-cart-plus"></i> Agregar
                                    </button>
                                </div>
                            </div>

                            <div class="product-card" data-product-id="limpieza-002">
                                <div class="product-image">
                                    <img src="imagenes/limpieza/desengrasante.jpg" alt="Desengrasante" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex'">
                                    <div class="image-placeholder">
                                        <i class="fas fa-oil-can"></i>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <h3>Desengrasante</h3>
                                    <p class="product-description">Elimina grasa de cocina y hornos</p>
                                    <div class="product-price">$10.500</div>
                                    <button class="add-to-cart-btn">
                                        <i class="fas fa-cart-plus"></i> Agregar
                                    </button>
                                </div>
                            </div>

                            <div class="product-card" data-product-id="limpieza-003">
                                <div class="product-image">
                                    <img src="imagenes/limpieza/limpia-vidrios.jpg" alt="Limpiavidrios" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex'">
                                    <div class="image-placeholder">
                                        <i class="fas fa-window-restore"></i>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <h3>Limpiavidrios</h3>
                                    <p class="product-description">Sin manchas y sin rayones</p>
                                    <div class="product-price">$8.000</div>
                                    <button class="add-to-cart-btn">
                                        <i class="fas fa-cart-plus"></i> Agregar
                                    </button>
                                </div>
                            </div>

                            <div class="product-card" data-product-id="limpieza-004">
                                <div class="product-image">
                                    <img src="imagenes/limpieza/limpia-pisos.jpg" alt="Limpiapisos" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex'">
                                    <div class="image-placeholder">
                                        <i class="fas fa-floor"></i>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <h3>Limpiapisos</h3>
                                    <p class="product-description">Para todo tipo de pisos</p>
                                    <div class="product-price">$9.500</div>
                                    <button class="add-to-cart-btn">
                                        <i class="fas fa-cart-plus"></i> Agregar
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Limpieza Especializada -->
                    <div class="category-section">
                        <h2><i class="fas fa-home"></i> Limpieza Especializada</h2>
                        <div class="products-row">
                            <div class="product-card" data-product-id="limpieza-005">
                                <div class="product-image">
                                    <img src="imagenes/limpieza/limpia-banos.jpg" alt="Limpiador de Baños" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex'">
                                    <div class="image-placeholder">
                                        <i class="fas fa-toilet"></i>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <h3>Limpiador de Baños</h3>
                                    <p class="product-description">Elimina sarro y manchas</p>
                                    <div class="product-price">$8.000</div>
                                    <button class="add-to-cart-btn">
                                        <i class="fas fa-cart-plus"></i> Agregar
                                    </button>
                                </div>
                            </div>

                            <div class="product-card" data-product-id="limpieza-006">
                                <div class="product-image">
                                    <img src="imagenes/limpieza/limpia-muebles.jpg" alt="Limpiador de Muebles" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex'">
                                    <div class="image-placeholder">
                                        <i class="fas fa-couch"></i>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <h3>Limpiador de Muebles</h3>
                                    <p class="product-description">Para madera y superficies delicadas</p>
                                    <div class="product-price">$11.000</div>
                                    <button class="add-to-cart-btn">
                                        <i class="fas fa-cart-plus"></i> Agregar
                                    </button>
                                </div>
                            </div>

                            <div class="product-card" data-product-id="limpieza-007">
                                <div class="product-image">
                                    <img src="imagenes/limpieza/limpia-cocina.jpg" alt="Limpiador de Cocina" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex'">
                                    <div class="image-placeholder">
                                        <i class="fas fa-utensils"></i>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <h3>Limpiador de Cocina</h3>
                                    <p class="product-description">Especial para superficies de cocina</p>
                                    <div class="product-price">$9.000</div>
                                    <button class="add-to-cart-btn">
                                        <i class="fas fa-cart-plus"></i> Agregar
                                    </button>
                                </div>
                            </div>

                            <div class="product-card" data-product-id="limpieza-008">
                                <div class="product-image">
                                    <img src="imagenes/limpieza/limpia-alfombras.jpg" alt="Limpiador de Alfombras" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex'">
                                    <div class="image-placeholder">
                                        <i class="fas fa-rug"></i>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <h3>Limpiador de Alfombras</h3>
                                    <p class="product-description">Elimina manchas y olores</p>
                                    <div class="product-price">$13.000</div>
                                    <button class="add-to-cart-btn">
                                        <i class="fas fa-cart-plus"></i> Agregar
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Desinfectantes y Antibacteriales -->
                    <div class="category-section">
                        <h2><i class="fas fa-shield-virus"></i> Desinfectantes y Antibacteriales</h2>
                        <div class="products-row">
                            <div class="product-card" data-product-id="limpieza-009">
                                <div class="product-image">
                                    <img src="imagenes/limpieza/desinfectante-general.jpg" alt="Desinfectante General" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex'">
                                    <div class="image-placeholder">
                                        <i class="fas fa-bacteria"></i>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <h3>Desinfectante General</h3>
                                    <p class="product-description">Elimina el 99.9% de bacterias</p>
                                    <div class="product-price">$11.500</div>
                                    <button class="add-to-cart-btn">
                                        <i class="fas fa-cart-plus"></i> Agregar
                                    </button>
                                </div>
                            </div>

                            <div class="product-card" data-product-id="limpieza-010">
                                <div class="product-image">
                                    <img src="imagenes/limpieza/desinfectante-manos.jpg" alt="Desinfectante para Manos" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex'">
                                    <div class="image-placeholder">
                                        <i class="fas fa-hands-wash"></i>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <h3>Desinfectante para Manos</h3>
                                    <p class="product-description">Gel antibacterial</p>
                                    <div class="product-price">$7.000</div>
                                    <button class="add-to-cart-btn">
                                        <i class="fas fa-cart-plus"></i> Agregar
                                    </button>
                                </div>
                            </div>

                            <div class="product-card" data-product-id="limpieza-011">
                                <div class="product-image">
                                    <img src="imagenes/limpieza/desinfectante-superficies.jpg" alt="Desinfectante para Superficies" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex'">
                                    <div class="image-placeholder">
                                        <i class="fas fa-table"></i>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <h3>Desinfectante para Superficies</h3>
                                    <p class="product-description">Para mesas, puertas y más</p>
                                    <div class="product-price">$10.000</div>
                                    <button class="add-to-cart-btn">
                                        <i class="fas fa-cart-plus"></i> Agregar
                                    </button>
                                </div>
                            </div>

                            <div class="product-card" data-product-id="limpieza-012">
                                <div class="product-image">
                                    <img src="imagenes/limpieza/cloro.jpg" alt="Cloro" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex'">
                                    <div class="image-placeholder">
                                        <i class="fas fa-vial"></i>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <h3>Cloro</h3>
                                    <p class="product-description">Desinfectante y blanqueador</p>
                                    <div class="product-price">$6.500</div>
                                    <button class="add-to-cart-btn">
                                        <i class="fas fa-cart-plus"></i> Agregar
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Productos Naturales -->
                    <div class="category-section">
                        <h2><i class="fas fa-leaf"></i> Productos Naturales</h2>
                        <div class="products-row">
                            <div class="product-card" data-product-id="limpieza-013">
                                <div class="product-image">
                                    <img src="imagenes/limpieza/limpiador-natural.jpg" alt="Limpiador Natural" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex'">
                                    <div class="image-placeholder">
                                        <i class="fas fa-leaf"></i>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <h3>Limpiador Natural</h3>
                                    <p class="product-description">A base de ingredientes naturales</p>
                                    <div class="product-price">$14.000</div>
                                    <button class="add-to-cart-btn">
                                        <i class="fas fa-cart-plus"></i> Agregar
                                    </button>
                                </div>
                            </div>

                            <div class="product-card" data-product-id="limpieza-014">
                                <div class="product-image">
                                    <img src="imagenes/limpieza/vinagre-limpiador.jpg" alt="Vinagre Limpiador" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex'">
                                    <div class="image-placeholder">
                                        <i class="fas fa-wine-bottle"></i>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <h3>Vinagre Limpiador</h3>
                                    <p class="product-description">Multiusos y desinfectante natural</p>
                                    <div class="product-price">$8.500</div>
                                    <button class="add-to-cart-btn">
                                        <i class="fas fa-cart-plus"></i> Agregar
                                    </button>
                                </div>
                            </div>

                            <div class="product-card" data-product-id="limpieza-015">
                                <div class="product-image">
                                    <img src="imagenes/limpieza/jabon-natural.jpg" alt="Jabón Natural" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex'">
                                    <div class="image-placeholder">
                                        <i class="fas fa-seedling"></i>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <h3>Jabón Natural</h3>
                                    <p class="product-description">Biodegradable y ecológico</p>
                                    <div class="product-price">$12.500</div>
                                    <button class="add-to-cart-btn">
                                        <i class="fas fa-cart-plus"></i> Agregar
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

<?php include 'footer.php'; ?>