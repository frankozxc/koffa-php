<?php
declare(strict_types=1);
require_once __DIR__ . '/../app/db.php';
require_once __DIR__ . '/../app/layout.php';

$orderId = null;
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $name = trim((string)($_POST['name'] ?? ''));
    $phone = trim((string)($_POST['phone'] ?? ''));
    $comment = trim((string)($_POST['comment'] ?? ''));
    $cart = cart();

    if ($name === '') $errors[] = 'Укажите имя.';
    if ($phone === '') $errors[] = 'Укажите телефон.';
    if (!$cart) $errors[] = 'Корзина пустая.';

    if (!$errors) {
        $pdo = db();
        $ids = array_map('intval', array_keys($cart));
        $in = implode(',', array_fill(0, count($ids), '?'));
        $stmt = $pdo->prepare("SELECT * FROM products WHERE id IN ({$in}) AND is_active = 1");
        $stmt->execute($ids);
        $rows = $stmt->fetchAll();

        $total = 0.0;
        foreach ($rows as $row) $total += (float)$row['price'] * (int)$cart[(int)$row['id']];

        $pdo->beginTransaction();
        try {
            $ins = $pdo->prepare("INSERT INTO orders (customer_name, phone, comment, total) VALUES (?, ?, ?, ?)");
            $ins->execute([$name, $phone, $comment ?: null, $total]);
            $orderId = (int)$pdo->lastInsertId();

            $itemStmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, product_name, qty, price) VALUES (?, ?, ?, ?, ?)");
            foreach ($rows as $row) {
                $itemStmt->execute([$orderId, (int)$row['id'], $row['name'], (int)$cart[(int)$row['id']], (float)$row['price']]);
            }
            $pdo->commit();
            $_SESSION['cart'] = [];
            flash('success', 'Заказ #' . $orderId . ' принят! Мы вам позвоним.');
        } catch (Throwable $e) {
            $pdo->rollBack();
            $errors[] = 'Не удалось оформить заказ. Попробуйте ещё раз.';
        }
    }
}

pageHeader('Оформление заказа');
?>
<section class="section narrow">
  <h1>Оформление заказа</h1>
  <?php foreach ($errors as $err): ?><div class="alert error"><?= e($err) ?></div><?php endforeach; ?>
  <?php if ($orderId): ?>
    <div class="panel center"><h2>Спасибо! Заказ #<?= $orderId ?> принят <?= icon('cup', 28) ?></h2><p class="muted">Статус заказа можно посмотреть в админ-панели: /admin/ (admin@demo.ru)</p><a class="btn" href="/">Вернуться в меню</a></div>
  <?php elseif (!cart()): ?>
    <p class="muted">Сначала добавьте что-нибудь в корзину.</p><a class="btn" href="/">В меню</a>
  <?php else: ?>
    <form method="post" class="panel form">
      <?= csrfField() ?>
      <label>Ваше имя<input name="name" required value="<?= e($_POST['name'] ?? '') ?>" placeholder="Как к вам обращаться"></label>
      <label>Телефон<input name="phone" required value="<?= e($_POST['phone'] ?? '') ?>" placeholder="+7 ___ ___-__-__"></label>
      <label>Комментарий<textarea name="comment" rows="3" placeholder="Например: заберу через 20 минут"><?= e($_POST['comment'] ?? '') ?></textarea></label>
      <button class="btn" type="submit">Подтвердить заказ</button>
    </form>
  <?php endif; ?>
</section>
<?php pageFooter(); ?>
