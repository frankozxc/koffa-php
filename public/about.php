<?php
declare(strict_types=1);
require_once __DIR__ . '/../app/layout.php';

pageHeader('О нас', 'about');
?>
<section class="page-hero">
  <p class="eyebrow">О кофейне KOFFA</p>
  <h1>Маленькая кофейня с большой любовью к зерну</h1>
  <p class="muted big">Мы обжариваем зерно маленькими партиями каждую неделю, печём выпечку каждое утро и верим, что хорошая кофейня — это прежде всего люди и атмосфера.</p>
</section>

<div class="gallery">
  <img src="<?= e(unsplashPhoto('1554118811-1e0d58224f24', 900)) ?>" alt="Интерьер кофейни" loading="lazy">
  <img src="<?= e(unsplashPhoto('1521017432531-fbd92d768814', 900)) ?>" alt="Барная стойка кофейни" loading="lazy">
  <img src="<?= e(unsplashPhoto('1445116572660-236099ec97a0', 900)) ?>" alt="Столик у окна" loading="lazy">
</div>

<section class="section" style="padding-top:10px">
  <div class="stats">
    <div class="stat"><span>Лет работаем</span><strong>6</strong></div>
    <div class="stat"><span>Сортов зерна в меню</span><strong>8</strong></div>
    <div class="stat"><span>Чашек в день</span><strong>300+</strong></div>
    <div class="stat"><span>Рейтинг гостей</span><strong>4.9</strong></div>
  </div>

  <div class="panel">
    <h2>Наша история</h2>
    <p>KOFFA открылась в 2020 году с одной эспрессо-машиной, маленькой печкой и убеждением, что в нашем районе не хватает места, где можно спокойно выпить хороший кофе. Сегодня у нас своя мини-обжарка, собственная выпечка и команда из семи человек — но столики у окна мы сохранили те же.</p>
    <p>Этот сайт — полноценный магазин на чистом PHP: каталог с фотографиями, корзина, заказы в базе данных и админ-панель для управления меню. Закажите онлайн — приготовим к вашему приходу.</p>
  </div>

  <h2>Наши принципы</h2>
  <div class="values">
    <article class="value-card">
      <span class="value-icon"><?= icon('leaf', 28) ?></span>
      <h3>Свежее зерно</h3>
      <p class="muted">Обжариваем каждую неделю и не подаём зерно старше месяца. Происхождение зерна указано на каждой пачке.</p>
    </article>
    <article class="value-card">
      <span class="value-icon"><?= icon('cup', 28) ?></span>
      <h3>Честный вкус</h3>
      <p class="muted">Никаких ароматизаторов вместо кофе: вкус делают зерно, вода правильной температуры и руки бариста.</p>
    </article>
    <article class="value-card">
      <span class="value-icon"><?= icon('users', 28) ?></span>
      <h3>Люди прежде всего</h3>
      <p class="muted">Помним постоянных гостей по именам и предпочтениям. Здесь не торопят и всегда нальют стакан воды.</p>
    </article>
  </div>

  <h2>Знакомьтесь с командой</h2>
  <div class="team-grid">
    <article class="team-card">
      <img src="<?= e(unsplashPhoto('1544005313-94ddf0286df2', 700)) ?>" alt="Анна, основатель кофейни" loading="lazy">
      <div class="team-body"><h3>Анна</h3><p class="muted">Основатель и roast-мастер. Отвечает за зерно и меню.</p></div>
    </article>
    <article class="team-card">
      <img src="<?= e(unsplashPhoto('1438761681033-6461ffad8d80', 700)) ?>" alt="Мария, шеф-бариста" loading="lazy">
      <div class="team-body"><h3>Мария</h3><p class="muted">Шеф-бариста. Лёгкая рука и идеальная молочная пена.</p></div>
    </article>
    <article class="team-card">
      <img src="<?= e(unsplashPhoto('1531746020798-e6953c6e8e04', 700)) ?>" alt="Соня, кондитер" loading="lazy">
      <div class="team-body"><h3>Соня</h3><p class="muted">Кондитер. Печёт круассаны и десерты каждое утро.</p></div>
    </article>
  </div>

  <div class="panel center">
    <h2>Загляните попробовать</h2>
    <p class="muted">Меню обновляется каждую неделю — а ещё у нас можно заказать онлайн и забрать без очереди.</p>
    <div class="hero-actions" style="justify-content:center">
      <a class="btn" href="/">Смотреть меню</a>
      <a class="btn ghost" href="/contact.php">Как нас найти</a>
    </div>
  </div>
</section>
<?php pageFooter(); ?>
