<?php
session_start();

$mensaje = '';
$tipo_mensaje = '';

if (isset($_SESSION['mensaje'])) {
    $mensaje = $_SESSION['mensaje'];
    $tipo_mensaje = $_SESSION['tipo_mensaje'];
    unset($_SESSION['mensaje']);
    unset($_SESSION['tipo_mensaje']);
}

if (!isset($_SESSION['usuario'])) {
    $_SESSION['mensaje'] = 'Debes iniciar sesión para acceder a tu perfil';
    $_SESSION['tipo_mensaje'] = 'error';
    header('Location: login.php');
    exit;
}

$usuario = $_SESSION['usuario'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['actualizar_perfil'])) {
        $nombre = $_POST['nombre'] ?? $usuario['nombre'];
        $email = $_POST['email'] ?? $usuario['email'];
        $telefono = $_POST['telefono'] ?? $usuario['telefono'];
        $direccion = $_POST['direccion'] ?? $usuario['direccion'];
        
        $_SESSION['usuario'] = [
            'id' => $usuario['id'],
            'nombre' => $nombre,
            'email' => $email,
            'telefono' => $telefono,
            'direccion' => $direccion
        ];
        
        $mensaje = 'Perfil actualizado correctamente';
        $tipo_mensaje = 'success';
        $usuario = $_SESSION['usuario'];
    } elseif (isset($_POST['cerrar_sesion'])) {
        session_destroy();
        header('Location: index.php');
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Mi Perfil - LuchaCaps</title>
    <link rel="stylesheet" href="css/estilos.css" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet" />
</head>
<body>
    <?php if (!empty($mensaje)): ?>
        <div class="notificacion <?php echo $tipo_mensaje; ?>">
            <?php echo $mensaje; ?>
        </div>
    <?php endif; ?>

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

                <div class="search-container">
                    <form action="index.php" method="GET">
                        <div class="search-input-container">
                            <i class="fas fa-search search-icon"></i>
                            <input type="text" name="busqueda" placeholder="Buscar gorras..." class="search-input" />
                        </div>
                    </form>
                </div>

                <div class="user-actions">
                    <div class="user-profile">
                        <a href="perfil.php" class="btn-ghost active">
                            <i class="fas fa-user"></i>
                            <span><?php echo htmlspecialchars($usuario['nombre']); ?></span>
                        </a>
                    </div>
                </div>
            </div>

            <div class="mobile-search">
                <form action="index.php" method="GET">
                    <div class="search-input-container">
                        <i class="fas fa-search search-icon"></i>
                        <input type="text" name="busqueda" placeholder="Buscar gorras..." class="search-input" />
                    </div>
                </form>
            </div>
        </div>
    </header>

    <section class="profile-page">
        <div class="container">
            <div class="profile-header">
                <h1>Mi Perfil</h1>
                <p>Gestiona tu información personal</p>
            </div>

            <div class="profile-content">
                <div class="profile-sidebar">
                    <div class="profile-menu">
                        <a href="#datos" class="profile-menu-item active" onclick="showTab('datos')">
                            <i class="fas fa-user"></i> Datos Personales
                        </a>
                        <a href="#direcciones" class="profile-menu-item" onclick="showTab('direcciones')">
                            <i class="fas fa-map-marker-alt"></i> Direcciones
                        </a>
                        <form action="perfil.php" method="POST">
                            <button type="submit" name="cerrar_sesion" class="profile-menu-item logout">
                                <i class="fas fa-sign-out-alt"></i> Cerrar Sesión
                            </button>
                        </form>
                    </div>
                </div>

                <div class="profile-main">
                    <div id="datos" class="profile-tab active">
                        <div class="profile-card">
                            <h2>Datos Personales</h2>
                            <form action="perfil.php" method="POST" class="profile-form">
                                <div class="form-group">
                                    <label for="nombre">Nombre Completo</label>
                                    <input type="text" id="nombre" name="nombre" value="<?php echo htmlspecialchars($usuario['nombre']); ?>" />
                                </div>

                                <div class="form-group">
                                    <label for="email">Email</label>
                                    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($usuario['email']); ?>" />
                                </div>

                                <div class="form-group">
                                    <label for="telefono">Teléfono</label>
                                    <input type="tel" id="telefono" name="telefono" value="<?php echo htmlspecialchars($usuario['telefono']); ?>" />
                                </div>

                                <div class="form-group">
                                    <label for="direccion">Dirección</label>
                                    <textarea id="direccion" name="direccion" rows="3"><?php echo htmlspecialchars($usuario['direccion']); ?></textarea>
                                </div>

                                <button type="submit" name="actualizar_perfil" class="btn-primary">Actualizar Datos</button>
                            </form>
                        </div>
                    </div>

                    <div id="direcciones" class="profile-tab">
                        <div class="profile-card">
                            <h2>Mis Direcciones</h2>
                            <div class="address-list">
                                <div class="address-card">
                                    <div class="address-header">
                                        <h3>Dirección Principal</h3>
                                    </div>
                                    <div class="address-body">
                                        <p><strong>Nombre:</strong> <?php echo htmlspecialchars($usuario['nombre']); ?></p>
                                        <p><strong>Dirección:</strong> <?php echo !empty($usuario['direccion']) ? htmlspecialchars($usuario['direccion']) : 'No hay dirección registrada'; ?></p>
                                        <p><strong>Teléfono:</strong> <?php echo htmlspecialchars($usuario['telefono']); ?></p>
                                    </div>
                                </div>
                                <button class="btn-primary add-address">
                                    <i class="fas fa-plus"></i> Agregar Nueva Dirección
                                </button>
                            </div>
                        </div>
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
                    <h4>SERVICIO</h4>
                    <ul>
                        <li><a href="envios.php">Envíos</a></li>
                        <li><a href="devoluciones.php">Devoluciones</a></li>
                        <li><a href="tallas.php">Tallas</a></li>
                        <li><a href="contacto.php">Contacto</a></li>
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

    <script>
        function showTab(tabId) {
            const tabs = document.querySelectorAll('.profile-tab');
            const menuItems = document.querySelectorAll('.profile-menu-item');
            
            tabs.forEach(tab => tab.classList.remove('active'));
            menuItems.forEach(item => item.classList.remove('active'));
            
            document.getElementById(tabId).classList.add('active');
            document.querySelector(`.profile-menu-item[href="#${tabId}"]`).classList.add('active');
        }
    </script>
</body>
</html>

