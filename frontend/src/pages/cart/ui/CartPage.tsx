import { Link } from 'react-router-dom';
import type { CartMap } from '@/entities/cart/model/types';
import type { Product } from '@/entities/product/model/types';
import { CartRow } from '@/features/cart/ui/CartRow';
import { money } from '@/shared/lib/format';

interface CartPageProps {
  products: Product[];
  cart: CartMap;
  setQty: (id: number, qty: number) => void;
}

export function cartItems(products: Product[], cart: CartMap) {
  return Object.entries(cart)
    .map(([id, qty]) => {
      const product = products.find((x) => String(x.id) === String(id));
      return product ? { product, qty: Number(qty), line: Number(product.price) * Number(qty) } : null;
    })
    .filter((x): x is NonNullable<typeof x> => x !== null);
}

export function CartPage({ products, cart, setQty }: CartPageProps) {
  const items = cartItems(products, cart);
  const total = items.reduce((a, i) => a + i.line, 0);

  return (
    <div className="view">
      <section className="section">
        <h1>Корзина</h1>
        {items.length === 0 ? (
          <>
            <p className="muted">Корзина пустая.</p>
            <Link className="btn" to="/">Перейти в меню</Link>
          </>
        ) : (
          <div className="panel">
            {items.map(({ product, qty, line }) => (
              <CartRow key={product.id} product={product} qty={qty} line={line} setQty={setQty} />
            ))}
            <div className="total-row"><span>Итого</span><strong>{money(total)}</strong></div>
            <Link className="btn" to="/checkout">Оформить заказ</Link>
          </div>
        )}
      </section>
    </div>
  );
}
