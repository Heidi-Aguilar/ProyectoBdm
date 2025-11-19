<?php
// auth.php: endpoints de registro e inicio de sesión conectados a MySQL
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

require_once __DIR__ . '/conexion.php';
session_start();

function respond(int $status, array $payload): void
{
    http_response_code($status);
    echo json_encode($payload);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respond(405, ['message' => 'Método no permitido']);
}

$input = json_decode(file_get_contents('php://input'), true) ?? [];
$action = $input['action'] ?? '';

if (!in_array($action, ['register', 'login'], true)) {
    respond(400, ['message' => 'Acción inválida']);
}

try {
    $pdo = getPDO();
} catch (Throwable $e) {
    respond(500, ['message' => 'No se pudo conectar a la base de datos']);
}

function normalizeGender(?string $raw): ?string
{
    $value = strtolower(trim((string)$raw));
    return match ($value) {
        'masculino' => 'Masculino',
        'femenino' => 'Femenino',
        'otros', 'otro' => 'Otro',
        default => null,
    };
}

function decodePhoto(?string $raw): ?string
{
    if (!$raw) {
        return null;
    }
    $content = preg_replace('#^data:image/[^;]+;base64,#', '', $raw);
    $decoded = base64_decode($content, true);
    return $decoded === false ? null : $decoded;
}

if ($action === 'register') {
    $required = ['firstNames', 'apellidoP', 'apellidoM', 'email', 'password', 'fechaNacimiento', 'paisNacimiento', 'nacionalidad', 'genero'];
    foreach ($required as $field) {
        if (empty($input[$field])) {
            respond(400, ['message' => "Falta el campo requerido: {$field}"]);
        }
    }

    $email = filter_var(trim((string)$input['email']), FILTER_VALIDATE_EMAIL);
    if (!$email) {
        respond(400, ['message' => 'Correo electrónico inválido']);
    }

    $password = (string)$input['password'];
    $passwordRegex = '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^\w\s]).{8,}$/';
    if (!preg_match($passwordRegex, $password)) {
        respond(400, ['message' => 'La contraseña no cumple con los requisitos de seguridad']);
    }

    $gender = normalizeGender($input['genero'] ?? '');
    if (!$gender) {
        respond(400, ['message' => 'Género inválido']);
    }

    $fechaNacimiento = $input['fechaNacimiento'];
    $fechaValida = DateTime::createFromFormat('Y-m-d', $fechaNacimiento) !== false;
    if (!$fechaValida) {
        respond(400, ['message' => 'La fecha de nacimiento debe tener formato YYYY-MM-DD']);
    }

    $photoBlob = decodePhoto($input['photo'] ?? null);

    // Verificar si el correo ya existe
    $existsStmt = $pdo->prepare('SELECT id_usuario FROM usuarios WHERE correo_electronico = ? LIMIT 1');
    $existsStmt->execute([$email]);
    if ($existsStmt->fetch()) {
        respond(409, ['message' => 'El correo electrónico ya está registrado']);
    }

    $fullName = trim($input['firstNames'] . ' ' . $input['apellidoP'] . ' ' . $input['apellidoM']);
    $hash = password_hash($password, PASSWORD_DEFAULT);

    $insert = $pdo->prepare('INSERT INTO usuarios (nombre_completo, fecha_nacimiento, foto, genero, pais_nacimiento, nacionalidad, correo_electronico, contrasena) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
    $insert->bindValue(1, $fullName);
    $insert->bindValue(2, $fechaNacimiento);
    $insert->bindValue(3, $photoBlob, $photoBlob === null ? PDO::PARAM_NULL : PDO::PARAM_LOB);
    $insert->bindValue(4, $gender);
    $insert->bindValue(5, trim((string)$input['paisNacimiento']));
    $insert->bindValue(6, trim((string)$input['nacionalidad']));
    $insert->bindValue(7, $email);
    $insert->bindValue(8, $hash);

    if (!$insert->execute()) {
        respond(500, ['message' => 'No se pudo registrar el usuario']);
    }

    $user = [
        'id_usuario' => (int)$pdo->lastInsertId(),
        'nombre_completo' => $fullName,
        'correo_electronico' => $email,
        'role' => 'user',
    ];

    $_SESSION['user_id'] = $user['id_usuario'];
    $_SESSION['nombre_completo'] = $user['nombre_completo'];
    $_SESSION['role'] = $user['role'];

    respond(201, ['message' => 'Usuario registrado con éxito', 'user' => $user]);
}

if ($action === 'login') {
    if (empty($input['email']) || empty($input['password'])) {
        respond(400, ['message' => 'Correo y contraseña son requeridos']);
    }

    $email = trim((string)$input['email']);
    $password = (string)$input['password'];

    // Prioridad: usuarios regulares
    $stmt = $pdo->prepare('SELECT id_usuario, nombre_completo, contrasena FROM usuarios WHERE correo_electronico = ? LIMIT 1');
    $stmt->execute([$email]);
    $userRow = $stmt->fetch();

    $role = 'user';

    // Si no se encuentra, probar con la tabla administrador
    if (!$userRow) {
        $adminStmt = $pdo->prepare('SELECT id_admin AS id_usuario, correo AS nombre_completo, contrasena FROM administrador WHERE correo = ? LIMIT 1');
        $adminStmt->execute([$email]);
        $userRow = $adminStmt->fetch();
        $role = $userRow ? 'admin' : $role;
    }

    // Fallback para el usuario admin preexistente
    $fallbackAdmin = in_array($email, ['admin', 'admin@goleando.com.mx'], true) && $password === 'admin123';

    if (!$userRow && !$fallbackAdmin) {
        respond(401, ['message' => 'Correo o contraseña incorrectos']);
    }

    if ($fallbackAdmin) {
        $userRow = [
            'id_usuario' => 0,
            'nombre_completo' => 'Administrador',
            'contrasena' => password_hash('admin123', PASSWORD_DEFAULT),
        ];
        $role = 'admin';
    }

    if (!$fallbackAdmin && !password_verify($password, $userRow['contrasena'])) {
        respond(401, ['message' => 'Correo o contraseña incorrectos']);
    }

    $_SESSION['user_id'] = $userRow['id_usuario'];
    $_SESSION['nombre_completo'] = $userRow['nombre_completo'];
    $_SESSION['role'] = $role;

    $user = [
        'id_usuario' => (int)$userRow['id_usuario'],
        'nombre_completo' => $userRow['nombre_completo'],
        'correo_electronico' => $email,
        'role' => $role,
    ];

    respond(200, ['message' => 'Inicio de sesión exitoso', 'user' => $user]);
}