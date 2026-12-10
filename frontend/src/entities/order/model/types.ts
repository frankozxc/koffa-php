import type { CartItem } from '@/entities/cart/model/types';

export interface CreateOrderPayload {
  name: string;
  phone: string;
  comment: string;
  items: CartItem[];
}

export interface CreateOrderResponse {
  id: number;
  total: number;
}
