async function request(path, options = {}) {
  const res = await fetch(path, {
    ...options,
    headers: { 'Content-Type': 'application/json', ...(options.headers || {}) },
  });
  const data = await res.json().catch(() => ({}));
  if (!res.ok) throw new Error(data.error || `HTTP ${res.status}`);
  return data;
}

export const api = {
  products(params = {}) {
    const qs = new URLSearchParams();
    for (const [key, value] of Object.entries(params)) {
      if (value !== '' && value != null && value !== 'default') qs.set(key, value);
    }
    const suffix = qs.toString() ? `?${qs}` : '';
    return request(`/api/products.php${suffix}`);
  },
  createOrder(payload) {
    return request('/api/order.php', { method: 'POST', body: JSON.stringify(payload) });
  },
  sendContact(payload) {
    return request('/api/contact.php', { method: 'POST', body: JSON.stringify(payload) });
  },
};
