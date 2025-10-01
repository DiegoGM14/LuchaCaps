<?php
session_start();
require_once 'opiniones_handler.php';

$mensaje = '';
$tipo_mensaje = '';

if (isset($_SESSION['mensaje'])) {
    $mensaje = $_SESSION['mensaje'];
    $tipo_mensaje = $_SESSION['tipo_mensaje'];
    unset($_SESSION['mensaje']);
    unset($_SESSION['tipo_mensaje']);
}

$productos = [
    [
        'id' => '1',
        'nombre' => 'JC all logos',
        'precio' => 599,
        'precioOriginal' => 799,
        'imagen' => 'img/productos/gorra_jc.jpeg',
        'etiqueta' => 'Más Vendida',
        'marca' => 'JC Hats'
    ],
    [
        'id' => '2',
        'nombre' => 'New Era alllogos',
        'precio' => 899,
        'precioOriginal' => 1199,
        'imagen' => 'img/productos/gorra_ne.jpeg',
        'etiqueta' => 'Edición Limitada',
        'marca' => 'New Era'
    ],
    [
        'id' => '3',
        'nombre' => 'Sad boyz',
        'precio' => 749,
        'precioOriginal' => 999,
        'imagen' => 'img/productos/gorra_d.jpeg',
        'etiqueta' => 'Nuevo',
        'marca' => 'Dandy Hats'
    ],
    [
        'id' => '4',
        'nombre' => 'Blitz cristals',
        'precio' => 649,
        'precioOriginal' => 849,
        'imagen' => 'img/productos/gorra_b.jpeg',
        'etiqueta' => 'Exclusiva',
        'marca' => 'Blitz Hats'
    ],
    [
        'id' => '5',
        'nombre' => '31 Hats storm ',
        'precio' => 799,
        'precioOriginal' => 999,
        'imagen' => 'img/productos/gorra_31.jpeg',
        'etiqueta' => 'Legendaria',
        'marca' => '31 Hats'
    ],
    [
        'id' => '6',
        'nombre' => 'Austin 3:16',
        'precio' => 699,
        'precioOriginal' => 899,
        'imagen' => 'img/productos/gorra_man.jpeg',
        'etiqueta' => 'Clásica',
        'marca' => 'Mitchell & Ness'
    ]
];

$imagenesCarrusel = [
    [
        'imagen' => 'img/banner1.png',
        'titulo' => '¡ENTRA AL RING CON ESTILO!',
        'subtitulo' => 'Las mejores gorras del mercado'
    ],
    [
        'imagen' => 'img/banner2.png',
        'titulo' => '¡DROPS EXCLUSIVOS!',
        'subtitulo' => 'Descubre nuestros drops exclusivos'
    ],
    [
        'imagen' => 'img/banner6.jpg',
        'titulo' => '¡ENVÍO GRATIS!',
        'subtitulo' => 'En compras mayores a $1,499 pesos a todo México'
    ],
    [
        'imagen' => 'img/banner7.jpeg',
        'titulo' => '¡CALIDAD PREMIUM!',
        'subtitulo' => 'Gorras oficiales de las mejores marcas del mundo'
    ]
];

$busqueda = isset($_GET['busqueda']) ? strtolower($_GET['busqueda']) : '';
$productosFiltrados = $productos;

if (!empty($busqueda)) {
    $productosFiltrados = array_filter($productos, function($producto) use ($busqueda) {
        return strpos(strtolower($producto['nombre']), $busqueda) !== false || 
               strpos(strtolower($producto['marca']), $busqueda) !== false;
    });
}

if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = [];
}

