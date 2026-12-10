import { useCallback, useEffect, useMemo, useRef, useState } from 'react';
import { api } from './api.js';
import { Icon } from './icons.jsx';

const CART_KEY = 'koffa-cart';

function loadCart() {
  try {
    return JSON.parse(localStorage.getItem(CART_KEY) || '{}');
  } catch {
    return {};
  }
}

function money(v) {
  return `${Number(v || 0).toLocaleString('ru-RU')} ₽`;
}

export default function App() {
  const [view, setView] = useState('menu');
  const [cart, setCart] = useState(loadCart);
  const [allProducts, setAllProducts] = useState([]);
  const [categories, setCategories] = useState([]);
  const [loadError, setLoadError] = useState('');
  const [initialLoading, setInitialLoading] = useState(true);
  const [loaderHidden, setLoaderHidden] = useState(false);

  useEffect(() => {
    localStorage.setItem(CART_KEY, JSON.stringify(cart));
  }, [cart]);

  useEffect(() => {
    (async () => {
      try {
        const data = await api.products();
        setAllProducts(data.products);
        setCategories(data.categories);
      } catch (e) {
        setLoadError(`Не удалось загрузить каталог: ${e.message}`);
      } finally {
        setInitialLoading(false);
      }
    })();
  }, []);

  useEffect(() => {
    if (initialLoading) return undefined;
    const t = setTimeout(() => setLoaderHidden(true), 400);
    return () => clearTimeout(t);
  }, [initialLoading]);

  // Убираем из корзины товары, которых больше нет в каталоге (удалены/скрыты в админке).
  useEffect(() => {
    if (!allProducts.length) return;
    setCart((prev) => {
      const valid = Object.fromEntries(
        Object.entries(prev).filter(([id]) => allProducts.some((p) => String(p.id) === String(id))),
      );
      return Object.keys(valid).length === Object.keys(prev).length ? prev : valid;
    });
  }, [allProducts]);

  const cartCount = Object.values(cart).reduce((a, b) => a + Number(b || 0), 0);
  const addToCart = useCallback((id) => {
    setCart((c) => ({ ...c, [id]: (c[id] || 0) + 1 }));
  }, []);

  const navItems = [
    ['menu', 'Меню'],
    ['about', 'О нас'],
    ['contact', 'Контакты'],
    ['cart', 'Корзина'],
  ];

  return (
    <div className="app">
      {!loaderHidden && (
        <div className={`loader-overlay${!initialLoading ? ' hidden' : ''}`} aria-hidden="true">
          <div className="spinner" />
          <div className="loader-brand"><Icon name="cup" size={30} />KOFFA</div>
          <p>Загружаем меню…</p>
        </div>
      )}
      <header className="topbar">
        <div className="wrap topbar-in">
          <a className="logo" href="#" onClick={(e) => { e.preventDefault(); setView('menu'); }}>
            <Icon name="cup" size={26} />KOFFA
          </a>
          <nav>
            {navItems.map(([key, label]) => (
              <button key={key} className={`nav-btn ${view === key ? 'active' : ''}`} onClick={() => setView(key)}>
                {label}
                {key === 'cart' && cartCount > 0 && <span className="badge">{cartCount}</span>}
              </button>
            ))}
            <a href="/admin/">Админка</a>
          </nav>
        </div>
      </header>

      <main className="wrap">
        {loadError && <div className="alert error">{loadError}</div>}
        {view === 'menu' && (
          <MenuView
            categories={categories}
            onCategories={setCategories}
            onAllProducts={setAllProducts}
            onAdd={addToCart}
            go={setView}
          />
        )}
        {view === 'about' && <AboutView go={setView} />}
        {view === 'contact' && <ContactView />}
        {view === 'cart' && (
          <CartView products={allProducts} cart={cart} setCart={setCart} go={setView} />
        )}
        {view === 'checkout' && (
          <CheckoutView products={allProducts} cart={cart} onDone={() => setCart({})} go={setView} />
        )}
      </main>

      <footer>
        <div className="wrap foot-in">
          <span><Icon name="cup" size={18} /> KOFFA</span>
        </div>
      </footer>
    </div>
  );
}

