import { Link, NavLink } from 'react-router-dom';
import { Coffee } from 'lucide-react';

export function Header({ cartCount }: { cartCount: number }) {
  return (
    <header className="topbar">
      <div className="wrap topbar-in">
        <Link className="logo" to="/">
          <Coffee size={26} />KOFFA
        </Link>
        <nav>
          <NavLink to="/" end>Меню</NavLink>
          <NavLink to="/about">О нас</NavLink>
          <NavLink to="/contact">Контакты</NavLink>
          <NavLink to="/cart">
            Корзина
            {cartCount > 0 && <span className="badge">{cartCount}</span>}
          </NavLink>
          <a href="/admin/">Админка</a>
        </nav>
      </div>
    </header>
  );
}