if (isset($_POST['agregar_carrito'])) {
    $producto_id = $_POST['producto_id'];
    $producto = null;
    
    foreach ($productos as $p) {
        if ($p['id'] == $producto_id) {
            $producto = $p;
            break;
        }
    }
    
    if ($producto) {
        $encontrado = false;
        
        foreach ($_SESSION['carrito'] as &$item) {
            if ($item['id'] == $producto_id) {
                $item['cantidad']++;
                $encontrado = true;
                break;
            }
        }
        
        if (!$encontrado) {
            $_SESSION['carrito'][] = [
                'id' => $producto['id'],
                'nombre' => $producto['nombre'],
                'precio' => $producto['precio'],
                'precioOriginal' => $producto['precioOriginal'],
                'imagen' => $producto['imagen'],
                'cantidad' => 1
            ];
        }
        
        $_SESSION['mensaje'] = "{$producto['nombre']} agregado al carrito";
        $_SESSION['tipo_mensaje'] = 'success';
        header('Location: ' . $_SERVER['PHP_SELF'] . (!empty($busqueda) ? "?busqueda=$busqueda" : ''));
        exit;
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
    <title>LuchaCaps - Inicio</title>
    <link rel="stylesheet" href="css/estilos.css">
    <script src="script.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        /* Added styles for wishlist and reviews functionality */
        .product-actions {
            display: flex;
            gap: 0.5rem;
            margin-top: 1rem;
        }
        .btn-wishlist {
            background: #e74c3c;
            color: white;
            border: none;
            padding: 0.5rem;
            border-radius: 5px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .btn-wishlist:hover {
            background: #c0392b;
            transform: scale(1.05);
        }
        .btn-wishlist.active {
            background: #27ae60;
        }
        .reviews-section {
            margin-top: 2rem;
            padding: 1rem;
            background: #f8f9fa;
            border-radius: 10px;
        }
        .review-item {
            background: white;
            padding: 1rem;
            margin: 0.5rem 0;
            border-radius: 8px;
            border-left: 4px solid #007bff;
        }
        .review-header {
            display: flex;
            justify-content: between;
            align-items: center;
            margin-bottom: 0.5rem;
        }
        .review-stars {
            color: #ffc107;
        }
        .review-form {
            background: white;
            padding: 1.5rem;
            border-radius: 10px;
            margin-top: 1rem;
        }
        .form-group {
            margin-bottom: 1rem;
        }
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: bold;
        }
        .form-group input, .form-group textarea {
            width: 100%;
            padding: 0.5rem;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        .star-rating {
            display: flex;
            gap: 0.25rem;
        }
        .star-rating input {
            display: none;
        }
        .star-rating label {
            font-size: 1.5rem;
            color: #ddd;
            cursor: pointer;
            transition: color 0.2s;
        }
        .star-rating input:checked ~ label,
        .star-rating label:hover,
        .star-rating label:hover ~ label {
            color: #ffc107;
        }
        .average-rating {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 1rem;
        }
        .wishlist-link {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: #e74c3c;
            color: white;
            padding: 1rem;
            border-radius: 50px;
            text-decoration: none;
            box-shadow: 0 4px 12px rgba(0,0,0,0.3);
            z-index: 1000;
            transition: all 0.3s ease;
        }
        .wishlist-link:hover {
            background: #c0392b;
            transform: scale(1.1);
        }
    </style>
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
                            <input type="text" name="busqueda" value="<?php echo htmlspecialchars($busqueda); ?>" placeholder="Buscar gorras..." class="search-input">
                        </div>
                    </form>
                </div>

                <div class="user-actions">
                    <a href="carrito.php" class="cart-btn">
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
                        <input type="text" name="busqueda" value="<?php echo htmlspecialchars($busqueda); ?>" placeholder="Buscar gorras..." class="search-input">
                    </div>
                </form>
            </div>
        </div>
    </header>

    <section class="carousel-hero">
        <div class="carousel-container">
            <?php foreach ($imagenesCarrusel as $index => $slide): ?>
            <div class="carousel-slide <?php echo $index === 0 ? 'active' : ''; ?>">
                <img src="<?php echo $slide['imagen']; ?>" alt="Banner <?php echo $index + 1; ?>" class="carousel-image">
                <div class="carousel-overlay">
                    <div class="container">
                        <div class="carousel-content">
                            <h2 class="carousel-title"><?php echo $slide['titulo']; ?></h2>
                            <p class="carousel-subtitle"><?php echo $slide['subtitulo']; ?></p>
                            <div class="carousel-buttons">
                                <a href="#productos" class="btn-hero-primary">VER COLECCIÓN</a>
                                <a href="#envios" class="btn-hero-secondary">ENVÍO GRATIS</a>
                            </div>
                            <div class="hero-features">
                                <div class="feature">
                                    <i class="fas fa-truck"></i>
                                    <span>Envíos a todo México</span>
                                </div>
                                <div class="feature">
                                    <i class="fas fa-shield-alt"></i>
                                    <span>Calidad Garantizada</span>
                                </div>
                                <div class="feature">
                                    <i class="fas fa-star"></i>
                                    <span>Marcas Originales</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
            
            <div class="carousel-controls">
                <button class="carousel-btn carousel-prev" onclick="cambiarSlide(-1)">
                    <i class="fas fa-chevron-left"></i>
                </button>
                <button class="carousel-btn carousel-next" onclick="cambiarSlide(1)">
                    <i class="fas fa-chevron-right"></i>
                </button>
            </div>
            
            <div class="carousel-indicators">
                <?php foreach ($imagenesCarrusel as $index => $slide): ?>
                <button class="carousel-indicator <?php echo $index === 0 ? 'active' : ''; ?>" onclick="irASlide(<?php echo $index; ?>)"></button>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="brands" id="marcas">
    <div class="container">
        <h3 class="section-title">MARCAS DE CAMPEONES</h3>
        <div class="brands-grid">
            <a href="index.php?busqueda=JC+Hats" class="brand-card">
                <img src="img/marca1.jpeg" alt="JC Hats" class="brand-logo">
                <p>JC Hats</p>
            </a>
            <a href="index.php?busqueda=Dandy+Hats" class="brand-card">
                <img src="img/marca2.png" alt="Dandy Hats" class="brand-logo">
                <p>Dandy Hats</p>
            </a>
            <a href="index.php?busqueda=New+Era" class="brand-card">
                <img src="img/marca3.png" alt="New Era" class="brand-logo">
                <p>New Era</p>
            </a>
            <a href="index.php?busqueda=Blitz+Hats" class="brand-card">
                <img src="img/marca4.jpg" alt="Blitz Hats" class="brand-logo">
                <p>Blitz Hats</p>
            </a>
            <a href="index.php?busqueda=31+Hats" class="brand-card">
                <img src="img/marca5.png" alt="31 Hats" class="brand-logo">
                <p>31 Hats</p>
            </a>
            <a href="index.php?busqueda=Mitchell+%26+Ness" class="brand-card">
                <img src="img/marca6.png" alt="Mitchell & Ness" class="brand-logo">
                <p>Mitchell & Ness</p>
            </a>
        </div>
    </div>
</section>

    <section class="products" id="productos">
        <div class="container">
            <h3 class="section-title">
                <?php echo !empty($busqueda) ? "Resultados para \"$busqueda\"" : "PRODUCTOS ESTRELLA"; ?>
            </h3>
            
            <?php if (empty($productosFiltrados)): ?>
            <div class="no-results">
                <p>No se encontraron productos</p>
                <a href="index.php" class="btn-primary">Ver todos los productos</a>
            </div>
            <?php else: ?>
            <div class="products-grid">
                <?php foreach ($productosFiltrados as $producto): ?>
                <?php 
                $opiniones = obtenerOpinionesProducto($producto['id']);
                $promedio = calcularPromedioCalificacion($producto['id']);
                ?>
                <div class="product-card" id="producto-<?php echo $producto['id']; ?>">
                    <div class="product-image">
                        <img src="<?php echo htmlspecialchars($producto['imagen']); ?>" alt="<?php echo htmlspecialchars($producto['nombre']); ?>" onerror="this.style.display='none'; this.parentNode.innerHTML='<i class=\'fas fa-hat-cowboy\'></i>'">
                        <div class="product-badge"><?php echo htmlspecialchars($producto['etiqueta']); ?></div>
                    </div>
                    <div class="product-info">
                        <h4 class="product-name"><?php echo htmlspecialchars($producto['nombre']); ?></h4>
                        
                        <!-- Added average rating display -->
                        <?php if ($promedio > 0): ?>
                        <div class="average-rating">
                            <div class="review-stars">
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <i class="fas fa-star" style="color: <?php echo $i <= $promedio ? '#ffc107' : '#ddd'; ?>"></i>
                                <?php endfor; ?>
                            </div>
                            <span><?php echo $promedio; ?>/5 (<?php echo count($opiniones); ?> opiniones)</span>
                        </div>
                        <?php endif; ?>
                        
                        <div class="product-price">
                            <span class="price-current">$<?php echo $producto['precio']; ?></span>
                            <?php if (isset($producto['precioOriginal'])): ?>
                            <span class="price-original">$<?php echo $producto['precioOriginal']; ?></span>
                            <?php endif; ?>
                        </div>
                        
                        <!-- Added product actions with wishlist and cart buttons -->
                        <div class="product-actions">
                            <button type="button" class="btn-wishlist" onclick="toggleWishlist('usuario_demo', '<?php echo $producto['id']; ?>', '<?php echo htmlspecialchars($producto['nombre']); ?>')" title="Agregar a lista de deseos">
                                <i class="fas fa-heart"></i>
                            </button>
                            <form action="index.php<?php echo !empty($busqueda) ? "?busqueda=" . urlencode($busqueda) : ''; ?>" method="POST" style="flex: 1;">
                                <input type="hidden" name="producto_id" value="<?php echo $producto['id']; ?>">
                                <button type="submit" name="agregar_carrito" class="btn-add-cart" style="width: 100%;">
                                    AGREGAR AL CARRITO
                                </button>
                            </form>
                        </div>
                        
                        <!-- Added reviews section for each product -->
                        <div class="reviews-section">
                            <h5><i class="fas fa-comments"></i> Opiniones de Clientes</h5>
                            
                            <?php if (!empty($opiniones)): ?>
                                <?php foreach (array_slice($opiniones, 0, 2) as $opinion): ?>
                                <div class="review-item">
                                    <div class="review-header">
                                        <strong><?php echo htmlspecialchars($opinion['usuario']); ?></strong>
                                        <div class="review-stars">
                                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                                <i class="fas fa-star" style="color: <?php echo $i <= $opinion['calificacion'] ? '#ffc107' : '#ddd'; ?>"></i>
                                            <?php endfor; ?>
                                        </div>
                                    </div>
                                    <p><?php echo htmlspecialchars($opinion['comentario']); ?></p>
                                    <small class="text-muted"><?php echo $opinion['fecha']; ?></small>
                                </div>
                                <?php endforeach; ?>
                                
                                <?php if (count($opiniones) > 2): ?>
                                <p><small>Y <?php echo count($opiniones) - 2; ?> opiniones más...</small></p>
                                <?php endif; ?>
                            <?php else: ?>
                                <p><em>Sé el primero en opinar sobre este producto</em></p>
                            <?php endif; ?>
                            
                            <!-- Added review form -->
                            <div class="review-form">
                                <h6>Deja tu opinión</h6>
                                <form action="opiniones_handler.php" method="POST">
                                    <input type="hidden" name="product_id" value="<?php echo $producto['id']; ?>">
                                    
                                    <div class="form-group">
                                        <label for="usuario_<?php echo $producto['id']; ?>">Tu nombre:</label>
                                        <input type="text" id="usuario_<?php echo $producto['id']; ?>" name="usuario" required>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label>Calificación:</label>
                                        <div class="star-rating">
                                            <?php for ($i = 5; $i >= 1; $i--): ?>
                                            <input type="radio" id="star<?php echo $i; ?>_<?php echo $producto['id']; ?>" name="calificacion" value="<?php echo $i; ?>" required>
                                            <label for="star<?php echo $i; ?>_<?php echo $producto['id']; ?>">★</label>
                                            <?php endfor; ?>
                                        </div>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="comentario_<?php echo $producto['id']; ?>">Tu opinión:</label>
                                        <textarea id="comentario_<?php echo $producto['id']; ?>" name="comentario" rows="3" required placeholder="Comparte tu experiencia con este producto..."></textarea>
                                    </div>
                                    
                                    <button type="submit" name="agregar_opinion" class="btn-primary">Enviar Opinión</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </section>

    <section class="shipping" id="envios">
        <div class="container">
            <h3 class="section-title">ENVÍOS A TODO MÉXICO</h3>
            <div class="shipping-grid">
                <div class="shipping-card">
                    <i class="fas fa-truck"></i>
                    <h4>Envío Express</h4>
                    <p>Recibe tu gorra en 24-48 horas en GDL y área metropolitana</p>
                </div>
                <div class="shipping-card">
                    <i class="fas fa-shield-alt"></i>
                    <h4>Envío Seguro</h4>
                    <p>Empaque especial para que tu gorra llegue en perfectas condiciones</p>
                </div>
                <div class="shipping-card">
                    <i class="fas fa-star"></i>
                    <h4>Envío Gratis</h4>
                    <p>En compras mayores a $1,499 pesos en toda la República</p>
                </div>
            </div>
        </div>
    </section>

    <section class="social">
        <div class="container">
            <h3 class="section-title">SÍGUENOS EN REDES</h3>
            <p class="social-subtitle">¡Únete a la comunidad LuchaCaps y no te pierdas nuestras ofertas exclusivas!</p>
            <div class="social-links">
                <a href="https://www.instagram.com/luchacaps" target="_blank" class="social-link">
                    <img src="img/instagram1.png" alt="Instagram" class="social-icon">
                    <span>Instagram</span>
                    <small>@luchacaps</small>
                </a>
                <a href="https://www.tiktok.com/@luchacaps" target="_blank" class="social-link">
                    <img src="img/tiktok3.png" alt="TikTok" class="social-icon">
                    <span>TikTok</span>
                    <small>@luchacaps</small>
                </a>
                <a href="https://www.facebook.com/luchacapsmexico" target="_blank" class="social-link">
                    <img src="img/facebook1.png" alt="Facebook" class="social-icon">
                    <span>Facebook</span>
                    <small>LuchaCaps México</small>
                </a>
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
                        <p>Trabajo académico CETI Tonalá 2025</p>
                        <p>Diego Yahel Garcia Muciño</p>
                        <p>Ederson Alejandro Horta</p>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2025 LuchaCaps México. Todos los derechos reservados.</p>
            </div>
        </div>
    </footer>

    <!-- Added floating wishlist link -->
    <a href="mi_lista_deseos.php?user=usuario_demo" class="wishlist-link" title="Ver mi lista de deseos">
        <i class="fas fa-heart"></i>
        <span style="margin-left: 0.5rem;">Mi Lista</span>
    </a>

    <script>
        let slideActual = 0;
        const slides = document.querySelectorAll('.carousel-slide');
        const indicadores = document.querySelectorAll('.carousel-indicator');
        const totalSlides = slides.length;

        function mostrarSlide(n) {
            slides.forEach(slide => slide.classList.remove('active'));
            indicadores.forEach(indicator => indicator.classList.remove('active'));
            
            slides[n].classList.add('active');
            indicadores[n].classList.add('active');
        }

        function cambiarSlide(direccion) {
            slideActual += direccion;
            
            if (slideActual >= totalSlides) {
                slideActual = 0;
            } else if (slideActual < 0) {
                slideActual = totalSlides - 1;
            }
            
            mostrarSlide(slideActual);
        }

        function irASlide(n) {
            slideActual = n;
            mostrarSlide(slideActual);
        }

        setInterval(() => {
            cambiarSlide(1);
        }, 5000);

        document.addEventListener('keydown', (e) => {
            if (e.key === 'ArrowLeft') {
                cambiarSlide(-1);
            } else if (e.key === 'ArrowRight') {
                cambiarSlide(1);
            }
        });

        function toggleWishlist(userId, productId, productName) {
            const button = event.target.closest('.btn-wishlist');
            
            fetch('wishlist_handler.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `action=add&user_id=${userId}&product_id=${productId}&product_name=${encodeURIComponent(productName)}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    button.classList.add('active');
                    button.innerHTML = '<i class="fas fa-check"></i>';
                    
                    // Show notification
                    const notification = document.createElement('div');
                    notification.className = 'notificacion success';
                    notification.textContent = data.message;
                    document.body.appendChild(notification);
                    
                    setTimeout(() => {
                        notification.remove();
                        button.classList.remove('active');
                        button.innerHTML = '<i class="fas fa-heart"></i>';
                    }, 2000);
                } else {
                    alert(data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error al agregar a la lista de deseos');
            });
        }
    </script>
</body>
</html>
