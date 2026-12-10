<?php
declare(strict_types=1);
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/icons.php';

function fontLinks(): string {
    // Локальные шрифты (Montserrat + Inter, woff2 с кириллицей) — assets/fonts.css
    return '<link rel="stylesheet" href="/assets/fonts.css">';
}

function pageHeader(string $title, string $active = ''): void {
    $flash = flash();
    $count = cartCount();
    echo '<!doctype html><html lang="ru"><head><meta charset="utf-8">';
    echo '<meta name="viewport" content="width=device-width, initial-scale=1">';
    echo '<title>' . e($title) . ' — KOFFA</title>' . fontLinks() . '<link rel="stylesheet" href="/assets/style.css"></head><body>';
    echo '<header class="topbar"><div class="wrap topbar-in">';
    echo '<a class="logo" href="/">' . icon('cup', 26) . 'KOFFA</a><nav>';
    echo '<a class="' . ($active === 'home' ? 'active' : '') . '" href="/">Меню</a>';
    echo '<a class="' . ($active === 'about' ? 'active' : '') . '" href="/about.php">О нас</a>';
    echo '<a class="' . ($active === 'contact' ? 'active' : '') . '" href="/contact.php">Контакты</a>';
    echo '<a class="cart-link" href="/cart.php">Корзина' . ($count ? ' <span class="badge">' . $count . '</span>' : '') . '</a>';
    echo '</nav></div></header><main class="wrap">';
    if ($flash) echo '<div class="alert ' . e($flash['type']) . '">' . e($flash['message']) . '</div>';
}

function pageFooter(): void {
    echo '</main><footer><div class="wrap foot-in"><span>' . icon('cup', 18) . ' KOFFA</span></div></footer></body></html>';
}

function adminHeader(string $title, string $active = ''): void {
    $flash = flash();
    echo '<!doctype html><html lang="ru"><head><meta charset="utf-8">';
    echo '<meta name="viewport" content="width=device-width, initial-scale=1">';
    echo '<title>' . e($title) . ' — Админка KOFFA</title>' . fontLinks() . '<link rel="stylesheet" href="/assets/style.css"></head><body>';
    echo '<header class="topbar adminbar"><div class="wrap topbar-in">';
    echo '<a class="logo" href="/admin/">' . icon('cup', 24) . 'KOFFA Admin</a><nav>';
    echo '<a class="' . ($active === 'home' ? 'active' : '') . '" href="/admin/">Обзор</a>';
    echo '<a class="' . ($active === 'products' ? 'active' : '') . '" href="/admin/products.php">Товары</a>';
    echo '<a class="' . ($active === 'orders' ? 'active' : '') . '" href="/admin/orders.php">Заказы</a>';
    echo '<a href="/">На сайт</a>';
    echo '<form method="post" action="/admin/logout.php" class="inline-form">' . csrfField() . '<button class="link-btn" type="submit">Выйти (' . e(adminName()) . ')</button></form>';
    echo '</nav></div></header><main class="wrap">';
    if ($flash) echo '<div class="alert ' . e($flash['type']) . '">' . e($flash['message']) . '</div>';
}
