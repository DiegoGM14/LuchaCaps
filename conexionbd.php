<?php
// 🏆 LuchaCaps - Conexión Simple a Base de Datos
$host = "marrongym.rodokizzzdev.com";
$usuario = "ejasyjrp_marrongym";
$contrasena = '{a;aI$moE,wz';
$base_datos = "ejasyjrp_marrongym";

// Crear conexión
$conexion = new mysqli($host, $usuario, $contrasena, $base_datos);

// Verificar conexión
if ($conexion->connect_error) {
    die(json_encode([
        'estado' => 'error',
        'mensaje' => 'Error de conexión: ' . $conexion->connect_error
    ]));
}

// Configurar charset
$conexion->set_charset("utf8mb4");

// Función para limpiar datos
function limpiarDatos($data) {
    global $conexion;
    return mysqli_real_escape_string($conexion, trim($data));
}

// Función para respuesta JSON
function respuestaJSON($estado, $mensaje, $data = null) {
    $respuesta = [
        'estado' => $estado,
        'mensaje' => $mensaje
    ];
    
    if ($data !== null) {
        $respuesta['data'] = $data;
    }
    
    header('Content-Type: application/json');
    echo json_encode($respuesta);
    exit;
}
?>
