<?php
declare(strict_types=1);
require_once __DIR__ . '/../app/db.php';
require_once __DIR__ . '/../app/layout.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $action = $_POST['action'] ?? '';
    $id = (int)($_POST['product_id'] ?? 0);
    $cart = cart();

    if ($action === 'add' && $id > 0) {
        $cart[$id] = ($cart[$id] ?? 0) + 1;
        $_SESSION['cart'] = $cart;
        flash('success', 'Товар добавлен в корзину.');
        redirect('/cart.php');
    }
    if ($action === 'update' && $id > 0) {
        $qty = max(0, (int)($_POST['qty'] ?? 0));
        if ($qty === 0) unset($cart[$id]); else $cart[$id] = $qty;
        $_SESSION['cart'] = $cart;
        redirect('/cart.php');
    }
    if ($action === 'remove' && $id > 0) {
        unset($cart[$id]);
        $_SESSION['cart'] = $cart;
        redirect('/cart.php');
    }
    $_SESSION['cart'] = $cart;
}

$cart = cart();
$items = [];
$total = 0.0;
if ($cart) {
    $ids = array_map('intval', array_keys($cart));
    $in = implode(',', array_fill(0, count($ids), '?'));
    $stmt = db()->prepare("SELECT * FROM products WHERE id IN ({$in})");
    $stmt->execute($ids);
    foreach ($stmt->fetchAll() as $row) {
        $qty = (int)$cart[(int)$row['id']];
        $line = (float)$row['price'] * $qty;
        $total += $line;
        $items[] = ['row' => $row, 'qty' => $qty, 'line' => $line];
    }
}

pageHeader('Корзина');
?>
<section class="section">
  <h1>Корзина</h1>
  <?php if (!$items): ?>
    <p class="muted">Корзина пустая.</p>
    <a class="btn" href="/">Перейти в меню</a>
  <?php else: ?>
    <div class="panel">
      <?php foreach ($items as $item): $p = $item['row']; ?>
        <div class="cart-row">
          <?php if (!empty($p['image_url'])): ?><img class="thumb" src="<?= e($p['image_url']) ?>" alt="<?= e($p['name']) ?>"><?php else: ?><span class="cart-emoji"><?= e($p['emoji']) ?></span><?php endif; ?>
          <div class="grow"><strong><?= e($p['name']) ?></strong><br><span class="muted"><?= money((float)$p['price']) ?> / шт</span></div>
          <form method="post" class="inline-form qty-form">
            <?= csrfField() ?>
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="product_id" value="<?= (int)$p['id'] ?>">
            <input type="number" name="qty" min="0" value="<?= $item['qty'] ?>" aria-label="Количество">
            <button class="btn small ghost" type="submit">OK</button>
          </form>
          <strong class="line-total"><?= money($item['line']) ?></strong>
          <form method="post" class="inline-form"><?= csrfField() ?><input type="hidden" name="action" value="remove"><input type="hidden" name="product_id" value="<?= (int)$p['id'] ?>"><button class="btn small danger-ghost" type="submit">Удалить</button></form>
        </div>
      <?php endforeach; ?>
      <div class="total-row"><span>Итого</span><strong><?= money($total) ?></strong></div>
      <a class="btn" href="/checkout.php">Оформить заказ</a>
    </div>
  <?php endif; ?>
</section>
<?php pageFooter(); ?>
