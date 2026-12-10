# KOFFA — сайт кофейни на PHP

Демо-проект для портфолио: каталог, корзина, оформление заказа и админ-панель. Без Docker и без отдельной базы данных — SQLite создаётся автоматически.

## Запуск

**Docker:**

```bash
docker compose up --build -d
```

Открыть http://localhost:8080 (порт 8080 → 80 в контейнере, SQLite-файл лежит в `data/` на хосте).

**Локально** — нужен только PHP 8.x с расширением `pdo_sqlite` (входит в стандартную сборку):

```bash
php -S localhost:8000 -t public
```

Открыть http://localhost:8000

- Админка: http://localhost:8000/admin/ — `admin@demo.ru` / `admin123`
- База: `data/app.sqlite` (создаётся сама при первом запуске, демо-товары подгружаются автоматически)

## SPA-фронтенд

Главная страница — одностраничное приложение на React (`frontend/`): меню с серверным поиском/фильтрами/сортировкой через PHP JSON API (`public/api/products.php`), корзина в localStorage, оформление заказа через `public/api/order.php`, страницы «О нас» и «Контакты» без перезагрузки. Админка осталась серверной (`/admin/`).

Пересборка SPA после правок:

```bash
cd frontend
npm install
npm run build
cp ../public/spa-assets/index.html ../public/index.html
```

## Что внутри

- **Витрина:** категории, поиск, карточки товаров из БД (`public/index.php`)
- **Корзина:** сессии PHP, изменение количества (`public/cart.php`)
- **Заказ:** транзакция в БД, позиции заказа сохраняются отдельно (`public/checkout.php`)
- **Админка:** вход (`admin/login.php`, `password_hash`), обзор со статистикой, CRUD товаров, смена статусов заказов, CSRF-токены на всех POST-формах
- **БД:** SQLite через PDO prepared statements, схема — в `app/db.php`

## Стек

PHP 8.x (встроенный сервер) · SQLite · PDO · чистый CSS без сборщиков
