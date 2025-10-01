<?php
session_start();

// Función para cargar la lista de deseos desde XML
function cargarWishlist() {
    $archivo = 'data/wishlist.xml';
    if (file_exists($archivo)) {
        return simplexml_load_file($archivo);
    } else {
        // Crear archivo XML vacío si no existe
        $xml = new SimpleXMLElement('<?xml version="1.0" encoding="UTF-8"?><wishlists></wishlists>');
        $xml->asXML($archivo);
        return $xml;
    }
}

// Función para guardar la lista de deseos en XML
function guardarWishlist($xml) {
    $archivo = 'data/wishlist.xml';
    return $xml->asXML($archivo);
}

// Función para obtener la lista de deseos de un usuario
function obtenerWishlistUsuario($userId) {
    $xml = cargarWishlist();
    $xpath = "//user[@id='$userId']";
    $usuario = $xml->xpath($xpath);
    
    if (empty($usuario)) {
        return [];
    }
    
    $items = [];
    foreach ($usuario[0]->item as $item) {
        $items[] = [
            'product_id' => (string)$item->product_id,
            'product_name' => (string)$item->product_name,
            'date_added' => (string)$item->date_added
        ];
    }
    
    return $items;
}

// Función para agregar producto a la lista de deseos
function agregarAWishlist($userId, $productId, $productName) {
    $xml = cargarWishlist();
    
    // Buscar si el usuario ya existe
    $xpath = "//user[@id='$userId']";
    $usuario = $xml->xpath($xpath);
    
    if (empty($usuario)) {
        // Crear nuevo usuario
        $nuevoUsuario = $xml->addChild('user');
        $nuevoUsuario->addAttribute('id', $userId);
        $usuario = [$nuevoUsuario];
    }
    
    // Verificar si el producto ya está en la lista
    $xpath = "//user[@id='$userId']/item[product_id='$productId']";
    $productoExistente = $xml->xpath($xpath);
    
    if (empty($productoExistente)) {
        // Agregar nuevo item
        $item = $usuario[0]->addChild('item');
        $item->addChild('product_id', $productId);
        $item->addChild('product_name', htmlspecialchars($productName));
        $item->addChild('date_added', date('Y-m-d'));
        
        guardarWishlist($xml);
        return true;
    }
    
    return false; // Ya existe
}

// Función para eliminar producto de la lista de deseos
function eliminarDeWishlist($userId, $productId) {
    $xml = cargarWishlist();
    $xpath = "//user[@id='$userId']/item[product_id='$productId']";
    $items = $xml->xpath($xpath);
    
    if (!empty($items)) {
        $dom = dom_import_simplexml($items[0]);
        $dom->parentNode->removeChild($dom);
        guardarWishlist($xml);
        return true;
    }
    
    return false;
}

// Procesar acciones AJAX
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $userId = $_POST['user_id'] ?? '';
    $productId = $_POST['product_id'] ?? '';
    $productName = $_POST['product_name'] ?? '';
    
    header('Content-Type: application/json');
    
    switch ($action) {
        case 'add':
            $resultado = agregarAWishlist($userId, $productId, $productName);
            echo json_encode(['success' => $resultado, 'message' => $resultado ? 'Agregado a lista de deseos' : 'Ya está en tu lista']);
            break;
            
        case 'remove':
            $resultado = eliminarDeWishlist($userId, $productId);
            echo json_encode(['success' => $resultado, 'message' => $resultado ? 'Eliminado de lista de deseos' : 'Error al eliminar']);
            break;
            
        case 'get':
            $items = obtenerWishlistUsuario($userId);
            echo json_encode(['success' => true, 'items' => $items]);
            break;
    }
    exit;
}
?>
