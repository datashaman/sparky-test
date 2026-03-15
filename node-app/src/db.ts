export interface Item {
  id: number;
  name: string;
  description: string;
  price: number;
  createdAt: string;
}

// In-memory database
const items: Item[] = [
  { id: 1, name: 'Widget', description: 'A useful widget', price: 9.99, createdAt: '2024-01-15' },
  { id: 2, name: 'Gadget', description: 'A fancy gadget', price: 24.99, createdAt: '2024-02-20' },
  { id: 3, name: 'Doohickey', description: 'An essential doohickey', price: 14.99, createdAt: '2024-03-10' },
];

let nextId = 4;

export function getAllItems(): Item[] {
  return items;
}

export function getItemById(id: number): Item | undefined {
  return items.find(item => item.id === id);
}

export function createItem(name: string, description: string, price: number): Item {
  const item: Item = {
    id: nextId++,
    name,
    description,
    price,
    createdAt: new Date().toISOString().split('T')[0],
  };
  items.push(item);
  return item;
}

// Callback-style API (deliberately old-fashioned — agent should refactor to async/await)
export function getItemByIdCallback(
  id: number,
  callback: (err: Error | null, item?: Item) => void
): void {
  setTimeout(() => {
    const item = items.find(i => i.id === id);
    if (item) {
      callback(null, item);
    } else {
      callback(new Error('Item not found'));
    }
  }, 10);
}

export function createItemCallback(
  name: string,
  description: string,
  price: number,
  callback: (err: Error | null, item?: Item) => void
): void {
  setTimeout(() => {
    try {
      const item = createItem(name, description, price);
      callback(null, item);
    } catch (err) {
      callback(err as Error);
    }
  }, 10);
}
