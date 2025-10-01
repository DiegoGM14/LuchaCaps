<?php
// insertbd.php
header('Content-Type: application/json');
session_start();

require_once 'conexionbd.php'; // Incluye la conexión limpia

// Recibir datos del POST
$nombre = trim($_POST['nombre'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$confirmar_password = $_POST['confirmar_password'] ?? '';
$telefono = trim($_POST['telefono'] ?? '');
$terminos = $_POST['terminos'] ?? '';

// Validaciones
$errores = [];
if (!$nombre) $errores[] = "El nombre es obligatorio.";
if (!$email) $errores[] = "El email es obligatorio.";
if ($email && !filter_var($email, FILTER_VALIDATE_EMAIL)) $errores[] = "El email no es válido.";
if (!$password) $errores[] = "La contraseña es obligatoria.";
if ($password !== $confirmar_password) $errores[] = "Las contraseñas no coinciden.";
if (!$terminos) $errores[] = "Debes aceptar los términos y condiciones.";

if ($errores) {
    echo json_encode(['estado' => 'error', 'mensajes' => $errores]);
    exit;
}

// Verificar si el email ya existe
$stmt = $conexion->prepare("SELECT id FROM usuarios WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    echo json_encode(['estado' => 'error', 'mensajes' => 'El email ya está registrado.']);
    $stmt->close();
    exit;
}
$stmt->close();

// Hashear contraseña
$hashPassword = password_hash($password, PASSWORD_DEFAULT);

// Insertar usuario
$stmt = $conexion->prepare("INSERT INTO usuarios (nombre, email, password, telefono) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $nombre, $email, $hashPassword, $telefono);

if ($stmt->execute()) {
    // Iniciar sesión directo (opcional)
    $_SESSION['usuario'] = [
        'id' => $stmt->insert_id,
        'nombre' => $nombre,
        'email' => $email,
        'telefono' => $telefono,
        'direccion' => ''
    ];
    echo json_encode(['estado' => 'ok', 'mensajes' => '¡Registro exitoso! Bienvenido a LuchaCaps']);
} else {
    echo json_encode(['estado' => 'error', 'mensajes' => 'Error al registrar usuario.']);
}

$stmt->close();
$conexion->close();
?>
