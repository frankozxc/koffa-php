<?php
declare(strict_types=1);
require_once __DIR__ . '/../../app/helpers.php';
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') verifyCsrf();
unset($_SESSION['admin_id'], $_SESSION['admin_name']);
redirect('/admin/login.php');
