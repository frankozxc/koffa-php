<?php
declare(strict_types=1);

require_once __DIR__ . '/icons.php';

/**
 * База данных — SQLite (файл data/app.sqlite).
 * Схема и демо-товары создаются автоматически при первом запуске,
 * поэтому сайт работает без Docker и без установленного MySQL:
 *   php -S localhost:8000 -t public
 */
function db(): PDO {
    static $pdo = null;
    if ($pdo instanceof PDO) return $pdo;

    $dataDir = __DIR__ . '/../data';
    if (!is_dir($dataDir)) mkdir($dataDir, 0777, true);

    $pdo = new PDO('sqlite:' . $dataDir . '/app.sqlite', null, null, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    $pdo->exec('PRAGMA foreign_keys = ON');
    // SQLite LIKE/LOWER не складывают регистр кириллицы — своя функция на mb_strtolower.
    $pdo->sqliteCreateFunction('lower_ru', static function ($v) {
        return mb_strtolower((string)$v);
    }, 1);
    initSchema($pdo);
    return $pdo;
}

function initSchema(PDO $pdo): void {
    $pdo->exec(<<<'SQL'
CREATE TABLE IF NOT EXISTS products (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  name VARCHAR(160) NOT NULL,
  description TEXT,
  price REAL NOT NULL DEFAULT 0,
  category VARCHAR(60) NOT NULL DEFAULT 'Другое',
  emoji VARCHAR(16) NOT NULL DEFAULT '☕',
  image_url TEXT,
  is_active INTEGER NOT NULL DEFAULT 1,
  created_at TEXT DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE IF NOT EXISTS orders (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  customer_name VARCHAR(120) NOT NULL,
  phone VARCHAR(60) NOT NULL,
  comment TEXT,
  total REAL NOT NULL DEFAULT 0,
  status TEXT NOT NULL DEFAULT 'new' CHECK(status IN ('new','processing','done','cancelled')),
  created_at TEXT DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE IF NOT EXISTS order_items (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  order_id INTEGER NOT NULL REFERENCES orders(id) ON DELETE CASCADE,
  product_id INTEGER REFERENCES products(id) ON DELETE SET NULL,
  product_name VARCHAR(160) NOT NULL,
  qty INTEGER NOT NULL DEFAULT 1,
  price REAL NOT NULL DEFAULT 0
);
CREATE TABLE IF NOT EXISTS admins (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  email VARCHAR(160) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  name VARCHAR(120) NOT NULL DEFAULT 'Администратор',
  created_at TEXT DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE IF NOT EXISTS messages (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  name VARCHAR(120) NOT NULL,
  phone VARCHAR(60) NOT NULL,
  message TEXT NOT NULL,
  created_at TEXT DEFAULT CURRENT_TIMESTAMP
);
SQL);

    $existing = array_column($pdo->query("PRAGMA table_info(products)")->fetchAll(), 'name');
    if (!in_array('image_url', $existing, true)) {
        $pdo->exec("ALTER TABLE products ADD COLUMN image_url TEXT");
    }

    $count = (int)$pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
    if ($count === 0) {
        $seed = $pdo->prepare(
            "INSERT INTO products (name, description, price, category, emoji, image_url) VALUES (?, ?, ?, ?, ?, ?)"
        );
        $products = [
            ['Эспрессо', 'Плотный и насыщенный, классика итальянской школы.', 150, 'Кофе', '☕', unsplashPhoto('1509042239860-f550ce710b93')],
            ['Капучино', 'Эспрессо, вспененное молоко и плотная молочная пена.', 240, 'Кофе', '🥛', unsplashPhoto('1495474472287-4d71bcdd2085')],
            ['Латте Карамель', 'Нежный латте с домашней карамелью.', 290, 'Кофе', '🍮', unsplashPhoto('1442512595331-e89e73853f31')],
            ['Раф Ваниль', 'Сливочный раф с натуральной ванилью.', 320, 'Кофе', '🍦', unsplashPhoto('1447933601403-0c6688de566e')],
            ['Чизкейк Нью-Йорк', 'Классический чизкейк на песочной основе с ягодами.', 350, 'Десерты', '🍰', unsplashPhoto('1578985545062-69928b1d9587')],
            ['Круассан с миндалём', 'Слоёный масляный круассан, миндальный крем, лепестки миндаля.', 260, 'Выпечка', '🥐', unsplashPhoto('1555507036-ab1f4038808a')],
            ['Матча Латте', 'Японская матча, кокосовое молоко, лёгкая сладость.', 340, 'Напитки', '🍵', unsplashPhoto('1544787219-7f47ccb76574')],
            ['Малина-Базилик', 'Лимонад: малина, лайм и свежий базилик. Освежает.', 280, 'Напитки', '🍓', unsplashPhoto('1437418747212-8d9709afab22')],
        ];
        foreach ($products as $row) $seed->execute($row);
    }

    // Фото для уже существующей базы (строкам без image_url).
    $photosByName = [
        'Эспрессо' => '1509042239860-f550ce710b93',
        'Капучино' => '1495474472287-4d71bcdd2085',
        'Латте Карамель' => '1442512595331-e89e73853f31',
        'Раф Ваниль' => '1447933601403-0c6688de566e',
        'Чизкейк Нью-Йорк' => '1578985545062-69928b1d9587',
        'Круассан с миндалём' => '1555507036-ab1f4038808a',
        'Матча Латте' => '1544787219-7f47ccb76574',
        'Малина-Базилик' => '1437418747212-8d9709afab22',
    ];
    $upd = $pdo->prepare("UPDATE products SET image_url = ? WHERE name = ? AND (image_url IS NULL OR image_url = '' OR image_url LIKE 'https://images.unsplash.com/%')");
    foreach ($photosByName as $name => $photoId) {
        $upd->execute([unsplashPhoto($photoId), $name]);
    }
}

/** Создаёт первого администратора (admin@demo.ru / admin123), если таблица пустая. */
function ensureAdmin(): void {
    $pdo = db();
    $count = (int)$pdo->query("SELECT COUNT(*) FROM admins")->fetchColumn();
    if ($count > 0) return;
    $email = getenv('ADMIN_EMAIL') ?: 'admin@demo.ru';
    $password = getenv('ADMIN_PASSWORD') ?: 'admin123';
    $stmt = $pdo->prepare("INSERT INTO admins (email, password_hash) VALUES (?, ?)");
    $stmt->execute([$email, password_hash($password, PASSWORD_DEFAULT)]);
}
