<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Models\Admin;

class AuthController {
    public function login(): void {
        Admin::ensureExists();
        $error = '';

        if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
            verifyCsrf();
            $email = trim((string)($_POST['email'] ?? ''));
            $password = (string)($_POST['password'] ?? '');
            $admin = Admin::findByEmail($email);
            if ($admin && password_verify($password, $admin['password_hash'])) {
                session_regenerate_id(true);
                $_SESSION['admin_id'] = (int)$admin['id'];
                $_SESSION['admin_name'] = $admin['name'];
                redirect('/admin/');
            }
            $error = 'Неверный email или пароль.';
        }

        include __DIR__ . '/../../Views/admin/login.php';
    }

    public function logout(): void {
        if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') verifyCsrf();
        unset($_SESSION['admin_id'], $_SESSION['admin_name']);
        redirect('/admin/login.php');
    }
}
