<?php
// test_conexion.php
// Archivo de prueba para verificar la conexión a la base de datos

// Mostrar errores en pantalla (temporal, solo para pruebas)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Incluir tu archivo de conexión
require 'conexionbd.php';

// Intentar hacer una consulta simple para probar
$result = $conexion->query("SELECT 1");

if ($result) {
    echo "✅ Conexión a la base de datos exitosa!";
} else {
    echo "❌ Error al conectar a la base de datos: " . $conexion->connect_error;
}
?>
