/** Корзина: productId (строковый ключ, как в JSON) → количество. */
export type CartMap = Record<string, number>;

export interface CartItem {
  id: number;
  qty: number;
}
