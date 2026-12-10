import { Link } from 'react-router-dom';
import { Coffee, Leaf, Users } from 'lucide-react';

const TEAM = [
  { src: '/photos/team1.jpg', name: 'Анна', about: 'Основатель и roast-мастер. Отвечает за зерно и меню.' },
  { src: '/photos/team2.jpg', name: 'Мария', about: 'Шеф-бариста. Лёгкая рука и идеальная молочная пена.' },
  { src: '/photos/team3.jpg', name: 'Соня', about: 'Кондитер. Печёт круассаны и десерты каждое утро.' },
];

export function AboutPage() {
  return (
    <div className="view">
      <section className="page-hero">
        <p className="eyebrow">О кофейне KOFFA</p>
        <h1>Маленькая кофейня с большой любовью к зерну</h1>
        <p className="muted big">Мы обжариваем зерно маленькими партиями каждую неделю, печём выпечку каждое утро и верим, что хорошая кофейня — это прежде всего люди и атмосфера.</p>
      </section>

      <div className="gallery">
        <img src="/photos/interior1.jpg" alt="Интерьер кофейни" loading="lazy" />
        <img src="/photos/interior2.jpg" alt="Барная стойка кофейни" loading="lazy" />
        <img src="/photos/interior3.jpg" alt="Столик у окна" loading="lazy" />
      </div>

      <section className="section" style={{ paddingTop: 10 }}>
        <div className="stats">
          <div className="stat"><span>Лет работаем</span><strong>6</strong></div>
          <div className="stat"><span>Сортов зерна в меню</span><strong>8</strong></div>
          <div className="stat"><span>Чашек в день</span><strong>300+</strong></div>
          <div className="stat"><span>Рейтинг гостей</span><strong>4.9</strong></div>
        </div>

        <div className="panel">
          <h2>Наша история</h2>
          <p>KOFFA открылась в 2020 году с одной эспрессо-машиной, маленькой печкой и убеждением, что в нашем районе не хватает места, где можно спокойно выпить хороший кофе. Сегодня у нас своя мини-обжарка, собственная выпечка и команда из семи человек — но столики у окна мы сохранили те же.</p>
          <p>Этот сайт — одностраничное приложение (SPA) на React + TypeScript: меню, корзина и оформление заказа работают без перезагрузки страницы, а данные поставляет PHP API по MVC-архитектуре с серверным поиском, фильтрами и сортировкой.</p>
        </div>

        <h2>Наши принципы</h2>
        <div className="values">
          <article className="value-card">
            <span className="value-icon"><Leaf size={28} /></span>
            <h3>Свежее зерно</h3>
            <p className="muted">Обжариваем каждую неделю и не подаём зерно старше месяца. Происхождение зерна указано на каждой пачке.</p>
          </article>
          <article className="value-card">
            <span className="value-icon"><Coffee size={28} /></span>
            <h3>Честный вкус</h3>
            <p className="muted">Никаких ароматизаторов вместо кофе: вкус делают зерно, вода правильной температуры и руки бариста.</p>
          </article>
          <article className="value-card">
            <span className="value-icon"><Users size={28} /></span>
            <h3>Люди прежде всего</h3>
            <p className="muted">Помним постоянных гостей по именам и предпочтениям. Здесь не торопят и всегда нальют стакан воды.</p>
          </article>
        </div>

        <h2>Знакомьтесь с командой</h2>
        <div className="team-grid">
          {TEAM.map((member) => (
            <article key={member.name} className="team-card">
              <img src={member.src} alt={member.name} loading="lazy" />
              <div className="team-body"><h3>{member.name}</h3><p className="muted">{member.about}</p></div>
            </article>
          ))}
        </div>

        <h2>Как нас найти</h2>
        <div className="map-frame">
          <iframe
            title="Карта — кофейня KOFFA"
            src="https://www.openstreetmap.org/export/embed.html?bbox=37.5837%2C55.7552%2C37.6237%2C55.7752&layer=mapnik&marker=55.7652%2C37.6037"
            loading="lazy"
          />
        </div>
        <p className="muted map-caption">ул. Примерная, 12 · 2 минуты от метро · ежедневно 8:00–22:00</p>

        <div className="panel center">
          <h2>Загляните попробовать</h2>
          <p className="muted">Меню обновляется каждую неделю — а ещё у нас можно заказать онлайн и забрать без очереди.</p>
          <div className="hero-actions" style={{ justifyContent: 'center' }}>
            <Link className="btn" to="/">Смотреть меню</Link>
            <Link className="btn ghost" to="/contact">Как нас найти</Link>
          </div>
        </div>
      </section>
    </div>
  );
}
