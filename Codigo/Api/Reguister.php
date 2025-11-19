<?php
// api/registre.php
header("Content-Type: application/json");
require_once "../config/db_connect.php"; // Tu archivo de conexión
session_start(); // Para manejar sesiones en el login
 
// Habilitar CORS (ajusta según tu frontend)
header("Access-Control-Allow-Origin: *"); // Cambia '*' por tu dominio en producción
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");
 
// Obtener datos del cuerpo de la solicitud (POST)
$input = json_decode(file_get_contents("php://input"), true);
 
// Determinar la acción (registro o login) según un campo en los datos
if (!isset($input['action']) || !in_array($input['action'], ['register', 'login'])) {
    http_response_code(400);
    echo json_encode(["message" => "Acción no especificada o inválida"]);
    exit;
}
 
$action = $input['action'];
 
// --- REGISTRO ---
if ($action === 'register') {
    // Validar datos requeridos
    $required_fields = ['nombre_completo', 'fecha_nacimiento', 'genero', 'pais_nacimiento', 'nacionalidad', 'correo_electronico', 'contrasena'];
    foreach ($required_fields as $field) {
        if (!isset($input[$field]) || empty(trim($input[$field]))) {
            http_response_code(400);
            echo json_encode(["message" => "Falta el campo requerido: $field"]);
            exit;
        }
    }
 
    $nombre_completo = trim($input['nombre_completo']);
    $fecha_nacimiento = $input['fecha_nacimiento'];
    $genero = $input['genero'];
    $pais_nacimiento = trim($input['pais_nacimiento']);
    $nacionalidad = trim($input['nacionalidad']);
    $correo_electronico = trim($input['correo_electronico']);
    $contrasena = $input['contrasena'];
    $foto = isset($input['foto']) ? base64_decode($input['foto']) : null; // Foto opcional, en base64
 
    // Validar formato de email
    if (!filter_var($correo_electronico, FILTER_VALIDATE_EMAIL)) {
        http_response_code(400);
        echo json_encode(["message" => "Correo electrónico inválido"]);
        exit;
    }
 
    // Validar longitud de contraseña (mínimo 6 caracteres)
    if (strlen($contrasena) < 6) {
        http_response_code(400);
        echo json_encode(["message" => "La contraseña debe tener al menos 6 caracteres"]);
        exit;
    }
 
    // Validar género
    if (!in_array($genero, ['Masculino', 'Femenino', 'Otro'])) {
        http_response_code(400);
        echo json_encode(["message" => "Género inválido. Debe ser: Masculino, Femenino u Otro"]);
        exit;
    }
 
    // Validar fecha de nacimiento (formato YYYY-MM-DD)
    if (!DateTime::createFromFormat('Y-m-d', $fecha_nacimiento)) {
        http_response_code(400);
        echo json_encode(["message" => "Formato de fecha de nacimiento inválido (debe ser YYYY-MM-DD)"]);
        exit;
    }
 
    // Verificar si el correo ya existe
    $stmt = $conn->prepare("SELECT id_usuario FROM usuarios WHERE correo_electronico = ?");
    $stmt->bind_param("s", $correo_electronico);
    $stmt->execute();
    $result = $stmt->get_result();
 
    if ($result->num_rows > 0) {
        http_response_code(409);
        echo json_encode(["message" => "El correo electrónico ya está registrado"]);
        exit;
    }
 
    // Hash de la contraseña
    $hashed_contrasena = password_hash($contrasena, PASSWORD_BCRYPT);
 
    // Insertar nuevo usuario
    $stmt = $conn->prepare("INSERT INTO usuarios (nombre_completo, fecha_nacimiento, foto, genero, pais_nacimiento, nacionalidad, correo_electronico, contrasena) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssbsssss", $nombre_completo, $fecha_nacimiento, $foto, $genero, $pais_nacimiento, $nacionalidad, $correo_electronico, $hashed_contrasena);
 
    // Enviar datos binarios de la foto (si existe)
    if ($foto) {
        $stmt->send_long_data(2, $foto);
    } else {
        $stmt->bind_param("sssssss", $nombre_completo, $fecha_nacimiento, $genero, $pais_nacimiento, $nacionalidad, $correo_electronico, $hashed_contrasena);
    }
 
    if ($stmt->execute()) {
        http_response_code(201);
        echo json_encode(["message" => "Usuario registrado con éxito"]);
    } else {
        http_response_code(500);
        echo json_encode(["message" => "Error al registrar el usuario"]);
    }
 
    $stmt->close();
}
 
// --- INICIO DE SESIÓN ---
if ($action === 'login') {
    // Validar datos
    if (!isset($input['correo_electronico']) || !isset($input['contrasena'])) {
        http_response_code(400);
        echo json_encode(["message" => "Faltan datos requeridos"]);
        exit;
    }
 
    $correo_electronico = trim($input['correo_electronico']);
    $contrasena = $input['contrasena'];
 
    // Buscar usuario por correo
    $stmt = $conn->prepare("SELECT id_usuario, nombre_completo, contrasena FROM usuarios WHERE correo_electronico = ?");
    $stmt->bind_param("s", $correo_electronico);
    $stmt->execute();
    $result = $stmt->get_result();
 
    if ($result->num_rows === 0) {
        http_response_code(401);
        echo json_encode(["message" => "Correo o contraseña incorrectos"]);
        exit;
    }
 
    $user = $result->fetch_assoc();
 
    // Verificar contraseña
    if (password_verify($contrasena, $user['contrasena'])) {
        // Crear sesión
        $_SESSION['user_id'] = $user['id_usuario'];
        $_SESSION['nombre_completo'] = $user['nombre_completo'];
 
        http_response_code(200);
        echo json_encode([
            "message" => "Inicio de sesión exitoso",
            "user" => [
                "id_usuario" => $user['id_usuario'],
                "nombre_completo" => $user['nombre_completo']
            ]
        ]);
    } else {
        http_response_code(401);
        echo json_encode(["message" => "Correo o contraseña incorrectos"]);
    }
 
    $stmt->close();
}
 
$conn->close();
?>