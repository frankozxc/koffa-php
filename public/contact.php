<?php
declare(strict_types=1);
require_once __DIR__ . '/../app/layout.php';

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    verifyCsrf();
    $name = trim((string)($_POST['name'] ?? ''));
    $phone = trim((string)($_POST['phone'] ?? ''));
    $message = trim((string)($_POST['message'] ?? ''));
    if ($name !== '' && $phone !== '' && $message !== '') {
        flash('success', 'Спасибо, ' . $name . '! Мы свяжемся с вами в ближайшее рабочее время.');
        redirect('/contact.php');
    }
    flash('error', 'Заполните все поля формы.');
    redirect('/contact.php');
}

pageHeader('Контакты', 'contact');
?>
<section class="page-hero">
  <p class="eyebrow">Контакты</p>
  <h1>Как нас найти</h1>
  <p class="muted big">Мы в двух минутах от метро. Заходите на кофе — или напишите нам, если есть вопросы.</p>
</section>

<section class="section" style="padding-top:28px">
  <div class="contact-cards">
    <article class="contact-card">
      <span class="value-icon"><?= icon('pin', 28) ?></span>
      <h3>Адрес</h3>
      <p class="muted">ул. Примерная, 12<br>вход с торца здания, вывеска KOFFA</p>
    </article>
    <article class="contact-card">
      <span class="value-icon"><?= icon('clock', 28) ?></span>
      <h3>Часы работы</h3>
      <p class="muted">Ежедневно 8:00–22:00<br>кухня до 21:30</p>
    </article>
    <article class="contact-card">
      <span class="value-icon"><?= icon('phone', 28) ?></span>
      <h3>Телефон и почта</h3>
      <p class="muted">+7 (900) 000-00-00<br>hello@koffa.demo</p>
    </article>
  </div>

  <div class="map-panel">
    <span class="map-pin"><?= icon('pin', 54) ?></span>
    <h3>ул. Примерная, 12</h3>
    <p>2 минуты от метро, рядом есть парковка для велосипедов</p>
    <a class="btn" href="https://yandex.ru/maps/?text=%D1%83%D0%BB.%20%D0%9F%D1%80%D0%B8%D0%BC%D0%B5%D1%80%D0%BD%D0%B0%D1%8F%2C%2012" target="_blank" rel="noopener">Построить маршрут <?= icon('arrow', 18) ?></a>
  </div>

  <h2>Напишите нам</h2>
  <form method="post" class="panel form contact-form">
    <?= csrfField() ?>
    <label>Ваше имя<input name="name" required placeholder="Как к вам обращаться"></label>
    <label>Телефон<input name="phone" required placeholder="+7 ___ ___-__-__"></label>
    <label>Сообщение<textarea name="message" rows="4" required placeholder="Забронировать столик, заказать торт к празднику, задать вопрос..."></textarea></label>
    <button class="btn" type="submit">Отправить сообщение</button>
    <p class="muted" style="margin:0">Демо-форма: сообщение показывается в интерфейсе и не сохраняется в базу.</p>
  </form>
</section>
<?php pageFooter(); ?>
