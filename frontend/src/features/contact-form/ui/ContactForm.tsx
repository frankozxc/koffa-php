import { useState } from 'react';
import { sendContact } from '@/entities/message/api/messagesApi';

export function ContactForm() {
  const [form, setForm] = useState({ name: '', phone: '', message: '' });
  const [sent, setSent] = useState(false);
  const [error, setError] = useState('');
  const [sending, setSending] = useState(false);

  async function submit(e: React.FormEvent) {
    e.preventDefault();
    setError('');
    setSending(true);
    try {
      await sendContact(form);
      setSent(true);
      setForm({ name: '', phone: '', message: '' });
    } catch (err) {
      setError(err instanceof Error ? err.message : 'Ошибка отправки');
    } finally {
      setSending(false);
    }
  }

  return (
    <>
      {sent && <div className="alert success">Сообщение отправлено! Мы свяжемся с вами в ближайшее рабочее время.</div>}
      {error && <div className="alert error">{error}</div>}
      <form className="panel form contact-form" onSubmit={submit}>
        <label>Ваше имя
          <input required value={form.name} onChange={(e) => setForm({ ...form, name: e.target.value })} placeholder="Как к вам обращаться" />
        </label>
        <label>Телефон
          <input required value={form.phone} onChange={(e) => setForm({ ...form, phone: e.target.value })} placeholder="+7 ___ ___-__-__" />
        </label>
        <label>Сообщение
          <textarea required rows={4} value={form.message} onChange={(e) => setForm({ ...form, message: e.target.value })} placeholder="Забронировать столик, заказать торт к празднику, задать вопрос..." />
        </label>
        <button className="btn" type="submit" disabled={sending}>{sending ? 'Отправляем…' : 'Отправить сообщение'}</button>
      </form>
    </>
  );
}
