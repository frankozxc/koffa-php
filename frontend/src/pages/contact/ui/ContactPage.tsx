import { ArrowRight, Clock, MapPin, Phone } from 'lucide-react';
import { ContactForm } from '@/features/contact-form/ui/ContactForm';

export function ContactPage() {
  return (
    <div className="view">
      <section className="page-hero">
        <p className="eyebrow">Контакты</p>
        <h1>Как нас найти</h1>
        <p className="muted big">Мы в двух минутах от метро. Заходите на кофе — или напишите нам, если есть вопросы.</p>
      </section>

      <section className="section" style={{ paddingTop: 28 }}>
        <div className="contact-cards">
          <article className="contact-card">
            <span className="value-icon"><MapPin size={28} /></span>
            <h3>Адрес</h3>
            <p className="muted">ул. Примерная, 12<br />вход с торца здания, вывеска KOFFA</p>
          </article>
          <article className="contact-card">
            <span className="value-icon"><Clock size={28} /></span>
            <h3>Часы работы</h3>
            <p className="muted">Ежедневно 8:00–22:00<br />кухня до 21:30</p>
          </article>
          <article className="contact-card">
            <span className="value-icon"><Phone size={28} /></span>
            <h3>Телефон и почта</h3>
            <p className="muted">+7 (900) 000-00-00<br />hello@koffa.demo</p>
          </article>
        </div>

        <div className="map-panel">
          <span className="map-pin"><MapPin size={54} /></span>
          <h3>ул. Примерная, 12</h3>
          <p>2 минуты от метро, рядом есть парковка для велосипедов</p>
          <a className="btn" href="https://yandex.ru/maps/?text=%D1%83%D0%BB.%20%D0%9F%D1%80%D0%B8%D0%BC%D0%B5%D1%80%D0%BD%D0%B0%D1%8F%2C%2012" target="_blank" rel="noreferrer">
            Построить маршрут <ArrowRight size={18} />
          </a>
        </div>

        <h2>Напишите нам</h2>
        <ContactForm />
      </section>
    </div>
  );
}
