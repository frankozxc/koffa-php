export function money(value: number | string | null | undefined): string {
  return `${Number(value || 0).toLocaleString('ru-RU')} ₽`;
}
