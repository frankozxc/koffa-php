<?php
declare(strict_types=1);
require_once __DIR__ . '/../../app/db.php';
require_once __DIR__ . '/../../app/layout.php';
requireAdmin();

$pdo = db();

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    verifyCsrf();
    $action = $_POST['action'] ?? '';
    if ($action === 'create' || $action === 'update') {
        $data = [
            trim((string)($_POST['name'] ?? '')),
            trim((string)($_POST['description'] ?? '')),
            max(0, (float)($_POST['price'] ?? 0)),
            trim((string)($_POST['category'] ?? 'Другое')) ?: 'Другое',
            trim((string)($_POST['emoji'] ?? '☕')) ?: '☕',
            trim((string)($_POST['image_url'] ?? '')) ?: null,
            isset($_POST['is_active']) ? 1 : 0,
        ];
        if ($action === 'create') {
            $stmt = $pdo->prepare("INSERT INTO products (name, description, price, category, emoji, image_url, is_active) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute($data);
            flash('success', 'Товар добавлен.');
        } else {
            $data[] = (int)($_POST['id'] ?? 0);
            $stmt = $pdo->prepare("UPDATE products SET name=?, description=?, price=?, category=?, emoji=?, image_url=?, is_active=? WHERE id=?");
            $stmt->execute($data);
            flash('success', 'Товар обновлён.');
        }
        redirect('/admin/products.php');
    }
    if ($action === 'delete') {
        $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
        $stmt->execute([(int)($_POST['id'] ?? 0)]);
        flash('success', 'Товар удалён.');
        redirect('/admin/products.php');
    }
    if ($action === 'toggle') {
        $stmt = $pdo->prepare("UPDATE products SET is_active = 1 - is_active WHERE id = ?");
        $stmt->execute([(int)($_POST['id'] ?? 0)]);
        redirect('/admin/products.php');
    }
}

