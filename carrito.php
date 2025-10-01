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

if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = [];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['actualizar_cantidad'])) {
        $id = $_POST['id'];
        $cantidad = (int)$_POST['cantidad'];
        
        if ($cantidad <= 0) {
            foreach ($_SESSION['carrito'] as $key => $item) {
                if ($item['id'] == $id) {
                    unset($_SESSION['carrito'][$key]);
                    break;
                }
            }
            $_SESSION['carrito'] = array_values($_SESSION['carrito']);
            
            $mensaje = 'Producto eliminado del carrito';
            $tipo_mensaje = 'success';
        } else {
            foreach ($_SESSION['carrito'] as &$item) {
                if ($item['id'] == $id) {
                    $item['cantidad'] = $cantidad;
                    break;
                }
            }
            
            $mensaje = 'Carrito actualizado';
            $tipo_mensaje = 'success';
        }
    } elseif (isset($_POST['eliminar_producto'])) {
        $id = $_POST['id'];
        
        foreach ($_SESSION['carrito'] as $key => $item) {
            if ($item['id'] == $id) {
                unset($_SESSION['carrito'][$key]);
                break;
            }
        }
        $_SESSION['carrito'] = array_values($_SESSION['carrito']);
        
        $mensaje = 'Producto eliminado del carrito';
        $tipo_mensaje = 'success';
    } elseif (isset($_POST['vaciar_carrito'])) {
        $_SESSION['carrito'] = [];
        
        $mensaje = 'Carrito vaciado';
        $tipo_mensaje = 'success';
    } elseif (isset($_POST['procesar_compra'])) {
        if (empty($_SESSION['carrito'])) {
            $mensaje = 'Tu carrito está vacío';
            $tipo_mensaje = 'error';
        } else {
            if (!isset($_SESSION['usuario'])) {
                $_SESSION['mensaje'] = 'Debes iniciar sesión para completar tu compra';
                $_SESSION['tipo_mensaje'] = 'error';
                header('Location: login.php');
                exit;
            } else {
                $_SESSION['mensaje'] = '¡Compra realizada con éxito!';
                $_SESSION['tipo_mensaje'] = 'success';
                $_SESSION['carrito'] = [];
                header('Location: index.php');
                exit;
            }
        }
    }
}

$total_carrito = 0;
$items_carrito = 0;

foreach ($_SESSION['carrito'] as $item) {
    $total_carrito += $item['precio'] * $item['cantidad'];
    $items_carrito += $item['cantidad'];
}

