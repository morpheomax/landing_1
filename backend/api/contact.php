<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: POST, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(['ok' => false, 'message' => 'Método no permitido.'], 405);
}

$payload = json_decode(file_get_contents('php://input') ?: '', true);
if (!is_array($payload)) {
    $payload = $_POST;
}

$name = trim((string) ($payload['nombre'] ?? $payload['name'] ?? ''));
$email = trim((string) ($payload['email'] ?? ''));
$message = trim((string) ($payload['mensaje'] ?? $payload['message'] ?? ''));

if ($name === '' || $email === '' || $message === '') {
    json_response(['ok' => false, 'message' => 'Completa nombre, email y mensaje.'], 422);
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    json_response(['ok' => false, 'message' => 'Ingresa un email válido.'], 422);
}

try {
    $stmt = db()->prepare('INSERT INTO contact_messages (name, email, message, source) VALUES (?, ?, ?, ?)');
    $stmt->execute([$name, $email, $message, 'landing']);

    json_response([
        'ok' => true,
        'message' => 'Mensaje recibido. Te responderemos pronto.',
    ]);
} catch (Throwable $e) {
    json_response([
        'ok' => false,
        'message' => 'No fue posible enviar el mensaje. Intenta nuevamente.',
    ], 500);
}
