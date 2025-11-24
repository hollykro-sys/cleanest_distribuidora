<?php include 'header.php'; ?>
<script>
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
</script>
<body
    <!-- CONTENEDOR PRINCIPAL -->
    <div id="page-container">
        <!-- Página de Inicio -->
        <section id="home-page" class="page active">
            <!-- CARRUSEL -->
            <div class="carousel-container">
                <div class="carousel">
                    <div class="carousel-item active">
                        <img src="imagenes/imagen1.jpg" alt="Productos de limpieza" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex'">
                        <div class="no-images">
                            <i class="fas fa-spray-can"></i>
                            <p>Productos de Calidad</p>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <img src="imagenes/imagen2.jpg" alt="Equipo de limpieza" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex'">
                        <div class="no-images">
                            <i class="fas fa-hands-bubbles"></i>
                            <p>Limpieza Profesional</p>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <img src="imagenes/imagen3.jpg" alt="Distribución" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex'">
                        <div class="no-images">
                            <i class="fas fa-truck"></i>
                            <p>Distribución Nacional</p>
                        </div>
                    </div>
                </div>
                <div class="carousel-indicators">
                    <div class="indicator active" data-index="0"></div>
                    <div class="indicator" data-index="1"></div>
                    <div class="indicator" data-index="2"></div>
                </div>
            </div>
            
                <!-- CONTENIDO PRINCIPAL -->
            <main class="main-content">
                <div class="content-container">
                    <h1>
 <div class="marquee-container">
        <div class="marquee">
            <div class="marquee-content">
                <span class="highlight">de 6:00 am a 11:59am</span>
                <span class="separator">|</span>
                <span>Exclusivo online</span>
                <span class="separator">|</span>
                <span class="highlight">¡BIENVENIDO A CLEANEST DISTRIBUIDORA!</span>
                <span class="separator">|</span>
                <span class="highlight">de 6:00 am a 11:59am</span>
                <span class="separator">|</span>
                <span>Exclusivo online</span>
                <span class="separator">|</span>
                <span class="highlight">¡Compra ya!</span>
            </div>
        </div>
    </div>
    </h1>
                    <p>Tu proveedor confiable de productos de limpieza y aseo</p>
                    
                    <div class="demo-section">
                        <h2>Acceso Rápido a Categorías</h2>
                        <div class="demo-steps">
                            <div class="step" onclick="window.location.href='aseo.php'">
    <i class="fas fa-soap"></i>
    <p>Productos de Aseo</p>
    <small>Haz clic aquí</small>
</div>

<div class="step" onclick="window.location.href='complementos.php'">
    <i class="fas fa-tools"></i>
    <p>Complementos</p>
    <small>Haz clic aquí</small>
</div>

<div class="step" onclick="window.location.href='desechables.php'">
    <i class="fas fa-toilet-paper"></i>
    <p>Productos Desechables</p>
    <small>Haz clic aquí</small>
</div>

<div class="step" onclick="window.location.href='lavado.php'">
    <i class="fas fa-tshirt"></i>
    <p>Productos de Lavado</p>
    <small>Haz clic aquí</small>
</div>

<div class="step" onclick="window.location.href='limpieza.php'">
    <i class="fas fa-broom"></i>
    <p>Productos de Limpieza</p>
    <small>Haz clic aquí</small>
