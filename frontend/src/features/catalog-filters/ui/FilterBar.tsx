interface FilterBarProps {
  q: string;
  setQ: (v: string) => void;
  maxPrice: string;
  setMaxPrice: (v: string) => void;
  sort: string;
  setSort: (v: string) => void;
  onReset: () => void;
}

export function FilterBar({ q, setQ, maxPrice, setMaxPrice, sort, setSort, onReset }: FilterBarProps) {
  return (
    <form className="filter-bar" onSubmit={(e) => e.preventDefault()}>
      <label className="grow">Поиск
        <input name="q" value={q} onChange={(e) => setQ(e.target.value)} placeholder="Название или описание…" />
      </label>
      <label>Цена до, ₽
        <input type="number" name="max_price" min="0" step="10" value={maxPrice} onChange={(e) => setMaxPrice(e.target.value)} placeholder="Любая" />
      </label>
      <label>Сортировка
        <select name="sort" value={sort} onChange={(e) => setSort(e.target.value)}>
          <option value="default">По умолчанию</option>
          <option value="price_asc">Сначала дешевле</option>
          <option value="price_desc">Сначала дороже</option>
          <option value="name">По названию</option>
          <option value="new">Сначала новые</option>
        </select>
      </label>
      <button className="btn ghost" type="button" onClick={onReset}>Сбросить</button>
    </form>
  );
}
