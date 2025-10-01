<?php
session_start();
require_once 'wishlist_handler.php';

// Verificar que el usuario está logueado
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}

// Tomar el id del usuario de la sesión
$userId = $_SESSION['usuario']['id'];

$wishlistItems = obtenerWishlistUsuario($userId);

// Cargar información completa de productos
$productos = [
    '1' => ['nombre' => 'JC all logos', 'precio' => 599, 'imagen' => 'img/productos/gorra_jc.jpeg'],
    '2' => ['nombre' => 'New Era alllogos', 'precio' => 899, 'imagen' => 'img/productos/gorra_ne.jpeg'],
    '3' => ['nombre' => 'Sad boyz', 'precio' => 749, 'imagen' => 'img/productos/gorra_d.jpeg'],
    '4' => ['nombre' => 'Blitz cristals', 'precio' => 649, 'imagen' => 'img/productos/gorra_b.jpeg'],
    '5' => ['nombre' => '31 Hats storm', 'precio' => 799, 'imagen' => 'img/productos/gorra_31.jpeg'],
    '6' => ['nombre' => 'Austin 3:16', 'precio' => 699, 'imagen' => 'img/productos/gorra_man.jpeg']
];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Lista de Deseos - LuchaCaps</title>
    <link rel="stylesheet" href="css/estilos.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .wishlist-container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 1rem;
        }
        .wishlist-header {
            text-align: center;
            margin-bottom: 2rem;
        }
        .wishlist-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 1.5rem;
        }
        .wishlist-item {
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            overflow: hidden;
            transition: transform 0.3s ease;
        }
        .wishlist-item:hover {
            transform: translateY(-5px);
        }
        .wishlist-item img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }
        .wishlist-info {
            padding: 1rem;
        }
        .wishlist-actions {
            display: flex;
            gap: 0.5rem;
            margin-top: 1rem;
        }
        .btn-remove {
            background: #dc3545;
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 5px;
            cursor: pointer;
        }
        .btn-buy {
            background: #28a745;
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 5px;
            cursor: pointer;
            flex: 1;
        }
        .empty-wishlist {
            text-align: center;
            padding: 3rem;
            color: #666;
        }
    </style>
</head>
<body>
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
                <div class="user-actions">
                    <a href="index.php" class="btn-ghost">← Volver a la tienda</a>
                </div>
            </div>
        </div>
    </header>

    <div class="wishlist-container">
        <div class="wishlist-header">
            <h2><i class="fas fa-heart" style="color: #e74c3c;"></i> Mi Lista de Deseos</h2>
            <p>Usuario: <strong><?php echo htmlspecialchars($userId); ?></strong></p>
        </div>

        <?php if (empty($wishlistItems)): ?>
        <div class="empty-wishlist">
            <i class="fas fa-heart-broken" style="font-size: 3rem; color: #ccc; margin-bottom: 1rem;"></i>
            <h3>Tu lista de deseos está vacía</h3>
            <p>Explora nuestro catálogo y agrega las gorras que más te gusten</p>
            <a href="index.php" class="btn-primary">Ver productos</a>
        </div>
        <?php else: ?>
        <div class="wishlist-grid">
            <?php foreach ($wishlistItems as $item): ?>
            <?php $producto = $productos[$item['product_id']] ?? null; ?>
            <?php if ($producto): ?>
            <div class="wishlist-item">
                <img src="<?php echo $producto['imagen']; ?>" alt="<?php echo $producto['nombre']; ?>">
                <div class="wishlist-info">
                    <h4><?php echo htmlspecialchars($producto['nombre']); ?></h4>
                    <p class="price">$<?php echo $producto['precio']; ?></p>
                    <p class="date-added">Agregado: <?php echo $item['date_added']; ?></p>
                    <div class="wishlist-actions">
                        <button class="btn-remove" onclick="eliminarDeWishlist('<?php echo $userId; ?>', '<?php echo $item['product_id']; ?>')">
                            <i class="fas fa-trash"></i>
                        </button>
                        <button class="btn-buy" onclick="comprarProducto('<?php echo $item['product_id']; ?>')">
                            <i class="fas fa-shopping-cart"></i> Comprar
                        </button>
                    </div>
                </div>
            </div>
            <?php endif; ?>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>

    <script>
        function eliminarDeWishlist(userId, productId) {
            if (confirm('¿Estás seguro de que quieres eliminar este producto de tu lista de deseos?')) {
                fetch('wishlist_handler.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: `action=remove&user_id=${userId}&product_id=${productId}`
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    } else {
                        alert('Error al eliminar el producto');
                    }
                });
            }
        }

        function comprarProducto(productId) {
            // Redirigir a la página principal con el producto específico
            window.location.href = `index.php#producto-${productId}`;
        }
    </script>
</body>
</html>
