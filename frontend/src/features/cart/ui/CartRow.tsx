import { useEffect, useState } from 'react';
import type { Product } from '@/entities/product/model/types';
import { money } from '@/shared/lib/format';

interface CartRowProps {
  product: Product;
  qty: number;
  line: number;
  setQty: (id: number, qty: number) => void;
}

export function CartRow({ product: p, qty, line, setQty }: CartRowProps) {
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
