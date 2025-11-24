// ===== SISTEMA DE NAVEGACIÓN SIMPLE Y FUNCIONAL =====
document.addEventListener('DOMContentLoaded', function() {
    initCarousel();
    initMobileMenu();
    initContactForm();
    initHomeContactForm();
    updateCartBadge();
    initProductCards();
    initNavigation();
});

// ===== SISTEMA DE NAVEGACIÓN MEJORADO =====
function initNavigation() {
    // Manejar enlaces de navegación internos
    document.querySelectorAll('a[href^="#"]').forEach(link => {
        link.addEventListener('click', function(e) {
            const href = this.getAttribute('href');
            if (href === '#home' || href === '#') {
                e.preventDefault();
                window.location.href = 'index.php';
            }
        });
    });
}

// ===== SISTEMA DE CARRITO MEJORADO =====
let cart = JSON.parse(localStorage.getItem('cleanest_cart')) || [];

function addToCart(productId, productName, productPrice, productImage = '') {
    // Buscar si el producto ya está en el carrito
    const existingItem = cart.find(item => item.id === productId);
    
    if (existingItem) {
        existingItem.quantity += 1;
    } else {
        cart.push({
            id: productId,
            name: productName,
            price: productPrice,
            image: productImage,
            quantity: 1
        });
    }
    
    // Actualizar localStorage
    localStorage.setItem('cleanest_cart', JSON.stringify(cart));
    
    // Actualizar badge
    updateCartBadge();
    
    // Efecto visual en el botón
    const button = event.target.closest('.add-to-cart-btn');
    if (button) {
        const originalHTML = button.innerHTML;
        button.innerHTML = '<i class="fas fa-check"></i> Agregado';
        button.style.background = 'var(--success-color)';
        
        setTimeout(() => {
            button.innerHTML = originalHTML;
            button.style.background = '';
        }, 1500);
    }
    
    showNotification(`✅ "${productName}" agregado al carrito - ${productPrice}`);
}

function updateCartBadge() {
    const cartBadge = document.querySelector('.cart-badge');
    const totalItems = cart.reduce((total, item) => total + item.quantity, 0);
    if (cartBadge) {
        cartBadge.textContent = totalItems;
        cartBadge.style.display = totalItems > 0 ? 'flex' : 'none';
    }
}

