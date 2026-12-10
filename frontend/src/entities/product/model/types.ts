export interface Product {
  id: number;
  name: string;
  description: string | null;
  price: number;
  category: string;
  emoji: string;
  image_url: string | null;
  is_active: number;
  created_at?: string;
}

export interface ProductsResponse {
  products: Product[];
  categories: string[];
  total: number;
}

export interface ProductFilters {
  q?: string;
  cat?: string;
  sort?: string;
  max_price?: string;
}
