<?php
declare(strict_types=1);
/** @var string $error */
?>
<!doctype html><html lang="ru"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Вход в админку</title><link rel="stylesheet" href="/assets/fonts.css"><link rel="stylesheet" href="/assets/style.css"></head><body>
<main class="wrap narrow"><section class="section">
<h1>Вход в админку</h1>
<?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
<form method="post" class="panel form">
<?= csrfField() ?>
<label>Email<input type="email" name="email" required value="<?= e($_POST['email'] ?? '') ?>"></label>
<label>Пароль<input type="password" name="password" required></label>
<button class="btn" type="submit">Войти</button>
</form>
<p class="muted">Демо-доступ по умолчанию: admin@demo.ru / admin123 (меняется через ADMIN_PASSWORD в docker-compose).</p>
</section></main></body></html>
