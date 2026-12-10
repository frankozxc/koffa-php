import { useEffect, useState } from 'react';
import { Link } from 'react-router-dom';
import { ArrowRight, Check, Coffee, Sparkles } from 'lucide-react';
import { fetchProducts } from '@/entities/product/api/productsApi';
import type { Product } from '@/entities/product/model/types';
import { FilterBar } from '@/features/catalog-filters/ui/FilterBar';
import { money } from '@/shared/lib/format';

interface MenuPageProps {
  onAdd: (id: number) => void;
}

export function MenuPage({ onAdd }: MenuPageProps) {
  const [q, setQ] = useState('');
  const [cat, setCat] = useState('');
  const [sort, setSort] = useState('default');
  const [maxPrice, setMaxPrice] = useState('');
  const [products, setProducts] = useState<Product[]>([]);
  const [categories, setCategories] = useState<string[]>([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState('');
  const [addedId, setAddedId] = useState<number | null>(null);

  useEffect(() => {
    let cancelled = false;
    const timer = setTimeout(async () => {
      try {
        setLoading(true);
        const data = await fetchProducts({ q, cat, sort, max_price: maxPrice });
        if (cancelled) return;
        setProducts(data.products);
        setCategories(data.categories);
        setError('');
      } catch (e) {
        if (!cancelled) setError(e instanceof Error ? e.message : 'Ошибка загрузки');
      } finally {
        if (!cancelled) setLoading(false);
      }
    }, q ? 250 : 0);
    return () => { cancelled = true; clearTimeout(timer); };
  }, [q, cat, sort, maxPrice]);

  function handleAdd(id: number) {
    onAdd(id);
    setAddedId(id);
    setTimeout(() => setAddedId(null), 1200);
  }

  function resetFilters() {
    setQ('');
    setCat('');
    setSort('default');
    setMaxPrice('');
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
            <Link className="btn ghost" to="/contact">Как нас найти</Link>
          </div>
          <div className="hero-stats">
            <span><Coffee size={16} /> Своя обжарка зерна</span>
            <span><Check size={16} /> Выпечка каждое утро</span>
            <span><Sparkles size={16} /> Заказ за 15 минут</span>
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

        <FilterBar
          q={q} setQ={setQ}
          maxPrice={maxPrice} setMaxPrice={setMaxPrice}
          sort={sort} setSort={setSort}
          onReset={resetFilters}
        />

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
          <Link className="btn" to="/about">О нас <ArrowRight size={18} /></Link>
          <Link className="btn ghost" to="/contact">Контакты</Link>
        </div>
      </section>
    </div>
  );
}
