<?php
session_start();
header('Content-Type: application/json');
date_default_timezone_set("America/Mexico_City");

// Datos de conexión
$host = 'localhost';
$user = 'ejasyjrp_marrongym';
$password = '{a;aI$moE,wz';
$database = 'ejasyjrp_marrongym';

// Crear conexión
$mysqli = new mysqli($host, $user, $password, $database);
if ($mysqli->connect_errno) {
    echo json_encode(['estado' => 'error', 'mensaje' => 'Error al conectar a la base de datos']);
    exit;
}

// Recibir datos
$NombreUsr = $_POST['usuario'] ?? '';
$PaswordUsr = $_POST['pswd'] ?? '';

if (empty($NombreUsr) || empty($PaswordUsr)) {
    echo json_encode(['estado' => 'error', 'mensaje' => 'Usuario y contraseña son obligatorios']);
    exit;
}

// Preparar consulta para evitar inyección SQL
$stmt = $mysqli->prepare("SELECT nombre_u, password_u, tipo_usuario FROM users WHERE nombre_u = ?");
if (!$stmt) {
    echo json_encode(['estado' => 'error', 'mensaje' => 'Error en la consulta']);
    exit;
}

$stmt->bind_param("s", $NombreUsr);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $row = $result->fetch_assoc();

    // Verificar contraseña (asumiendo que está hasheada)
    if (password_verify($PaswordUsr, $row['password_u'])) {
        // Login exitoso
        $_SESSION["usuario"] = $NombreUsr;
        $_SESSION["Enter"] = date("Y-m-j H:i:s");

        echo json_encode([
            'estado' => 'ok',
            'tipo' => $row['tipo_usuario'],
            'mensaje' => 'Login exitoso'
        ]);
    } else {
        echo json_encode(['estado' => 'error', 'mensaje' => 'Contraseña incorrecta']);
    }
} else {
    echo json_encode(['estado' => 'error', 'mensaje' => 'Usuario no encontrado']);
}

$stmt->close();
$mysqli->close();
