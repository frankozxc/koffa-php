<?php
declare(strict_types=1);
require_once __DIR__ . '/../../app/db.php';
require_once __DIR__ . '/../../app/layout.php';
requireAdmin();

$pdo = db();
$productCount = (int)$pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$activeCount = (int)$pdo->query("SELECT COUNT(*) FROM products WHERE is_active = 1")->fetchColumn();
$newOrders = (int)$pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'new'")->fetchColumn();
$revenue = (float)($pdo->query("SELECT COALESCE(SUM(total),0) FROM orders WHERE status != 'cancelled'")->fetchColumn() ?: 0);
$recent = $pdo->query("SELECT * FROM orders ORDER BY created_at DESC LIMIT 5")->fetchAll();

adminHeader('Обзор', 'home');
?>
<section class="section">
  <h1>Обзор</h1>
  <div class="stats">
    <div class="stat"><span>Товаров активно</span><strong><?= $activeCount ?> / <?= $productCount ?></strong></div>
    <div class="stat"><span>Новых заказов</span><strong><?= $newOrders ?></strong></div>
    <div class="stat"><span>Выручка (без отмен)</span><strong><?= money($revenue) ?></strong></div>
  </div>
  <div class="panel">
    <h2>Последние заказы</h2>
    <?php if (!$recent): ?><p class="muted">Заказов пока нет.</p><?php else: ?>
      <table class="table"><thead><tr><th>№</th><th>Клиент</th><th>Телефон</th><th>Сумма</th><th>Статус</th><th>Дата</th></tr></thead><tbody>
      <?php foreach ($recent as $o): ?><tr><td>#<?= (int)$o['id'] ?></td><td><?= e($o['customer_name']) ?></td><td><?= e($o['phone']) ?></td><td><?= money((float)$o['total']) ?></td><td><span class="status <?= e($o['status']) ?>"><?= e($o['status']) ?></span></td><td><?= e($o['created_at']) ?></td></tr><?php endforeach; ?>
      </tbody></table>
    <?php endif; ?>
    <a class="btn ghost" href="/admin/orders.php">Все заказы</a>
  </div>
</section>
<?php pageFooter(); ?>