$edit = null;
if (!empty($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([(int)$_GET['edit']]);
    $edit = $stmt->fetch() ?: null;
}
// Фильтры, поиск и пагинация — на стороне сервера.
$filterQ = trim((string)($_GET['q'] ?? ''));
$filterCat = trim((string)($_GET['cat'] ?? ''));
$filterStatus = (string)($_GET['status'] ?? 'all');
if (!in_array($filterStatus, ['all', 'active', 'inactive'], true)) $filterStatus = 'all';
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 8;

$where = [];
$params = [];
if ($filterQ !== '') {
    $where[] = "(lower_ru(name) LIKE ? OR lower_ru(description) LIKE ?)";
    $like = '%' . mb_strtolower($filterQ) . '%';
    $params[] = $like;
    $params[] = $like;
}
if ($filterCat !== '') { $where[] = "category = ?"; $params[] = $filterCat; }
if ($filterStatus === 'active') $where[] = "is_active = 1";
if ($filterStatus === 'inactive') $where[] = "is_active = 0";
$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';

$countStmt = $pdo->prepare("SELECT COUNT(*) FROM products" . $whereSql);
$countStmt->execute($params);
$total = (int)$countStmt->fetchColumn();
$totalPages = max(1, (int)ceil($total / $perPage));
if ($page > $totalPages) $page = $totalPages;
$offset = ($page - 1) * $perPage;

$listStmt = $pdo->prepare("SELECT * FROM products" . $whereSql . " ORDER BY category, name LIMIT ? OFFSET ?");
$bindIndex = 1;
foreach ($params as $value) { $listStmt->bindValue($bindIndex++, $value); }
$listStmt->bindValue($bindIndex++, $perPage, PDO::PARAM_INT);
$listStmt->bindValue($bindIndex, $offset, PDO::PARAM_INT);
$listStmt->execute();
$products = $listStmt->fetchAll();

$categoriesForFilter = $pdo->query("SELECT DISTINCT category FROM products ORDER BY category")->fetchAll(PDO::FETCH_COLUMN);
$pagerBase = [];
if ($filterQ !== '') $pagerBase['q'] = $filterQ;
if ($filterCat !== '') $pagerBase['cat'] = $filterCat;
if ($filterStatus !== 'all') $pagerBase['status'] = $filterStatus;

adminHeader('Товары', 'products');
?>
<section class="section">
  <h1>Товары</h1>

  <form method="post" class="panel form grid-form">
    <?= csrfField() ?>
    <input type="hidden" name="action" value="<?= $edit ? 'update' : 'create' ?>">
    <?php if ($edit): ?><input type="hidden" name="id" value="<?= (int)$edit['id'] ?>"><?php endif; ?>
    <label>Название<input name="name" required value="<?= e($edit['name'] ?? '') ?>"></label>
    <label>Цена, ₽<input name="price" type="number" step="0.01" min="0" required value="<?= e($edit['price'] ?? '') ?>"></label>
    <label>Категория<input name="category" value="<?= e($edit['category'] ?? '') ?>" placeholder="Кофе"></label>
    <label>Эмодзи (запасная иконка)<input name="emoji" value="<?= e($edit['emoji'] ?? '☕') ?>"></label>
    <label class="wide">URL фото товара<input name="image_url" value="<?= e($edit['image_url'] ?? '') ?>" placeholder="https://images.unsplash.com/photo-..."></label>
    <label class="wide">Описание<textarea name="description" rows="3"><?= e($edit['description'] ?? '') ?></textarea></label>
    <label class="check"><input type="checkbox" name="is_active" checked> Активен (виден на сайте)</label>
    <div><button class="btn" type="submit"><?= $edit ? 'Сохранить' : 'Добавить товар' ?></button>
    <?php if ($edit): ?> <a class="btn ghost" href="/admin/products.php">Отмена</a><?php endif; ?></div>
  </form>

  <form method="get" action="/admin/products.php" class="filter-bar">
    <label class="grow">Поиск<input name="q" value="<?= e($filterQ) ?>" placeholder="Название или описание…"></label>
    <label>Категория
      <select name="cat">
        <option value="">Все категории</option>
        <?php foreach ($categoriesForFilter as $cat): ?>
          <option value="<?= e((string)$cat) ?>" <?= $filterCat === $cat ? 'selected' : '' ?>><?= e((string)$cat) ?></option>
        <?php endforeach; ?>
      </select>
    </label>
    <label>Статус
      <select name="status">
        <option value="all" <?= $filterStatus === 'all' ? 'selected' : '' ?>>Все</option>
        <option value="active" <?= $filterStatus === 'active' ? 'selected' : '' ?>>Активные</option>
        <option value="inactive" <?= $filterStatus === 'inactive' ? 'selected' : '' ?>>Скрытые</option>
      </select>
    </label>
    <button class="btn" type="submit">Найти</button>
    <a class="btn ghost" href="/admin/products.php">Сбросить</a>
  </form>

  <div class="panel">
    <p class="muted" style="margin-top:0">Найдено товаров: <strong><?= $total ?></strong> · страница <?= $page ?> из <?= $totalPages ?></p>
    <table class="table"><thead><tr><th></th><th>Название</th><th>Категория</th><th>Цена</th><th>Активен</th><th>Действия</th></tr></thead><tbody>
    <?php if (!$products): ?><tr><td colspan="6" class="muted" style="text-align:center;padding:24px">Товары не найдены. Попробуйте изменить фильтры.</td></tr><?php endif; ?>
    <?php foreach ($products as $p): ?>
      <tr>
        <td class="emoji-cell"><?php if (!empty($p['image_url'])): ?><img class="thumb-sm" src="<?= e($p['image_url']) ?>" alt="<?= e($p['name']) ?>"><?php else: ?><?= e($p['emoji']) ?><?php endif; ?></td>
        <td><strong><?= e($p['name']) ?></strong><br><span class="muted"><?= e($p['description']) ?></span></td>
        <td><?= e($p['category']) ?></td><td><?= money((float)$p['price']) ?></td>
        <td><?= $p['is_active'] ? '✅' : '—' ?></td>
        <td class="actions">
          <a class="btn small ghost" href="?edit=<?= (int)$p['id'] ?>">Изменить</a>
          <form method="post" class="inline-form"><?= csrfField() ?><input type="hidden" name="action" value="toggle"><input type="hidden" name="id" value="<?= (int)$p['id'] ?>"><button class="btn small ghost" type="submit"><?= $p['is_active'] ? 'Скрыть' : 'Показать' ?></button></form>
          <form method="post" class="inline-form" onsubmit="return confirm('Удалить товар?')"><?= csrfField() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$p['id'] ?>"><button class="btn small danger-ghost" type="submit">Удалить</button></form>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody></table>
    <?php if ($totalPages > 1): ?>
      <nav class="pager">
        <?php if ($page > 1): ?><a href="?<?= e(http_build_query($pagerBase + ['page' => $page - 1])) ?>">← Назад</a><?php endif; ?>
        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
          <a class="<?= $i === $page ? 'active' : '' ?>" href="?<?= e(http_build_query($pagerBase + ['page' => $i])) ?>"><?= $i ?></a>
        <?php endfor; ?>
        <?php if ($page < $totalPages): ?><a href="?<?= e(http_build_query($pagerBase + ['page' => $page + 1])) ?>">Вперёд →</a><?php endif; ?>
      </nav>
    <?php endif; ?>
  </div>
</section>
<?php pageFooter(); ?>
