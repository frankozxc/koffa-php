<?php
declare(strict_types=1);
require_once __DIR__ . '/../../app/db.php';

header('Content-Type: application/json; charset=utf-8');

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Метод не поддерживается'], JSON_UNESCAPED_UNICODE);
    exit;
}

$body = json_decode((string)file_get_contents('php://input'), true) ?: [];
$name = trim((string)($body['name'] ?? ''));
$phone = trim((string)($body['phone'] ?? ''));
$message = trim((string)($body['message'] ?? ''));

if ($name === '' || $phone === '' || $message === '') {
    http_response_code(400);
    echo json_encode(['error' => 'Заполните все поля.'], JSON_UNESCAPED_UNICODE);
    exit;
}

$stmt = db()->prepare("INSERT INTO messages (name, phone, message) VALUES (?, ?, ?)");
$stmt->execute([$name, $phone, $message]);

http_response_code(201);
echo json_encode(['ok' => true], JSON_UNESCAPED_UNICODE);
