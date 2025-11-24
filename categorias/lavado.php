<?php include 'header.php'; ?>

    <!-- CONTENEDOR PRINCIPAL -->
    <div id="page-container">
        <!-- Página de Lavado -->
        <section id="lavado-page" class="page active">
            <div class="products-page-content">
                <div class="page-header">
                    <h1><i class="fas fa-tshirt"></i> Productos de Lavado</h1>
                    <p>Todo lo que necesitas para el cuidado y limpieza de tu ropa</p>
                </div>

                <div class="breadcrumb">
                    <a href="index.php" class="breadcrumb-home">Inicio</a>
                    <span class="breadcrumb-separator">/</span>
                    <span class="breadcrumb-current">Lavado</span>
                </div>

                <div class="products-grid">
                    <!-- Detergentes -->
                    <div class="category-section">
                        <h2><i class="fas fa-pump-soap"></i> Detergentes</h2>
                        <div class="products-row">
                            <div class="product-card" data-product-id="lavado-001">
                                <div class="product-image">
                                    <img src="imagenes/lavado/detergente-liquido.jpg" alt="Detergente Líquido" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex'">
                                    <div class="image-placeholder">
                                        <i class="fas fa-tshirt"></i>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <h3>Detergente Líquido</h3>
                                    <p class="product-description">Para todo tipo de telas</p>
                                    <div class="product-price">$15.000</div>
                                    <button class="add-to-cart-btn">
                                        <i class="fas fa-cart-plus"></i> Agregar
                                    </button>
                                </div>
                            </div>

                            <div class="product-card" data-product-id="lavado-002">
                                <div class="product-image">
                                    <img src="imagenes/lavado/detergente-polvo.jpg" alt="Detergente en Polvo" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex'">
                                    <div class="image-placeholder">
                                        <i class="fas fa-soap"></i>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <h3>Detergente en Polvo</h3>
                                    <p class="product-description">Elimina manchas difíciles</p>
                                    <div class="product-price">$12.000</div>
                                    <button class="add-to-cart-btn">
                                        <i class="fas fa-cart-plus"></i> Agregar
                                    </button>
                                </div>
                            </div>

                            <div class="product-card" data-product-id="lavado-003">
                                <div class="product-image">
                                    <img src="imagenes/lavado/detergente-ropa-blanca.jpg" alt="Detergente para Ropa Blanca" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex'">
                                    <div class="image-placeholder">
                                        <i class="fas fa-snowflake"></i>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <h3>Detergente Ropa Blanca</h3>
                                    <p class="product-description">Blanqueador y protector</p>
                                    <div class="product-price">$14.000</div>
                                    <button class="add-to-cart-btn">
                                        <i class="fas fa-cart-plus"></i> Agregar
                                    </button>
                                </div>
                            </div>

                            <div class="product-card" data-product-id="lavado-004">
                                <div class="product-image">
                                    <img src="imagenes/lavado/detergente-ropa-color.jpg" alt="Detergente para Ropa de Color" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex'">
                                    <div class="image-placeholder">
                                        <i class="fas fa-palette"></i>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <h3>Detergente Ropa de Color</h3>
                                    <p class="product-description">Protege los colores</p>
                                    <div class="product-price">$13.500</div>
                                    <button class="add-to-cart-btn">
                                        <i class="fas fa-cart-plus"></i> Agregar
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Suavizantes -->
                    <div class="category-section">
                        <h2><i class="fas fa-wind"></i> Suavizantes</h2>
                        <div class="products-row">
                            <div class="product-card" data-product-id="lavado-005">
                                <div class="product-image">
                                    <img src="imagenes/lavado/suavizante-tradicional.jpg" alt="Suavizante Tradicional" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex'">
                                    <div class="image-placeholder">
                                        <i class="fas fa-wind"></i>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <h3>Suavizante Tradicional</h3>
                                    <p class="product-description">Aroma fresco y duradero</p>
                                    <div class="product-price">$10.000</div>
                                    <button class="add-to-cart-btn">
                                        <i class="fas fa-cart-plus"></i> Agregar
                                    </button>
                                </div>
                            </div>

                            <div class="product-card" data-product-id="lavado-006">
                                <div class="product-image">
                                    <img src="imagenes/lavado/suavizante-concentrado.jpg" alt="Suavizante Concentrado" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex'">
                                    <div class="image-placeholder">
                                        <i class="fas fa-weight-hanging"></i>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <h3>Suavizante Concentrado</h3>
                                    <p class="product-description">Rinde hasta 3 veces más</p>
                                    <div class="product-price">$16.000</div>
                                    <button class="add-to-cart-btn">
                                        <i class="fas fa-cart-plus"></i> Agregar
                                    </button>
                                </div>
                            </div>

                            <div class="product-card" data-product-id="lavado-007">
                                <div class="product-image">
                                    <img src="imagenes/lavado/suavizante-hipoalergenico.jpg" alt="Suavizante Hipoalergénico" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex'">
                                    <div class="image-placeholder">
                                        <i class="fas fa-allergies"></i>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <h3>Suavizante Hipoalergénico</h3>
                                    <p class="product-description">Para pieles sensibles</p>
                                    <div class="product-price">$12.500</div>
                                    <button class="add-to-cart-btn">
                                        <i class="fas fa-cart-plus"></i> Agregar
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Blanqueadores y Quitamanchas -->
                    <div class="category-section">
                        <h2><i class="fas fa-magic"></i> Blanqueadores y Quitamanchas</h2>
                        <div class="products-row">
                            <div class="product-card" data-product-id="lavado-008">
                                <div class="product-image">
                                    <img src="imagenes/lavado/blanqueador-clorox.jpg" alt="Blanqueador con Cloro" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex'">
                                    <div class="image-placeholder">
                                        <i class="fas fa-spray-can"></i>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <h3>Blanqueador con Cloro</h3>
                                    <p class="product-description">Blanqueador potente</p>
                                    <div class="product-price">$8.000</div>
                                    <button class="add-to-cart-btn">
                                        <i class="fas fa-cart-plus"></i> Agregar
                                    </button>
                                </div>
                            </div>

                            <div class="product-card" data-product-id="lavado-009">
                                <div class="product-image">
                                    <img src="imagenes/lavado/blanqueador-oxigeno.jpg" alt="Blanqueador de Oxígeno" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex'">
                                    <div class="image-placeholder">
                                        <i class="fas fa-atom"></i>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <h3>Blanqueador de Oxígeno</h3>
                                    <p class="product-description">Para telas delicadas</p>
                                    <div class="product-price">$11.000</div>
                                    <button class="add-to-cart-btn">
                                        <i class="fas fa-cart-plus"></i> Agregar
                                    </button>
                                </div>
                            </div>

                            <div class="product-card" data-product-id="lavado-010">
                                <div class="product-image">
                                    <img src="imagenes/lavado/quitamanchas.jpg" alt="Quitamanchas en Spray" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex'">
                                    <div class="image-placeholder">
                                        <i class="fas fa-broom"></i>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <h3>Quitamanchas en Spray</h3>
                                    <p class="product-description">Para manchas difíciles</p>
                                    <div class="product-price">$9.500</div>
                                    <button class="add-to-cart-btn">
                                        <i class="fas fa-cart-plus"></i> Agregar
                                    </button>
                                </div>
                            </div>

                            <div class="product-card" data-product-id="lavado-011">
                                <div class="product-image">
                                    <img src="imagenes/lavado/removedor-manchas.jpg" alt="Removedor de Manchas" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex'">
                                    <div class="image-placeholder">
                                        <i class="fas fa-eraser"></i>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <h3>Removedor de Manchas</h3>
                                    <p class="product-description">Elimina manchas de grasa</p>
                                    <div class="product-price">$10.500</div>
                                    <button class="add-to-cart-btn">
                                        <i class="fas fa-cart-plus"></i> Agregar
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Productos Especializados -->
                    <div class="category-section">
                        <h2><i class="fas fa-star"></i> Productos Especializados</h2>
                        <div class="products-row">
                            <div class="product-card" data-product-id="lavado-012">
                                <div class="product-image">
                                    <img src="imagenes/lavado/jabon-lavadora.jpg" alt="Jabón para Lavadora" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex'">
                                    <div class="image-placeholder">
                                        <i class="fas fa-toolbox"></i>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <h3>Jabón para Lavadora</h3>
                                    <p class="product-description">Limpia y desinfecta</p>
                                    <div class="product-price">$7.000</div>
                                    <button class="add-to-cart-btn">
                                        <i class="fas fa-cart-plus"></i> Agregar
                                    </button>
                                </div>
                            </div>

                            <div class="product-card" data-product-id="lavado-013">
                                <div class="product-image">
                                    <img src="imagenes/lavado/perfume-ropa.jpg" alt="Perfume para Ropa" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex'">
                                    <div class="image-placeholder">
                                        <i class="fas fa-spray-can"></i>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <h3>Perfume para Ropa</h3>
                                    <p class="product-description">Aroma duradero</p>
                                    <div class="product-price">$8.500</div>
                                    <button class="add-to-cart-btn">
                                        <i class="fas fa-cart-plus"></i> Agregar
                                    </button>
                                </div>
                            </div>

                            <div class="product-card" data-product-id="lavado-014">
                                <div class="product-image">
                                    <img src="imagenes/lavado/bolas-secado.jpg" alt="Bolas de Secado" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex'">
                                    <div class="image-placeholder">
                                        <i class="fas fa-table-tennis"></i>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <h3>Bolas de Secado</h3>
                                    <p class="product-description">Suavizan y reducen tiempo</p>
                                    <div class="product-price">$12.000</div>
                                    <button class="add-to-cart-btn">
                                        <i class="fas fa-cart-plus"></i> Agregar
                                    </button>
                                </div>
                            </div>

                            <div class="product-card" data-product-id="lavado-015">
                                <div class="product-image">
                                    <img src="imagenes/lavado/toallitas-secadora.jpg" alt="Toallitas para Secadora" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex'">
                                    <div class="image-placeholder">
                                        <i class="fas fa-fan"></i>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <h3>Toallitas para Secadora</h3>
                                    <p class="product-description">Reducen estática</p>
                                    <div class="product-price">$9.000</div>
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