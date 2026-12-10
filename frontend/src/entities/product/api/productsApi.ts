import { request } from '@/shared/api/http';
import type { ProductFilters, ProductsResponse } from '../model/types';

export function fetchProducts(params: ProductFilters = {}): Promise<ProductsResponse> {
  const qs = new URLSearchParams();
  for (const [key, value] of Object.entries(params)) {
    if (value !== '' && value != null && value !== 'default') qs.set(key, value);
  }
  const suffix = qs.toString() ? `?${qs}` : '';
  return request<ProductsResponse>(`/api/products.php${suffix}`);
}
