<?php
declare(strict_types=1);

namespace App\Controllers\Api;

use App\Models\Message;

class ContactController {
    public function store(): void {
        header('Content-Type: application/json; charset=utf-8');

        if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') $this->fail(405, 'Метод не поддерживается');

        $body = json_decode((string)file_get_contents('php://input'), true) ?: [];
        $name = trim((string)($body['name'] ?? ''));
        $phone = trim((string)($body['phone'] ?? ''));
        $message = trim((string)($body['message'] ?? ''));

        if ($name === '' || $phone === '' || $message === '') {
            $this->fail(400, 'Заполните все поля.');
        }

        Message::create($name, $phone, $message);

        http_response_code(201);
        echo json_encode(['ok' => true], JSON_UNESCAPED_UNICODE);
    }

    private function fail(int $status, string $message): never {
        http_response_code($status);
        echo json_encode(['error' => $message], JSON_UNESCAPED_UNICODE);
        exit;
    }
}
