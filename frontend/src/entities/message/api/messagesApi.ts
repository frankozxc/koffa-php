import { request } from '@/shared/api/http';

export interface ContactPayload {
  name: string;
  phone: string;
  message: string;
}

export function sendContact(payload: ContactPayload): Promise<{ ok: boolean }> {
  return request<{ ok: boolean }>('/api/contact.php', {
    method: 'POST',
    body: JSON.stringify(payload),
  });
}
