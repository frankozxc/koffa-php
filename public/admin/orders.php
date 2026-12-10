<?php
declare(strict_types=1);
require_once __DIR__ . '/../../app/db.php';
require_once __DIR__ . '/../../app/layout.php';
requireAdmin();

$pdo = db();
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    verifyCsrf();
    $allowed = ['new', 'processing', 'done', 'cancelled'];
    $status = (string)($_POST['status'] ?? '');
    if (in_array($status, $allowed, true)) {
        $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
        $stmt->execute([$status, (int)($_POST['id'] ?? 0)]);
        flash('success', 'Статус заказа обновлён.');
    }
    redirect('/admin/orders.php');
}

// Фильтр по статусу и поиск по клиенту/телефону — на стороне сервера.
$filterStatus = (string)($_GET['status'] ?? '');
if (!in_array($filterStatus, ['', 'new', 'processing', 'done', 'cancelled'], true)) $filterStatus = '';
$filterQ = trim((string)($_GET['q'] ?? ''));
$where = [];
$params = [];
if ($filterStatus !== '') { $where[] = "status = ?"; $params[] = $filterStatus; }
if ($filterQ !== '') {
    $where[] = "(lower_ru(customer_name) LIKE ? OR phone LIKE ?)";
    $params[] = '%' . mb_strtolower($filterQ) . '%';
    $params[] = '%' . $filterQ . '%';
}
$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$ordersStmt = $pdo->prepare("SELECT * FROM orders" . $whereSql . " ORDER BY created_at DESC");
$ordersStmt->execute($params);
$orders = $ordersStmt->fetchAll();
$itemStmt = $pdo->prepare("SELECT * FROM order_items WHERE order_id = ? ORDER BY id");

adminHeader('Заказы', 'orders');
?>
<section class="section">
  <h1>Заказы</h1>
  <form method="get" action="/admin/orders.php" class="filter-bar">
    <label class="grow">Поиск по клиенту или телефону<input name="q" value="<?= e($filterQ) ?>" placeholder="Имя или телефон…"></label>
    <label>Статус
      <select name="status">
        <option value="" <?= $filterStatus === '' ? 'selected' : '' ?>>Все статусы</option>
        <option value="new" <?= $filterStatus === 'new' ? 'selected' : '' ?>>Новые</option>
        <option value="processing" <?= $filterStatus === 'processing' ? 'selected' : '' ?>>В обработке</option>
        <option value="done" <?= $filterStatus === 'done' ? 'selected' : '' ?>>Выполненные</option>
        <option value="cancelled" <?= $filterStatus === 'cancelled' ? 'selected' : '' ?>>Отменённые</option>
      </select>
    </label>
    <button class="btn" type="submit">Найти</button>
    <a class="btn ghost" href="/admin/orders.php">Сбросить</a>
  </form>
  <?php if (!$orders): ?><p class="muted">Заказы не найдены. Попробуйте изменить фильтры.</p><?php endif; ?>
  <?php foreach ($orders as $o): $itemStmt->execute([(int)$o['id']]); $items = $itemStmt->fetchAll(); ?>
    <article class="panel order-card">
      <div class="order-head">
        <strong>Заказ #<?= (int)$o['id'] ?></strong><span class="muted"><?= e($o['created_at']) ?></span>
        <span class="status <?= e($o['status']) ?>"><?= e($o['status']) ?></span>
      </div>
      <p><strong><?= e($o['customer_name']) ?></strong> · <?= e($o['phone']) ?>
      <?php if ($o['comment']): ?><br><span class="muted">Комментарий: <?= e($o['comment']) ?></span><?php endif; ?></p>
      <ul class="order-items">
        <?php foreach ($items as $it): ?><li><?= e($it['product_name']) ?> × <?= (int)$it['qty'] ?> — <?= money((float)$it['price'] * (int)$it['qty']) ?></li><?php endforeach; ?>
      </ul>
      <div class="order-foot">
        <strong>Итого: <?= money((float)$o['total']) ?></strong>
        <form method="post" class="inline-form">
          <?= csrfField() ?>
          <input type="hidden" name="id" value="<?= (int)$o['id'] ?>">
          <select name="status">
            <?php foreach (['new','processing','done','cancelled'] as $s): ?>
              <option value="<?= $s ?>" <?= $s === $o['status'] ? 'selected' : '' ?>><?= $s ?></option>
            <?php endforeach; ?>
          </select>
          <button class="btn small" type="submit">Обновить статус</button>
        </form>
      </div>
    </article>
  <?php endforeach; ?>
</section>
<?php pageFooter(); ?>