$usuario_logueado = isset($_SESSION['usuario']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carrito de Compras - LuchaCaps</title>
    <link rel="stylesheet" href="css/estilos.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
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
                        <img src="img/logo1.jpg" alt="LuchaCaps Logo" class="logo-img">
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
                            <input type="text" name="busqueda" placeholder="Buscar gorras..." class="search-input">
                        </div>
                    </form>
                </div>

                <div class="user-actions">
                    <a href="carrito.php" class="cart-btn active">
                        <i class="fas fa-shopping-cart"></i>
                        <?php if ($items_carrito > 0): ?>
                        <span class="cart-count"><?php echo $items_carrito; ?></span>
                        <?php endif; ?>
                    </a>

                    <?php if (!$usuario_logueado): ?>
                    <div class="auth-buttons">
                        <a href="login.php" class="btn-ghost">Entrar</a>
                        <a href="registro.php" class="btn-primary">Registro</a>
                    </div>
                    <?php else: ?>
                    <div class="user-profile">
                        <a href="perfil.php" class="btn-ghost">
                            <i class="fas fa-user"></i>
                            <span><?php echo htmlspecialchars($_SESSION['usuario']['nombre']); ?></span>
                        </a>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="mobile-search">
                <form action="index.php" method="GET">
                    <div class="search-input-container">
                        <i class="fas fa-search search-icon"></i>
                        <input type="text" name="busqueda" placeholder="Buscar gorras..." class="search-input">
                    </div>
                </form>
            </div>
        </div>
    </header>

    <section class="cart-page">
        <div class="container">
            <div class="cart-header">
                <h1>Tu Carrito</h1>
                <p>Revisa y modifica los productos de tu carrito</p>
            </div>

            <div class="cart-content">
                <?php if (empty($_SESSION['carrito'])): ?>
                <div class="empty-cart">
                    <i class="fas fa-shopping-cart"></i>
                    <h2>Tu carrito está vacío</h2>
                    <p>¡Agrega algunos productos para comenzar!</p>
                    <a href="index.php" class="btn-primary">Ver Productos</a>
                </div>
                <?php else: ?>
                <div class="cart-grid">
                    <div class="cart-items">
                        <div class="cart-items-header">
                            <h3>Productos (<?php echo $items_carrito; ?>)</h3>
                            <form action="carrito.php" method="POST">
                                <button type="submit" name="vaciar_carrito" class="btn-link">
                                    <i class="fas fa-trash"></i> Vaciar Carrito
                                </button>
                            </form>
                        </div>
                        
                        <?php foreach ($_SESSION['carrito'] as $item): ?>
                        <div class="cart-item">
                            <div class="item-image">
                                <img src="<?php echo htmlspecialchars($item['imagen']); ?>" alt="<?php echo htmlspecialchars($item['nombre']); ?>" onerror="this.style.display='none'; this.parentNode.innerHTML='<i class=\'fas fa-hat-cowboy\'></i>'">
                            </div>
                            <div class="item-details">
                                <h4><?php echo htmlspecialchars($item['nombre']); ?></h4>
                                <p>Precio unitario: $<?php echo $item['precio']; ?></p>
                                <?php if (isset($item['precioOriginal']) && $item['precioOriginal'] > $item['precio']): ?>
                                <p class="discount">Precio original: <span class="price-original">$<?php echo $item['precioOriginal']; ?></span></p>
                                <?php endif; ?>
                            </div>
                            <div class="item-price">
                                $<?php echo $item['precio'] * $item['cantidad']; ?>
                            </div>
                            <div class="quantity-controls">
                                <form action="carrito.php" method="POST" style="display: inline;">
                                    <input type="hidden" name="id" value="<?php echo $item['id']; ?>">
                                    <input type="hidden" name="cantidad" value="<?php echo $item['cantidad'] - 1; ?>">
                                    <button type="submit" name="actualizar_cantidad" class="quantity-btn">-</button>
                                </form>
                                
                                <input type="number" value="<?php echo $item['cantidad']; ?>" min="1" class="quantity-input" readonly>
                                
                                <form action="carrito.php" method="POST" style="display: inline;">
                                    <input type="hidden" name="id" value="<?php echo $item['id']; ?>">
                                    <input type="hidden" name="cantidad" value="<?php echo $item['cantidad'] + 1; ?>">
                                    <button type="submit" name="actualizar_cantidad" class="quantity-btn">+</button>
                                </form>
                                
                                <form action="carrito.php" method="POST" style="display: inline;">
                                    <input type="hidden" name="id" value="<?php echo $item['id']; ?>">
                                    <button type="submit" name="eliminar_producto" class="remove-btn">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="cart-summary">
                        <h3>Resumen del Pedido</h3>
                        
                        <div class="summary-row">
                            <span>Subtotal (<?php echo $items_carrito; ?> productos):</span>
                            <span>$<?php echo $total_carrito; ?></span>
                        </div>
                        
                        <div class="summary-row">
                            <span>Envío:</span>
                            <span><?php echo $total_carrito >= 1000 ? 'GRATIS' : '$150'; ?></span>
                        </div>
                        
                        <?php if ($total_carrito < 1000): ?>
                        <div class="summary-row">
                            <small>Envío gratis en compras mayores a $1,000</small>
                        </div>
                        <?php endif; ?>
                        
                        <div class="summary-row total">
                            <span>Total:</span>
                            <span>$<?php echo $total_carrito + ($total_carrito >= 1000 ? 0 : 150); ?></span>
                        </div>
                        
                        <form action="carrito.php" method="POST">
                            <button type="submit" name="procesar_compra" class="checkout-btn">
                                <?php echo $usuario_logueado ? 'PROCESAR COMPRA' : 'INICIAR SESIÓN PARA COMPRAR'; ?>
                            </button>
                        </form>
                        
                        <a href="index.php" class="continue-shopping">← Continuar Comprando</a>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <div class="footer-logo">
                        <img src="img/logo2.jpg" alt="LuchaCaps Logo" class="footer-logo-img">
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
        setTimeout(function() {
            const notificacion = document.querySelector('.notificacion');
            if (notificacion) {
                notificacion.style.opacity = '0';
                notificacion.style.transform = 'translateX(100%)';
                setTimeout(() => notificacion.remove(), 300);
            }
        }, 3000);
    </script>
</body>
</html>