import { useMemo, useState } from 'react';
import { Link } from 'react-router-dom';
import { Coffee } from 'lucide-react';
import type { CartMap } from '@/entities/cart/model/types';
import { createOrder } from '@/entities/order/api/ordersApi';
import type { Product } from '@/entities/product/model/types';
import { money } from '@/shared/lib/format';
import { cartItems } from '@/pages/cart/ui/CartPage';

interface CheckoutPageProps {
  products: Product[];
  cart: CartMap;
  onDone: () => void;
}

export function CheckoutPage({ products, cart, onDone }: CheckoutPageProps) {
  const [form, setForm] = useState({ name: '', phone: '', comment: '' });
  const [error, setError] = useState('');
  const [submitting, setSubmitting] = useState(false);
  const [orderId, setOrderId] = useState<number | null>(null);

  const items = cartItems(products, cart);
  const total = useMemo(() => items.reduce((a, i) => a + i.line, 0), [items]);

  async function submit(e: React.FormEvent) {
    e.preventDefault();
    setError('');
    setSubmitting(true);
    try {
      const result = await createOrder({
        name: form.name,
        phone: form.phone,
        comment: form.comment,
        items: items.map(({ product, qty }) => ({ id: product.id, qty })),
      });
      setOrderId(result.id);
      onDone();
    } catch (err) {
      setError(err instanceof Error ? err.message : 'Ошибка оформления');
    } finally {
      setSubmitting(false);
    }
  }

  if (orderId) {
    return (
      <div className="view">
        <section className="section narrow">
          <div className="panel center">
            <h2>Спасибо! Заказ #{orderId} принят <Coffee size={28} /></h2>
            <p className="muted">Мы вам позвоним для подтверждения. Статус заказа можно посмотреть в админ-панели.</p>
            <Link className="btn" to="/">Вернуться в меню</Link>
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
            <Link className="btn" to="/">В меню</Link>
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
                <textarea rows={3} value={form.comment} onChange={(e) => setForm({ ...form, comment: e.target.value })} placeholder="Например: заберу через 20 минут" />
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