function MenuView({ categories, onCategories, onAllProducts, onAdd, go }) {
  const [q, setQ] = useState('');
  const [cat, setCat] = useState('');
  const [sort, setSort] = useState('default');
  const [maxPrice, setMaxPrice] = useState('');
  const [products, setProducts] = useState([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState('');
  const [addedId, setAddedId] = useState(null);
  const firstLoad = useRef(true);

  useEffect(() => {
    const controller = new AbortController();
    const timer = setTimeout(async () => {
      try {
        setLoading(true);
        const data = await api.products({ q, cat, sort, max_price: maxPrice });
        if (controller.signal.aborted) return;
        setProducts(data.products);
        onCategories(data.categories);
        if (firstLoad.current) {
          onAllProducts(data.products);
          firstLoad.current = false;
        }
        setError('');
      } catch (e) {
        if (!controller.signal.aborted) setError(e.message);
      } finally {
        if (!controller.signal.aborted) setLoading(false);
      }
    }, q ? 250 : 0);
    return () => { clearTimeout(timer); controller.abort(); };
  }, [q, cat, sort, maxPrice, onCategories, onAllProducts]);

  function handleAdd(id) {
    onAdd(id);
    setAddedId(id);
    setTimeout(() => setAddedId(null), 1200);
  }

  return (
    <div className="view">
      <section className="hero">
        <div>
          <p className="eyebrow">Локальная кофейня · свежая обжарка</p>
          <h1>Кофе, который хочется повторять каждый день</h1>
          <p className="muted big">Эспрессо, десерты и выпечка из собственной мини-пекарни. Закажите онлайн — приготовим к вашему приходу.</p>
          <div className="hero-actions">
            <a className="btn" href="#menu" onClick={(e) => { e.preventDefault(); document.getElementById('menu')?.scrollIntoView({ behavior: 'smooth' }); }}>Смотреть меню</a>
            <button className="btn ghost" onClick={() => go('contact')}>Как нас найти</button>
          </div>
          <div className="hero-stats">
            <span><Icon name="cup" size={16} /> Своя обжарка зерна</span>
            <span><Icon name="check" size={16} /> Выпечка каждое утро</span>
            <span><Icon name="sparkles" size={16} /> Заказ за 15 минут</span>
          </div>
        </div>
        <div className="hero-card">
          <img className="hero-photo" src="/photos/interior1.jpg" alt="Интерьер кофейни KOFFA" />
          <h3>Зерно недели</h3>
          <p>Бразилия Серрадо<br /><strong>в эспрессо сегодня</strong></p>
        </div>
      </section>

      <section id="menu" className="section">
        <div className="section-head">
          <h2>Меню</h2>
          <span className="muted">{loading ? 'Загружаем…' : `Найдено товаров: ${products.length}`}</span>
        </div>

        <div className="chips">
          <button className={`chip ${cat === '' ? 'active' : ''}`} onClick={() => setCat('')}>Всё</button>
          {categories.map((c) => (
            <button key={c} className={`chip ${cat === c ? 'active' : ''}`} onClick={() => setCat(c)}>{c}</button>
          ))}
        </div>

        <form className="filter-bar" onSubmit={(e) => e.preventDefault()}>
          <label className="grow">Поиск
            <input name="q" value={q} onChange={(e) => setQ(e.target.value)} placeholder="Название или описание…" />
          </label>
          <label>Цена до, ₽
            <input type="number" name="max_price" min="0" step="10" value={maxPrice} onChange={(e) => setMaxPrice(e.target.value)} placeholder="Любая" />
          </label>
          <label>Сортировка
            <select name="sort" value={sort} onChange={(e) => setSort(e.target.value)}>
              <option value="default">По умолчанию</option>
              <option value="price_asc">Сначала дешевле</option>
              <option value="price_desc">Сначала дороже</option>
              <option value="name">По названию</option>
              <option value="new">Сначала новые</option>
            </select>
          </label>
          <button className="btn ghost" type="button" onClick={() => { setQ(''); setCat(''); setSort('default'); setMaxPrice(''); }}>Сбросить</button>
        </form>

        {error && <div className="alert error">{error}</div>}

        {loading ? (
          <div className="grid" aria-busy="true">
            {[1, 2, 3, 4].map((i) => <div key={i} className="skeleton-card" />)}
          </div>
        ) : products.length === 0 ? (
          <p className="muted">Ничего не нашлось. Попробуйте другой запрос или категорию.</p>
        ) : (
          <div className="grid">
            {products.map((p) => (
              <article key={p.id} className="card">
                {p.image_url ? (
                  <div className="card-img has-photo">
                    <img src={p.image_url} alt={p.name} loading="lazy" />
                    <em>{p.category}</em>
                  </div>
                ) : (
                  <div className="card-img"><span>{p.emoji}</span><em>{p.category}</em></div>
                )}
                <div className="card-body">
                  <h3>{p.name}</h3>
                  <p className="muted">{p.description}</p>
                  <div className="card-foot">
                    <strong>{money(p.price)}</strong>
                    <button className="btn small" onClick={() => handleAdd(p.id)}>
                      {addedId === p.id ? 'В корзине ✓' : 'В корзину'}
                    </button>
                  </div>
                </div>
              </article>
            ))}
          </div>
        )}
      </section>

      <section className="section panel center">
        <h2>Заходите в гости</h2>
        <p className="muted">Расскажем о кофейне и покажем, как нас найти.</p>
        <div className="hero-actions" style={{ justifyContent: 'center' }}>
          <button className="btn" onClick={() => go('about')}>О нас <Icon name="arrow" size={18} /></button>
          <button className="btn ghost" onClick={() => go('contact')}>Контакты</button>
        </div>
      </section>
    </div>
  );
}

function AboutView({ go }) {
  return (
    <div className="view">
      <section className="page-hero">
        <p className="eyebrow">О кофейне KOFFA</p>
        <h1>Маленькая кофейня с большой любовью к зерну</h1>
        <p className="muted big">Мы обжариваем зерно маленькими партиями каждую неделю, печём выпечку каждое утро и верим, что хорошая кофейня — это прежде всего люди и атмосфера.</p>
      </section>

      <div className="gallery">
        <img src="/photos/interior1.jpg" alt="Интерьер кофейни" loading="lazy" />
        <img src="/photos/interior2.jpg" alt="Барная стойка кофейни" loading="lazy" />
        <img src="/photos/interior3.jpg" alt="Столик у окна" loading="lazy" />
      </div>

      <section className="section" style={{ paddingTop: 10 }}>
        <div className="stats">
          <div className="stat"><span>Лет работаем</span><strong>6</strong></div>
          <div className="stat"><span>Сортов зерна в меню</span><strong>8</strong></div>
          <div className="stat"><span>Чашек в день</span><strong>300+</strong></div>
          <div className="stat"><span>Рейтинг гостей</span><strong>4.9</strong></div>
        </div>

        <div className="panel">
          <h2>Наша история</h2>
          <p>KOFFA открылась в 2020 году с одной эспрессо-машиной, маленькой печкой и убеждением, что в нашем районе не хватает места, где можно спокойно выпить хороший кофе. Сегодня у нас своя мини-обжарка, собственная выпечка и команда из семи человек — но столики у окна мы сохранили те же.</p>
          <p>Этот сайт — одностраничное приложение (SPA) на React: меню, корзина и оформление заказа работают без перезагрузки страницы, а данные поставляет PHP API с серверным поиском, фильтрами и сортировкой.</p>
        </div>

        <h2>Наши принципы</h2>
        <div className="values">
          <article className="value-card">
            <span className="value-icon"><Icon name="leaf" size={28} /></span>
            <h3>Свежее зерно</h3>
            <p className="muted">Обжариваем каждую неделю и не подаём зерно старше месяца. Происхождение зерна указано на каждой пачке.</p>
          </article>
          <article className="value-card">
            <span className="value-icon"><Icon name="cup" size={28} /></span>
            <h3>Честный вкус</h3>
            <p className="muted">Никаких ароматизаторов вместо кофе: вкус делают зерно, вода правильной температуры и руки бариста.</p>
          </article>
          <article className="value-card">
            <span className="value-icon"><Icon name="users" size={28} /></span>
            <h3>Люди прежде всего</h3>
            <p className="muted">Помним постоянных гостей по именам и предпочтениям. Здесь не торопят и всегда нальют стакан воды.</p>
          </article>
        </div>

        <h2>Знакомьтесь с командой</h2>
        <div className="team-grid">
          {[
            ['/photos/team1.jpg', 'Анна', 'Основатель и roast-мастер. Отвечает за зерно и меню.'],
            ['/photos/team2.jpg', 'Мария', 'Шеф-бариста. Лёгкая рука и идеальная молочная пена.'],
            ['/photos/team3.jpg', 'Соня', 'Кондитер. Печёт круассаны и десерты каждое утро.'],
          ].map(([src, name, about]) => (
            <article key={name} className="team-card">
              <img src={src} alt={name} loading="lazy" />
              <div className="team-body"><h3>{name}</h3><p className="muted">{about}</p></div>
            </article>
          ))}
        </div>

        <h2>Как нас найти</h2>
        <div className="map-frame">
          <iframe
            title="Карта — кофейня KOFFA"
            src="https://www.openstreetmap.org/export/embed.html?bbox=37.5837%2C55.7552%2C37.6237%2C55.7752&layer=mapnik&marker=55.7652%2C37.6037"
            loading="lazy"
          />
        </div>
        <p className="muted map-caption">ул. Примерная, 12 · 2 минуты от метро · ежедневно 8:00–22:00</p>

        <div className="panel center">
          <h2>Загляните попробовать</h2>
          <p className="muted">Меню обновляется каждую неделю — а ещё у нас можно заказать онлайн и забрать без очереди.</p>
          <div className="hero-actions" style={{ justifyContent: 'center' }}>
            <button className="btn" onClick={() => go('menu')}>Смотреть меню</button>
            <button className="btn ghost" onClick={() => go('contact')}>Как нас найти</button>
          </div>
        </div>
      </section>
    </div>
  );
}

function ContactView() {
  const [form, setForm] = useState({ name: '', phone: '', message: '' });
  const [sent, setSent] = useState(false);
  const [error, setError] = useState('');
  const [sending, setSending] = useState(false);

  async function submit(e) {
    e.preventDefault();
    setError('');
    setSending(true);
    try {
      await api.sendContact(form);
      setSent(true);
      setForm({ name: '', phone: '', message: '' });
    } catch (err) {
      setError(err.message);
    } finally {
      setSending(false);
    }
  }

  return (
    <div className="view">
      <section className="page-hero">
        <p className="eyebrow">Контакты</p>
        <h1>Как нас найти</h1>
        <p className="muted big">Мы в двух минутах от метро. Заходите на кофе — или напишите нам, если есть вопросы.</p>
      </section>

      <section className="section" style={{ paddingTop: 28 }}>
        <div className="contact-cards">
          <article className="contact-card">
            <span className="value-icon"><Icon name="pin" size={28} /></span>
            <h3>Адрес</h3>
            <p className="muted">ул. Примерная, 12<br />вход с торца здания, вывеска KOFFA</p>
          </article>
          <article className="contact-card">
            <span className="value-icon"><Icon name="clock" size={28} /></span>
            <h3>Часы работы</h3>
            <p className="muted">Ежедневно 8:00–22:00<br />кухня до 21:30</p>
          </article>
          <article className="contact-card">
            <span className="value-icon"><Icon name="phone" size={28} /></span>
            <h3>Телефон и почта</h3>
            <p className="muted">+7 (900) 000-00-00<br />hello@koffa.demo</p>
          </article>
        </div>

        <div className="map-panel">
          <span className="map-pin"><Icon name="pin" size={54} /></span>
          <h3>ул. Примерная, 12</h3>
          <p>2 минуты от метро, рядом есть парковка для велосипедов</p>
          <a className="btn" href="https://yandex.ru/maps/?text=%D1%83%D0%BB.%20%D0%9F%D1%80%D0%B8%D0%BC%D0%B5%D1%80%D0%BD%D0%B0%D1%8F%2C%2012" target="_blank" rel="noreferrer">
            Построить маршрут <Icon name="arrow" size={18} />
          </a>
        </div>

        <h2>Напишите нам</h2>
        {sent && <div className="alert success">Сообщение отправлено! Мы свяжемся с вами в ближайшее рабочее время.</div>}
        {error && <div className="alert error">{error}</div>}
        <form className="panel form contact-form" onSubmit={submit}>
          <label>Ваше имя
            <input required value={form.name} onChange={(e) => setForm({ ...form, name: e.target.value })} placeholder="Как к вам обращаться" />
          </label>
          <label>Телефон
            <input required value={form.phone} onChange={(e) => setForm({ ...form, phone: e.target.value })} placeholder="+7 ___ ___-__-__" />
          </label>
          <label>Сообщение
            <textarea required rows="4" value={form.message} onChange={(e) => setForm({ ...form, message: e.target.value })} placeholder="Забронировать столик, заказать торт к празднику, задать вопрос..." />
          </label>
          <button className="btn" type="submit" disabled={sending}>{sending ? 'Отправляем…' : 'Отправить сообщение'}</button>
        </form>
      </section>
    </div>
  );
}

function cartItems(products, cart) {
  return Object.entries(cart)
    .map(([id, qty]) => {
      const p = products.find((x) => String(x.id) === String(id));
      return p ? { product: p, qty: Number(qty), line: Number(p.price) * Number(qty) } : null;
    })
    .filter(Boolean);
}

function CartRow({ product: p, qty, line, setQty }) {
  const [draft, setDraft] = useState(String(qty));
  useEffect(() => { setDraft(String(qty)); }, [qty]);

  function commit() {
    const n = parseInt(draft, 10);
    if (Number.isNaN(n)) {
      setDraft(String(qty));
      return;
    }
    setQty(p.id, n);
  }

  return (
    <div className="cart-row">
      {p.image_url
        ? <img className="thumb" src={p.image_url} alt={p.name} />
        : <span className="cart-emoji">{p.emoji}</span>}
      <div className="grow">
        <strong>{p.name}</strong><br />
        <span className="muted">{money(p.price)} / шт</span>
      </div>
      <div className="qty-controls">
        <button type="button" onClick={() => setQty(p.id, qty - 1)} aria-label="Уменьшить">−</button>
        <input
          type="number"
          min="0"
          value={draft}
          onChange={(e) => setDraft(e.target.value)}
          onBlur={commit}
          onKeyDown={(e) => { if (e.key === 'Enter') e.currentTarget.blur(); }}
          aria-label="Количество"
        />
        <button type="button" onClick={() => setQty(p.id, qty + 1)} aria-label="Увеличить">+</button>
      </div>
      <strong className="line-total">{money(line)}</strong>
      <button className="btn small danger-ghost" onClick={() => setQty(p.id, 0)}>Удалить</button>
    </div>
  );
}

function CartView({ products, cart, setCart, go }) {
  const items = cartItems(products, cart);
  const total = items.reduce((a, i) => a + i.line, 0);

  function setQty(id, qty) {
    setCart((c) => {
      const next = { ...c };
      if (qty <= 0) delete next[id];
      else next[id] = qty;
      return next;
    });
  }

  return (
    <div className="view">
      <section className="section">
        <h1>Корзина</h1>
        {items.length === 0 ? (
          <>
            <p className="muted">Корзина пустая.</p>
            <button className="btn" onClick={() => go('menu')}>Перейти в меню</button>
          </>
        ) : (
          <div className="panel">
            {items.map(({ product, qty, line }) => (
              <CartRow key={product.id} product={product} qty={qty} line={line} setQty={setQty} />
            ))}
            <div className="total-row"><span>Итого</span><strong>{money(total)}</strong></div>
            <button className="btn" onClick={() => go('checkout')}>Оформить заказ</button>
          </div>
        )}
      </section>
    </div>
  );
}

function CheckoutView({ products, cart, onDone, go }) {
  const [form, setForm] = useState({ name: '', phone: '', comment: '' });
  const [error, setError] = useState('');
  const [submitting, setSubmitting] = useState(false);
  const [orderId, setOrderId] = useState(null);

  const items = cartItems(products, cart);
  const total = useMemo(() => items.reduce((a, i) => a + i.line, 0), [items]);

  async function submit(e) {
    e.preventDefault();
    setError('');
    setSubmitting(true);
    try {
      const result = await api.createOrder({
        name: form.name,
        phone: form.phone,
        comment: form.comment,
        items: items.map(({ product, qty }) => ({ id: product.id, qty })),
      });
      setOrderId(result.id);
      onDone();
    } catch (err) {
      setError(err.message);
    } finally {
      setSubmitting(false);
    }
  }

  if (orderId) {
    return (
      <div className="view">
        <section className="section narrow">
          <div className="panel center">
            <h2>Спасибо! Заказ #{orderId} принят <Icon name="cup" size={28} /></h2>
            <p className="muted">Мы вам позвоним для подтверждения. Статус заказа можно посмотреть в админ-панели.</p>
            <button className="btn" onClick={() => go('menu')}>Вернуться в меню</button>
          </div>
        </section>
      </div>
    );
  }

  return (
    <div className="view">
      <section className="section narrow">
        <h1>Оформление заказа</h1>
        {error && <div className="alert error">{error}</div>}
        {items.length === 0 ? (
          <>
            <p className="muted">Сначала добавьте что-нибудь в корзину.</p>
            <button className="btn" onClick={() => go('menu')}>В меню</button>
          </>
        ) : (
          <>
            <div className="panel">
              {items.map(({ product: p, qty, line }) => (
                <div key={p.id} className="cart-row">
                  <div className="grow"><strong>{p.name}</strong> <span className="muted">× {qty}</span></div>
                  <strong>{money(line)}</strong>
                </div>
              ))}
              <div className="total-row"><span>Итого</span><strong>{money(total)}</strong></div>
            </div>
            <form className="panel form" onSubmit={submit}>
              <label>Ваше имя
                <input required value={form.name} onChange={(e) => setForm({ ...form, name: e.target.value })} placeholder="Как к вам обращаться" />
              </label>
              <label>Телефон
                <input required value={form.phone} onChange={(e) => setForm({ ...form, phone: e.target.value })} placeholder="+7 ___ ___-__-__" />
              </label>
              <label>Комментарий
                <textarea rows="3" value={form.comment} onChange={(e) => setForm({ ...form, comment: e.target.value })} placeholder="Например: заберу через 20 минут" />
              </label>
              <button className="btn" type="submit" disabled={submitting}>
                {submitting ? 'Отправляем…' : 'Подтвердить заказ'}
              </button>
            </form>
          </>
        )}
      </section>
    </div>
  );
}
