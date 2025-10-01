<?php
session_start();

// Si el usuario ya está logueado, redirige (opcional)
if (isset($_SESSION['usuario'])) {
    header('Location: index.php');
    exit;
}

// Contador carrito solo si lo usas
$items_carrito = 0;
if (isset($_SESSION['carrito'])) {
    foreach ($_SESSION['carrito'] as $item) {
        $items_carrito += $item['cantidad'];
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Registro - LuchaCaps</title>
    <link rel="stylesheet" href="css/estilos.css" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet" />
</head>
<body>
    <header class="header">
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <a href="index.php">
                        <img src="img/logo1.jpg" alt="LuchaCaps Logo" class="logo-img" />
                        <div class="logo-text">
                            <h1>LuchaCaps</h1>
                            <p>Gorras de las mejores marcas</p>
                        </div>
                    </a>
                </div>

                <div class="user-actions">
                    <a href="carrito.php" class="cart-btn">
                        <i class="fas fa-shopping-cart"></i>
                        <?php if ($items_carrito > 0): ?>
                        <span class="cart-count"><?php echo $items_carrito; ?></span>
                        <?php endif; ?>
                    </a>

                    <div class="auth-buttons">
                        <a href="login.php" class="btn-ghost">Entrar</a>
                        <a href="registro.php" class="btn-primary active">Registro</a>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <section class="auth-page">
        <div class="container">
            <div class="auth-container">
                <div class="auth-header">
                    <h1>¡ÚNETE AL EQUIPO!</h1>
                </div>
                <div class="auth-body">
                    <!-- Formulario con id para JS -->
                    <form id="registerForm" method="POST" class="auth-form" novalidate>
                        <div class="form-group">
                            <label for="nombre">Nombre Completo*</label>
                            <div class="input-group">
                                <i class="fas fa-user"></i>
                                <input type="text" id="nombre" name="nombre" placeholder="Tu nombre completo" required />
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="email">Email*</label>
                            <div class="input-group">
                                <i class="fas fa-envelope"></i>
                                <input type="email" id="email" name="email" placeholder="tu@email.com" required />
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="password">Contraseña*</label>
                            <div class="input-group">
                                <i class="fas fa-lock"></i>
                                <input type="password" id="password" name="password" placeholder="••••••••" required />
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="confirmar_password">Confirmar Contraseña*</label>
                            <div class="input-group">
                                <i class="fas fa-lock"></i>
                                <input type="password" id="confirmar_password" name="confirmar_password" placeholder="••••••••" required />
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="telefono">Teléfono</label>
                            <div class="input-group">
                                <i class="fas fa-phone"></i>
                                <input type="tel" id="telefono" name="telefono" placeholder="+52 55 1234 5678" />
                            </div>
                        </div>

                        <div class="form-group checkbox-group">
                            <input type="checkbox" id="terminos" name="terminos" required />
                            <label for="terminos">Acepto los <a href="#" class="btn-link">términos y condiciones</a></label>
                        </div>

                        <button type="submit" class="btn-auth-submit">CREAR CUENTA</button>
                    </form>

                    <!-- Aquí se muestran mensajes de éxito o error -->
                    <div id="messageRegister" style="margin-top:15px;"></div>

                    <div class="auth-footer">
                        <p>¿Ya tienes cuenta?</p>
                        <a href="login.php" class="btn-link">Inicia sesión aquí</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <div class="footer-logo">
                        <img src="img/logo2.jpg" alt="LuchaCaps Logo" class="footer-logo-img" />
                        <span>LuchaCaps</span>
                    </div>
                    <p>Las mejores marcas de gorras en un solo lugar.</p>
                </div>
                <div class="footer-section">
                    <h4>PRODUCTOS</h4>
                    <ul>
                        <li><a href="index.php?busqueda=gorras cerradas">Gorras Cerradas</a></li>
                        <li><a href="index.php?busqueda=snapbacks">Snapbacks</a></li>
                        <li><a href="index.php?busqueda=limitadas">Ediciones Especiales</a></li>
                        <li><a href="index.php?busqueda=accesorios">Accesorios</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h4>CONTACTO</h4>
                    <div class="contact-info">
                        <p>📱 WhatsApp: +52 33 2567 5417</p>
                        <p>📧 info@luchacaps.mx</p>
                        <p>🕒 Lun-Vie: 9:00-18:00</p>
                        <p>🇲🇽 Envíos a todo México</p>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2025 LuchaCaps México. Todos los derechos reservados.</p>
            </div>
        </div>
    </footer>

    <!-- Aquí enlazas tu controller.js -->
    <script src="js/controller.js"></script>
</body>
</html>