function mostrarCarrito() {
    const cartSidebar = document.getElementById('cart-sidebar');
    const cartItems = document.getElementById('cart-items');
    
    // Crear overlay si no existe
    let overlay = document.querySelector('.cart-overlay');
    if (!overlay) {
        overlay = document.createElement('div');
        overlay.className = 'cart-overlay';
        overlay.onclick = ocultarCarrito;
        document.body.appendChild(overlay);
    }
    
    // Actualizar items del carrito
    cartItems.innerHTML = '';
    
    if (cart.length === 0) {
        cartItems.innerHTML = `
            <div style="text-align: center; color: var(--text-light); padding: 3rem 1rem;">
                <i class="fas fa-shopping-cart" style="font-size: 3rem; margin-bottom: 1rem; opacity: 0.3;"></i>
                <p>Tu carrito está vacío</p>
                <small>Agrega algunos productos para continuar</small>
            </div>
        `;
    } else {
        cart.forEach(item => {
            const cartItem = document.createElement('div');
            cartItem.className = 'cart-item';
            cartItem.innerHTML = `
                <div class="cart-item-image">
                    ${item.image ? 
                        `<img src="${item.image}" alt="${item.name}" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex'">` : 
                        ''
                    }
                    <div class="image-placeholder" style="display: ${item.image ? 'none' : 'flex'};">
                        <i class="fas fa-box"></i>
                    </div>
                </div>
                <div class="cart-item-details">
                    <div class="cart-item-name">${item.name}</div>
                    <div class="cart-item-price">${item.price}</div>
                    <div class="cart-item-quantity">
                        <button class="quantity-btn" onclick="updateQuantity(${item.id}, -1)">-</button>
                        <span>${item.quantity}</span>
                        <button class="quantity-btn" onclick="updateQuantity(${item.id}, 1)">+</button>
                    </div>
                </div>
                <button class="remove-item" onclick="removeFromCart(${item.id})" title="Eliminar producto">
                    <i class="fas fa-trash"></i>
                </button>
            `;
            cartItems.appendChild(cartItem);
        });
    }
    
    // Actualizar total
    const total = cart.reduce((sum, item) => {
        const price = parseFloat(item.price.replace('$', '').replace('.', '').replace(',', ''));
        return sum + (price * item.quantity);
    }, 0);
    
    document.getElementById('cart-total-amount').textContent = formatPrice(total);
    
    // Mostrar carrito
    cartSidebar.classList.add('active');
    overlay.classList.add('active');
    document.body.style.overflow = 'hidden';
}

function formatPrice(amount) {
    return new Intl.NumberFormat('es-CO', {
        style: 'currency',
        currency: 'COP',
        minimumFractionDigits: 0
    }).format(amount).replace('COP', '$');
}

function ocultarCarrito() {
    const cartSidebar = document.getElementById('cart-sidebar');
    const overlay = document.querySelector('.cart-overlay');
    
    if (cartSidebar) cartSidebar.classList.remove('active');
    if (overlay) overlay.classList.remove('active');
    document.body.style.overflow = '';
}

function updateQuantity(productId, change) {
    const item = cart.find(item => item.id === productId);
    if (item) {
        item.quantity += change;
        if (item.quantity <= 0) {
            removeFromCart(productId);
        } else {
            localStorage.setItem('cleanest_cart', JSON.stringify(cart));
            updateCartBadge();
            mostrarCarrito();
        }
    }
}

function removeFromCart(productId) {
    cart = cart.filter(item => item.id !== productId);
    localStorage.setItem('cleanest_cart', JSON.stringify(cart));
    updateCartBadge();
    mostrarCarrito();
}

// ===== CARRUSEL AUTOMÁTICO =====
function initCarousel() {
    const carousel = document.querySelector('.carousel');
    const indicators = document.querySelectorAll('.indicator');
    const items = document.querySelectorAll('.carousel-item');
    
    if (!carousel || items.length === 0) return;
    
    let currentIndex = 0;
    let interval;

    function updateCarousel(index) {
        const translateX = -index * 100;
        carousel.style.transform = `translateX(${translateX}%)`;
        
        items.forEach((item, i) => {
            item.classList.toggle('active', i === index);
        });
        
        indicators.forEach((indicator, i) => {
            indicator.classList.toggle('active', i === index);
        });
        
        currentIndex = index;
    }

    function nextSlide() {
        const nextIndex = (currentIndex + 1) % items.length;
        updateCarousel(nextIndex);
    }

    function startCarousel() {
        interval = setInterval(nextSlide, 4000);
    }

    function stopCarousel() {
        clearInterval(interval);
    }

    indicators.forEach((indicator, index) => {
        indicator.addEventListener('click', () => {
            stopCarousel();
            updateCarousel(index);
            startCarousel();
        });
    });

    carousel.addEventListener('mouseenter', stopCarousel);
    carousel.addEventListener('mouseleave', startCarousel);

    startCarousel();
}

// ===== MENÚ MÓVIL =====
function initMobileMenu() {
    const menuToggle = document.querySelector('.menu-toggle');
    const categoriesMenu = document.querySelector('.categories-menu');
    const categoryItems = document.querySelectorAll('.category-item');

    if (menuToggle && categoriesMenu) {
        menuToggle.addEventListener('click', function(e) {
            e.stopPropagation();
            categoriesMenu.classList.toggle('active');
            this.classList.toggle('active');
        });
    }

    // Manejar dropdowns en móvil
    categoryItems.forEach(item => {
        const link = item.querySelector('.category-link');
        const dropdown = item.querySelector('.dropdown-menu');
        
        if (link && dropdown) {
            link.addEventListener('click', function(e) {
                if (window.innerWidth <= 768) {
                    e.preventDefault();
                    e.stopPropagation();
                    
                    // Cerrar otros dropdowns
                    categoryItems.forEach(otherItem => {
                        if (otherItem !== item) {
                            otherItem.classList.remove('active');
                        }
                    });
                    
                    // Alternar dropdown actual
                    item.classList.toggle('active');
                }
            });
        }
    });

    // Cerrar menú al hacer click fuera
    document.addEventListener('click', function(event) {
        if (window.innerWidth <= 768) {
            const isClickInsideMenu = event.target.closest('.categories-menu');
            const isClickInsideToggle = event.target.closest('.menu-toggle');
            
            if (!isClickInsideMenu && !isClickInsideToggle) {
                categoriesMenu.classList.remove('active');
                if (menuToggle) menuToggle.classList.remove('active');
                categoryItems.forEach(item => {
                    item.classList.remove('active');
                });
            }
        }
    });

    // Ajustar en resize
    window.addEventListener('resize', function() {
        if (window.innerWidth > 768) {
            categoriesMenu.classList.remove('active');
            if (menuToggle) menuToggle.classList.remove('active');
            categoryItems.forEach(item => {
                item.classList.remove('active');
            });
        }
    });
}

// ===== INICIALIZACIÓN DE TARJETAS DE PRODUCTO =====
function initProductCards() {
    // Agregar eventos a botones de agregar al carrito
    document.addEventListener('click', function(e) {
        if (e.target.closest('.add-to-cart-btn')) {
            const button = e.target.closest('.add-to-cart-btn');
            const productCard = button.closest('.product-card');
            
            if (productCard) {
                const productName = productCard.querySelector('h3')?.textContent || 'Producto';
                const productPrice = productCard.querySelector('.product-price')?.textContent || '$0';
                const productImage = productCard.querySelector('img')?.src || '';
                const productId = productCard.dataset.productId || Date.now();
                
                addToCart(productId, productName, productPrice, productImage);
            }
        }
    });
}

// ===== FORMULARIOS DE CONTACTO =====
function initContactForm() {
    const contactForm = document.getElementById('contactoForm');
    
    if (contactForm) {
        contactForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            if (validateContactForm(this)) {
                await submitContactForm(this);
            }
        });

        // Validación en tiempo real
        const inputs = contactForm.querySelectorAll('input, select, textarea');
        inputs.forEach(input => {
            input.addEventListener('blur', function() {
                validateField(this);
            });
            
            input.addEventListener('input', function() {
                clearError(this);
            });
        });
    }
}

function initHomeContactForm() {
    const homeContactForm = document.getElementById('contactHomeForm');
    
    if (homeContactForm) {
        homeContactForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            if (validateContactForm(this)) {
                await submitContactForm(this);
            }
        });

        // Validación en tiempo real
        const inputs = homeContactForm.querySelectorAll('input, select, textarea');
        inputs.forEach(input => {
            input.addEventListener('blur', function() {
                validateField(this);
            });
            
            input.addEventListener('input', function() {
                clearError(this);
            });
        });
    }
}

function validateContactForm(form) {
    const inputs = form.querySelectorAll('input[required], select[required], textarea[required]');
    let isValid = true;

    inputs.forEach(input => {
        if (!validateField(input)) {
            isValid = false;
        }
    });

    return isValid;
}

function validateField(field) {
    const value = field.value.trim();
    const errorElement = document.getElementById(field.id + 'Error');
    
    clearError(field);

    switch(field.type) {
        case 'text':
            if (value.length < 2) {
                showError(field, 'El nombre debe tener al menos 2 caracteres');
                return false;
            }
            break;
            
        case 'email':
            if (!isValidEmail(value)) {
                showError(field, 'Por favor ingresa un email válido');
                return false;
            }
            break;
            
        case 'tel':
            if (value && !isValidPhone(value)) {
                showError(field, 'Por favor ingresa un teléfono válido');
                return false;
            }
            break;
    }

    if (field.hasAttribute('required') && !value) {
        showError(field, 'Este campo es obligatorio');
        return false;
    }

    return true;
}

function showError(field, message) {
    const errorElement = document.getElementById(field.id + 'Error');
    if (errorElement) {
        errorElement.textContent = message;
        field.style.borderColor = 'var(--accent-color)';
    }
}

function clearError(field) {
    const errorElement = document.getElementById(field.id + 'Error');
    if (errorElement) {
        errorElement.textContent = '';
        field.style.borderColor = '';
    }
}

function isValidEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

function isValidPhone(phone) {
    const phoneRegex = /^[\+]?[0-9\s\-\(\)]{10,}$/;
    return phoneRegex.test(phone);
}

async function submitContactForm(form) {
    const submitBtn = form.querySelector('button[type="submit"]');
    const btnText = submitBtn.querySelector('.btn-text');
    const btnLoading = submitBtn.querySelector('.btn-loading');
    const successMessage = form.parentElement.querySelector('.success-message');

    // Mostrar loading
    if (btnText && btnLoading) {
        btnText.style.display = 'none';
        btnLoading.style.display = 'flex';
    }
    submitBtn.disabled = true;

    try {
        const formData = new FormData(form);
        const data = Object.fromEntries(formData.entries());
        
        // Simular envío (reemplazar con tu endpoint real)
        await simulateFormSubmission(data);
        
        // Mostrar éxito
        if (successMessage) {
            form.style.display = 'none';
            successMessage.style.display = 'block';
        } else {
            showNotification('✅ Mensaje enviado correctamente. Te contactaremos pronto.');
            form.reset();
        }
        
    } catch (error) {
        console.error('Error:', error);
        showNotification('❌ Error al enviar el mensaje. Por favor intenta nuevamente.');
    } finally {
        // Restaurar botón
        if (btnText && btnLoading) {
            btnText.style.display = 'block';
            btnLoading.style.display = 'none';
        }
        submitBtn.disabled = false;
    }
}

function simulateFormSubmission(data) {
    return new Promise((resolve) => {
        setTimeout(() => {
            console.log('Datos del formulario:', data);
            
            // Guardar en localStorage como respaldo
            let contactos = JSON.parse(localStorage.getItem('cleanest_contactos')) || [];
            contactos.push({
                ...data,
                id: Date.now(),
                fecha: new Date().toLocaleString('es-CO')
            });
            localStorage.setItem('cleanest_contactos', JSON.stringify(contactos));
            
            resolve({ success: true });
        }, 2000);
    });
}

function resetForm() {
    const form = document.getElementById('contactoForm');
    const successMessage = document.getElementById('successMessage');
    
    if (form && successMessage) {
        form.reset();
        form.style.display = 'block';
        successMessage.style.display = 'none';
        
        const errorMessages = form.querySelectorAll('.error-message');
        errorMessages.forEach(error => error.textContent = '');
    }
}

function resetHomeForm() {
    const form = document.getElementById('contactHomeForm');
    const successMessage = document.getElementById('homeSuccessMessage');
    
    if (form && successMessage) {
        form.reset();
        form.style.display = 'block';
        successMessage.style.display = 'none';
        
        const errorMessages = form.querySelectorAll('.error-message');
        errorMessages.forEach(error => error.textContent = '');
    }
}

// ===== PROCESAR COMPRA =====
async function procesarCompra() {
    if (cart.length === 0) {
        showNotification('🛒 El carrito está vacío');
        return;
    }

    try {
        // Simular procesamiento de compra
        showNotification('⏳ Procesando tu pedido...');
        
        await new Promise(resolve => setTimeout(resolve, 2000));
        
        // Mostrar resumen de compra
        const total = cart.reduce((sum, item) => {
            const price = parseFloat(item.price.replace('$', '').replace('.', '').replace(',', ''));
            return sum + (price * item.quantity);
        }, 0);
        
        const pedidoId = 'PED' + Date.now().toString().slice(-6);
        
        showNotification(`✅ Pedido #${pedidoId} procesado - Total: ${formatPrice(total)}`);
        
        // Limpiar carrito
        cart = [];
        localStorage.removeItem('cleanest_cart');
        updateCartBadge();
        ocultarCarrito();
        
    } catch (error) {
        console.error('Error:', error);
        showNotification('❌ Error al procesar el pedido. Por favor intenta nuevamente.');
    }
}

// ===== NOTIFICACIONES =====
function showNotification(message) {
    // Remover notificaciones existentes
    const existingNotifications = document.querySelectorAll('.custom-notification');
    existingNotifications.forEach(notification => {
        if (document.body.contains(notification)) {
            document.body.removeChild(notification);
        }
    });
    
    const notification = document.createElement('div');
    notification.className = 'custom-notification';
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        background: var(--primary-color);
        color: white;
        padding: 15px 20px;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        z-index: 10000;
        transform: translateX(400px);
        transition: transform 0.3s ease;
        max-width: 350px;
        word-wrap: break-word;
        font-size: 14px;
        border-left: 4px solid var(--secondary-color);
    `;
    notification.textContent = message;
    
    document.body.appendChild(notification);
    
    // Animación de entrada
    setTimeout(() => notification.style.transform = 'translateX(0)', 100);
    
    // Auto-remover después de 4 segundos
    setTimeout(() => {
        notification.style.transform = 'translateX(400px)';
        setTimeout(() => {
            if (document.body.contains(notification)) {
                document.body.removeChild(notification);
            }
        }, 300);
    }, 4000);
}

// ===== MANEJO DE IMÁGENES =====
document.addEventListener('DOMContentLoaded', function() {
    // Manejar errores de imágenes
    document.querySelectorAll('img').forEach(img => {
        img.addEventListener('error', function() {
            this.style.display = 'none';
            const placeholder = this.nextElementSibling;
            if (placeholder && placeholder.classList.contains('image-placeholder')) {
                placeholder.style.display = 'flex';
            }
        });
    });
});

// ===== FUNCIONALIDADES ADICIONALES =====
// Scroll suave para enlaces internos
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    });
});

// Efectos hover para tarjetas de producto
document.querySelectorAll('.product-card').forEach(card => {
    card.addEventListener('mouseenter', function() {
        this.style.transform = 'translateY(-5px)';
        this.style.boxShadow = '0 8px 25px rgba(0,0,0,0.15)';
    });
    
    card.addEventListener('mouseleave', function() {
        this.style.transform = 'translateY(0)';
        this.style.boxShadow = '';
    });
});

// Actualizar año en el footer
const currentYear = new Date().getFullYear();
const yearElement = document.querySelector('.footer-bottom p');
if (yearElement) {
    yearElement.textContent = yearElement.textContent.replace('2023', currentYear);
}

// ===== DIAGNÓSTICO Y DEBUG =====
function showDebugInfo() {
    console.log('=== DEBUG INFO ===');
    console.log('Carrito:', cart);
    console.log('Contactos guardados:', JSON.parse(localStorage.getItem('cleanest_contactos') || '[]'));
    console.log('User Agent:', navigator.userAgent);
    console.log('Viewport:', window.innerWidth + 'x' + window.innerHeight);
}

// Agregar botón de diagnóstico en desarrollo
if (window.location.hostname === 'localhost' || window.location.hostname === '127.0.0.1') {
    document.addEventListener('DOMContentLoaded', function() {
        const debugBtn = document.createElement('button');
        debugBtn.innerHTML = '🐛 Debug';
        debugBtn.style.cssText = `
            position: fixed;
            bottom: 20px;
            left: 20px;
            z-index: 10000;
            padding: 10px 15px;
            background: #ff6b6b;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 12px;
            opacity: 0.7;
        `;
        debugBtn.onclick = showDebugInfo;
        document.body.appendChild(debugBtn);
    });
}
// Configuración global
const CONFIG = {
    baseUrl: window.location.origin,
    apiUrl: window.location.origin + '/php/',
    assetsUrl: window.location.origin + '/assets/',
    imagesUrl: window.location.origin + '/imagenes/'
};

// En las funciones que usan AJAX, actualizar las URLs:
async function saveContactToDatabase(data) {
    try {
        const response = await fetch(CONFIG.apiUrl + 'guardar_contacto.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify(data)
        });
        return await response.json();
    } catch (error) {
        console.error('Error al conectar con la base de datos:', error);
        return { success: false, message: 'Error de conexión' };
    }
}

// En las rutas de imágenes:
function getProductImagePath(categoria, imagen) {
    return `${CONFIG.imagesUrl}productos/${categoria}/${imagen}`;
// Manejo del formulario de contacto con API REST
document.addEventListener('DOMContentLoaded', function() {
    // Formulario de la página de inicio
    const homeForm = document.getElementById('contactHomeForm');
    if (homeForm) {
        homeForm.addEventListener('submit', function(e) {
            e.preventDefault();
            enviarFormulario(this, 'homeSuccessMessage');
        });
    }

    // Formulario de la página de contacto
    const contactoForm = document.getElementById('contactoForm');
    if (contactoForm) {
        contactoForm.addEventListener('submit', function(e) {
            e.preventDefault();
            enviarFormulario(this, 'successMessage');
        });
    }

    function enviarFormulario(form, successElementId) {
        const submitBtn = form.querySelector('.submit-btn');
        const originalText = submitBtn.innerHTML;
        
        // Mostrar loading
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<div class="btn-loading">Enviando...</div>';

        // Recoger datos del formulario
        const formData = new FormData(form);
        const datos = {
            nombre: formData.get('name') || formData.get('nombre'),
            email: formData.get('email') || formData.get('correo'),
            asunto: formData.get('subject'),
            mensaje: formData.get('message'),
            newsletter: formData.get('newsletter') ? true : false
        };

        // Enviar a la API
        fetch('/api/', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify(datos)
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Mostrar mensaje de éxito
                const successElement = document.getElementById(successElementId);
                if (successElement) {
                    successElement.style.display = 'block';
                }
                form.reset();
                
                // Ocultar mensaje después de 5 segundos
                setTimeout(() => {
                    if (successElement) {
                        successElement.style.display = 'none';
                    }
                }, 5000);
            } else {
                alert('Error: ' + (data.message || 'Error desconocido'));
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error de conexión. Por favor intenta nuevamente.');
        })
        .finally(() => {
            // Restaurar botón
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
        });
    }

    // Función para resetear formulario (para el botón "Enviar otro mensaje")
    window.resetForm = function() {
        const form = document.getElementById('contactoForm');
        const successMessage = document.getElementById('successMessage');
        if (form) form.reset();
        if (successMessage) successMessage.style.display = 'none';
    };
});

}
