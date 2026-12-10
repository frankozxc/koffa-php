import { useEffect, useState } from 'react';
import { BrowserRouter, Navigate, Route, Routes, useLocation } from 'react-router-dom';
import { Coffee } from 'lucide-react';
import { fetchProducts } from '@/entities/product/api/productsApi';
import type { Product } from '@/entities/product/model/types';
import { useCart } from '@/features/cart/model/useCart';
import { MenuPage } from '@/pages/menu/ui/MenuPage';
import { AboutPage } from '@/pages/about/ui/AboutPage';
import { ContactPage } from '@/pages/contact/ui/ContactPage';
import { CartPage } from '@/pages/cart/ui/CartPage';
import { CheckoutPage } from '@/pages/checkout/ui/CheckoutPage';
import { Header } from '@/widgets/header/ui/Header';
import { Footer } from '@/widgets/footer/ui/Footer';

function ScrollToTop() {
  const { pathname } = useLocation();
  useEffect(() => {
    window.scrollTo(0, 0);
  }, [pathname]);
  return null;
}

function Shell() {
  const { cart, setCart, add, setQty, clear, count } = useCart();
  const [allProducts, setAllProducts] = useState<Product[]>([]);
  const [loadError, setLoadError] = useState('');
  const [initialLoading, setInitialLoading] = useState(true);
  const [loaderHidden, setLoaderHidden] = useState(false);

  useEffect(() => {
    (async () => {
      try {
        const data = await fetchProducts();
        setAllProducts(data.products);
      } catch (e) {
        setLoadError(`Не удалось загрузить каталог: ${e instanceof Error ? e.message : 'ошибка сети'}`);
      } finally {
        setInitialLoading(false);
      }
    })();
  }, []);

  // Убираем из корзины товары, которых больше нет в каталоге.
  useEffect(() => {
    if (!allProducts.length) return;
    setCart((prev) => {
      const valid = Object.fromEntries(
        Object.entries(prev).filter(([id]) => allProducts.some((p) => String(p.id) === String(id))),
      );
      return Object.keys(valid).length === Object.keys(prev).length ? prev : valid;
    });
  }, [allProducts, setCart]);

  useEffect(() => {
    if (initialLoading) return undefined;
    const t = setTimeout(() => setLoaderHidden(true), 400);
    return () => clearTimeout(t);
  }, [initialLoading]);

  return (
    <div className="app">
      {!loaderHidden && (
        <div className={`loader-overlay${!initialLoading ? ' hidden' : ''}`} aria-hidden="true">
          <div className="spinner" />
          <div className="loader-brand"><Coffee size={30} />KOFFA</div>
          <p>Загружаем меню…</p>
        </div>
      )}
      <Header cartCount={count} />

      <main className="wrap">
        {loadError && <div className="alert error">{loadError}</div>}
        <Routes>
          <Route path="/" element={<MenuPage onAdd={add} />} />
          <Route path="/about" element={<AboutPage />} />
          <Route path="/contact" element={<ContactPage />} />
          <Route path="/cart" element={<CartPage products={allProducts} cart={cart} setQty={setQty} />} />
          <Route path="/checkout" element={<CheckoutPage products={allProducts} cart={cart} onDone={clear} />} />
          <Route path="*" element={<Navigate to="/" replace />} />
        </Routes>
      </main>

      <Footer />
    </div>
  );
}

export default function App() {
  return (
    <BrowserRouter>
      <ScrollToTop />
      <Shell />
    </BrowserRouter>
  );
}