</div>                                                         
                            <div class="step nav-link" data-target="aseo">
                                <i class="fas fa-soap"></i>
                                <p> </p>Productos de Aseo</p>
                                <div class="step nav-link" data-target="aseo"
                                onclick="window.location.href='aseo.php'">
                                <small> Haz clic aquí</small>
                                </div>
                                </div>

                            <div class="step nav-link" data-target="Complementos">
                                <i class="fas fa-soap"></i>
                                <p> </p>Complementos</p>
                                <div class="step nav-link" data-target="complementos"
                                onclick="window.location.href='complementos.php'">
                                <small> Haz clic aquí</small>
                                </div>
                                </div>

                            <div class="step nav-link" data-target="desechables">
                                <i class="fas fa-soap"></i>
                                <p> </p>Productos Desechables</p>
                                <div class="step nav-link" data-target="desechables"
                                onclick="window.location.href='desechables.php'">
                                <small> Haz clic aquí</small>
                            </div>
                                </div>

                            <div class="step nav-link" data-target="lavado">
                                <i class="fas fa-soap"></i>
                                <p> </p>Productos de Lavado</p>
                                <div class="step nav-link" data-target="aseo"
                                onclick="window.location.href='lavado.php'">
                                <small> Haz clic aquí</small>
                                </div>
                                </div>

                            <div class="step nav-link" data-target="limpieza">
                                <i class="fas fa-soap"></i>
                                <p> </p>Productos de Limpieza</p>
                                <div class="step nav-link" data-target="limpieza"
                                onclick="window.location.href='limpieza.php'">
                                <small> Haz clic aquí</small>
                                </div>
                                
                        </div>
                    </div>

                    <!-- SECCIÓN DE CONTATO EN INICIO -->
         
                        
                    <div class="contact-home-section">
                        <div class="content-container">
                            <div class="section-header">
                                <h2>¿Necesitas Ayuda?</h2>
                                <p>Estamos aquí para atenderte. Contáctanos y te responderemos a la brevedad.</p>
                            </div>
                            
                            <div class="contact-home-container">
                                <div class="contact-info-cards">
                                    <div class="contact-card">
                                        <div class="contact-icon">
                                            <i class="fas fa-phone"></i>
                                        </div>
                                        <h3>Teléfono</h3>
                                        <p>+6024063104</p>
                                        <small>Lunes a Viernes 8:00 AM - 6:00 PM</small>
                                    </div>
                                    
                                    <div class="contact-card">
                                        <div class="contact-icon">
                                            <i class="fas fa-envelope"></i>
                                        </div>
                                        <h3>Email</h3>
                                        <p>cleanest2016@hotmail.com</p>
                                        <small>Respondemos en menos de 24 horas</small>
                                    </div>
                                    
                                    <div class="contact-card">
                                        <div class="contact-icon">
                                            <i class="fas fa-map-marker-alt"></i>
                                        </div>
                                        <h3>Dirección</h3>
                                        <p>Cra 42A 13C-46 B/Guabal</p>
                                        <small>Cali, Colombia</small>
                                    </div>
                                    
                                    <div class="contact-card">
                                        <div class="contact-icon">
                                            <i class="fas fa-clock"></i>
                                        </div>
                                        <h3>Horario</h3>
                                        <p>Lunes a Viernes: 8AM-6PM</p>
                                        <small>Sábados: 8AM-2PM</small>
                                    </div>
                                </div>

                                 <?php
