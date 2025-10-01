<?php
session_start();

// Función para cargar opiniones desde XML
function cargarOpiniones() {
    $archivo = 'data/opiniones.xml';
    if (file_exists($archivo)) {
        return simplexml_load_file($archivo);
    } else {
        // Crear archivo XML vacío si no existe
        $xml = new SimpleXMLElement('<?xml version="1.0" encoding="UTF-8"?><opiniones></opiniones>');
        $xml->asXML($archivo);
        return $xml;
    }
}

// Función para guardar opiniones en XML
function guardarOpiniones($xml) {
    $archivo = 'data/opiniones.xml';
    return $xml->asXML($archivo);
}

// Función para obtener opiniones de un producto
function obtenerOpinionesProducto($productId) {
    $xml = cargarOpiniones();
    $xpath = "//producto[@id='$productId']";
    $producto = $xml->xpath($xpath);
    
    if (empty($producto)) {
        return [];
    }
    
    $opiniones = [];
    foreach ($producto[0]->opinion as $opinion) {
        $opiniones[] = [
            'usuario' => (string)$opinion->usuario,
            'comentario' => (string)$opinion->comentario,
            'calificacion' => (int)$opinion->calificacion,
            'fecha' => (string)$opinion->fecha
        ];
    }
    
    return $opiniones;
}

// Función para agregar nueva opinión
function agregarOpinion($productId, $usuario, $comentario, $calificacion) {
    $xml = cargarOpiniones();
    
    // Buscar si el producto ya existe
    $xpath = "//producto[@id='$productId']";
    $producto = $xml->xpath($xpath);
    
    if (empty($producto)) {
        // Crear nuevo producto
        $nuevoProducto = $xml->addChild('producto');
        $nuevoProducto->addAttribute('id', $productId);
        $producto = [$nuevoProducto];
    }
    
    // Agregar nueva opinión
    $opinion = $producto[0]->addChild('opinion');
    $opinion->addChild('usuario', htmlspecialchars($usuario));
    $opinion->addChild('comentario', htmlspecialchars($comentario));
    $opinion->addChild('calificacion', $calificacion);
    $opinion->addChild('fecha', date('Y-m-d'));
    
    guardarOpiniones($xml);
    return true;
}

// Función para calcular calificación promedio
function calcularPromedioCalificacion($productId) {
    $opiniones = obtenerOpinionesProducto($productId);
    
    if (empty($opiniones)) {
        return 0;
    }
    
    $suma = array_sum(array_column($opiniones, 'calificacion'));
    return round($suma / count($opiniones), 1);
}

// Procesar formulario de nueva opinión
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['agregar_opinion'])) {
    $productId = $_POST['product_id'];
    $usuario = $_POST['usuario'];
    $comentario = $_POST['comentario'];
    $calificacion = (int)$_POST['calificacion'];
    
    if (!empty($usuario) && !empty($comentario) && $calificacion >= 1 && $calificacion <= 5) {
        agregarOpinion($productId, $usuario, $comentario, $calificacion);
        $_SESSION['mensaje'] = 'Opinión agregada exitosamente';
        $_SESSION['tipo_mensaje'] = 'success';
    } else {
        $_SESSION['mensaje'] = 'Por favor completa todos los campos correctamente';
        $_SESSION['tipo_mensaje'] = 'error';
    }
    
    header('Location: ' . $_SERVER['HTTP_REFERER']);
    exit;
}
?>
