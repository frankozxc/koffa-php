import { useCallback, useEffect, useState } from 'react';
import type { CartMap } from '@/entities/cart/model/types';

const CART_KEY = 'koffa-cart';

function loadCart(): CartMap {
  try {
    return JSON.parse(localStorage.getItem(CART_KEY) || '{}') as CartMap;
  } catch {
    return {};
  }
}

export function useCart() {
  const [cart, setCart] = useState<CartMap>(loadCart);

  useEffect(() => {
    localStorage.setItem(CART_KEY, JSON.stringify(cart));
  }, [cart]);

  const add = useCallback((id: number) => {
    setCart((c) => ({ ...c, [id]: (c[id] || 0) + 1 }));
  }, []);

  const setQty = useCallback((id: number, qty: number) => {
    setCart((c) => {
      const next = { ...c };
      if (qty <= 0) delete next[id];
      else next[id] = qty;
      return next;
    });
  }, []);

  const clear = useCallback(() => setCart({}), []);

  const count = Object.values(cart).reduce((a, b) => a + Number(b || 0), 0);

  return { cart, setCart, add, setQty, clear, count };
}
