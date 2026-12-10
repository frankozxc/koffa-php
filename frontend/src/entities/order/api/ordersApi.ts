import { request } from '@/shared/api/http';
import type { CreateOrderPayload, CreateOrderResponse } from '../model/types';

export function createOrder(payload: CreateOrderPayload): Promise<CreateOrderResponse> {
  return request<CreateOrderResponse>('/api/order.php', {
    method: 'POST',
    body: JSON.stringify(payload),
  });
}