// ======================================
//  PROCESAR FORMULARIO
// ======================================
$success = false;
$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Recibir datos
    $name       = trim($_POST["name"] ?? "");
    $email      = trim($_POST["email"] ?? "");
    $subject    = trim($_POST["subject"] ?? "");
    $message    = trim($_POST["message"] ?? "");
    $newsletter = isset($_POST["newsletter"]) ? 1 : 0;

    // Validación básica
    if ($name === "")      $errors[] = "El nombre es obligatorio.";
    if ($email === "")     $errors[] = "El correo es obligatorio.";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL))  $errors[] = "Correo no válido.";
    if ($subject === "")   $errors[] = "El asunto es obligatorio.";
    if ($message === "")   $errors[] = "El mensaje es obligatorio.";

    // Si no hay errores → Guardar en la DB
    if (empty($errors)) {

        // Datos de conexión
        $servername = "localhost";
        $username   = "root";
        $password   = "";
        $dbname     = "cleanest-distribuidora";

        // Crear conexión
        $conn = new mysqli($servername, $username, $password, $dbname);

        if ($conn->connect_error) {
            die("Error de conexión: " . $conn->connect_error);
        }

        // Insertar datos de forma segura
        $stmt = $conn->prepare(
            "INSERT INTO mensajes_contacto (nombre, email, asunto, mensaje, newsletter)
             VALUES (?, ?, ?, ?, ?)"
        );

        $stmt->bind_param("ssssi", $name, $email, $subject, $message, $newsletter);

        if ($stmt->execute()) {
            $success = true;
        }

        $stmt->close();
        $conn->close();
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Formulario de Contacto</title>
<link rel="stylesheet" href="estilos.css">
</head>
<body>

<div class="contact-form-home">

    <?php if ($success): ?>
        <div id="homeSuccessMessage" class="success-message">
            <h3>¡Mensaje Enviado!</h3>
            <p>Hemos recibido tu mensaje. Te contactaremos dentro de las próximas 24 horas.</p>
        </div>
    <?php endif; ?>

    <?php if (!empty($errors)): ?>
        <div class="error-box">
            <ul>
                <?php foreach ($errors as $e): ?>
                    <li><?= $e ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST" id="contactHomeForm" class="contacto-form" autocomplete="off">

        <h3>Envíanos un Mensaje Rápido</h3>

        <div class="form-row">
            <div class="form-group">
                <label for="homeName">Nombre Completo *</label>
                <input type="text" id="homeName" name="name" required>
            </div>
            
            <div class="form-group">
                <label for="homeEmail">Email *</label>
                <input type="email" id="homeEmail" name="email" required>
            </div>
        </div>
        
        <div class="form-group">
            <label for="homeSubject">Asunto *</label>
            <select id="homeSubject" name="subject" required>
                <option value="">Selecciona un asunto</option>
                <option value="cotizacion">Solicitud de Cotización</option>
                <option value="producto">Consulta sobre Productos</option>
                <option value="soporte">Soporte Técnico</option>
                <option value="general">Consulta General</option>
                <option value="queja">Queja o Reclamo</option>
            </select>
        </div>

        <div class="form-group">
            <label for="homeMessage">Mensaje *</label>
            <textarea id="homeMessage" name="message" rows="4" required placeholder="Escribe tu mensaje aquí..."></textarea>
        </div>

        <div class="form-group">
            <label class="checkbox-label">
                <input type="checkbox" id="homeNewsletter" name="newsletter">
                Deseo recibir información sobre promociones y nuevos productos
            </label>
        </div>

        <button type="submit" class="submit-btn" id="homeSubmitBtn">
            Enviar Mensaje
        </button>
    </form>

</div>

</body>
</html>

        <!-- Página de Productos -->
        <section id="products-page" class="page">
            <div class="products-page-content">
                <!-- Breadcrumb -->
                <div class="breadcrumb">
                    <a href="#home" class="breadcrumb-home nav-link">Inicio</a>
                    <span class="breadcrumb-separator">/</span>
                    <span class="breadcrumb-current">Productos</span>
                </div>

                <!-- El contenido de productos se cargará dinámicamente aquí -->
            </div>
        </section>

        <!-- Página de Contacto -->
        <section id="contacto" class="page">
            <div class="contacto-page-content">
                <div class="page-header">
                    <h1>Contáctanos</h1>
                    <p>Estamos aquí para ayudarte. Escríbenos y te responderemos pronto.</p>
                </div>
                <div class="contacto-container">
                    <div class="contacto-info">
                        <h2><i class="fas fa-info-circle"></i> Información de Contacto</h2>
                        <div class="contacto-item">
                            <i class="fas fa-map-marker-alt"></i>
                            <div>
                                <strong>Dirección</strong>
                                <p>Cra 42A 13C-46 B/Guabal, Cali, Colombia</p>
                            </div>
                        </div>
                        <div class="contacto-item">
                            <i class="fas fa-phone"></i>
                            <div>
                                <strong>Teléfono</strong>
                                <p>+6024063104</p>
                            </div>
                        </div>
                        <div class="contacto-item">
                            <i class="fas fa-envelope"></i>
                            <div>
                                <strong>Email</strong>
                                <p>cleanest2016@hotmail.com</p>
                            </div>
                        </div>
                        <div class="contacto-item">
                            <i class="fas fa-clock"></i>
                            <div>
                                <strong>Horario de Atención</strong>
                                <p>Lunes a Viernes: 8:00 AM - 6:00 PM<br>Sábados: 8:00 AM - 2:00 PM</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="contacto-form-container">
                        <h2><i class="fas fa-paper-plane"></i> Envíanos un Mensaje</h2>
                        <form id="contactoForm" class="contacto-form">
                            <div class="form-group">
                                <label for="name">Nombre Completo *</label>
                                <input type="text" id="name" name="nombre" required>
                                <span class="error-message" id="nameError"></span>
                            </div>

                            <div class="form-group">
                                <label for="email">Email *</label>
                                <input type="email" id="email" name="correo" required>
                                <span class="error-message" id="emailError"></span>
                            </div>

                            <div class="form-group">
                                <label for="phone">Teléfono</label>
                                <input type="tel" id="phone" name="Telefono">
                                <span class="error-message" id="phoneError"></span>
                            </div>

                            <div class="form-group">
                                <label for="subject">Asunto *</label>
                                <select id="subject" name="subject" required>
                                    <option value="">Selecciona un asunto</option>
                                    <option value="cotizacion">Solicitud de Cotización</option>
                                    <option value="producto">Consulta sobre Productos</option>
                                    <option value="soporte">Soporte Técnico</option>
                                    <option value="general">Consulta General</option>
                                    <option value="queja">Queja o Reclamo</option>
                                </select>
                                <span class="error-message" id="subjectError"></span>
                            </div>

                            <div class="form-group">
                                <label for="message">Mensaje *</label>
                                <textarea id="message" name="message" rows="5" required placeholder="Escribe tu mensaje aquí..."></textarea>
                                <span class="error-message" id="messageError"></span>
                            </div>

                            <div class="form-group">
                                <label class="checkbox-label">
                                    <input type="checkbox" id="newsletter" name="newsletter">
                                    <span class="checkmark"></span>
                                    Deseo recibir información sobre promociones y nuevos productos
                                </label>
                            </div>

                            <button type="submit" class="submit-btn" id="submitBtn">
                                <span class="btn-text">Enviar Mensaje</span>
                                <div class="btn-loading">
                                    <div class="spinner"></div>
                                    Enviando...
                                </div>
                            </button>
                        </form>

                        <div id="successMessage" class="success-message">
                            <i class="fas fa-check-circle"></i>
                            <h3>¡Mensaje Enviado!</h3>
                            <p>Hemos recibido tu mensaje. Te contactaremos dentro de las próximas 24 horas.</p>
                            <button onclick="resetForm()" class="btn-secondary">Enviar otro mensaje</button>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

<?php include 'footer.php'; ?>