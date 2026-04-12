import { Router, Request, Response } from 'express';
import { getAllItems, getItemByIdCallback, createItemCallback } from '../db';

const router = Router();

// GET /items
router.get('/', (_req: Request, res: Response) => {
  const items = getAllItems();
  res.json({ data: items });
});

/**
 * GET /items/:id
 *
 * Returns the item with the given id, or 404 if not found.
 */
router.get('/:id', (req: Request, res: Response) => {
  const id = parseInt(req.params.id, 10);

  if (isNaN(id)) {
    res.status(400).json({ error: 'Invalid id parameter' });
    return;
  }

  // Uses callback style (should be refactored to async/await)
  getItemByIdCallback(id, (err, item) => {
    if (err) {
      res.status(500).json({ error: 'Failed to retrieve item' });
      return;
    }
    if (!item) {
      res.status(404).json({ error: 'Item not found' });
      return;
    }
    res.json({ data: item });
  });
});

/**
 * POST /items
 *
 * Uses callback style (should be refactored to async/await)
 */
router.post('/', (req: Request, res: Response) => {
  const { name, description, price } = req.body;

  if (!name || !description || price === undefined) {
    res.status(400).json({ error: 'Missing required fields: name, description, price' });
    return;
  }

  createItemCallback(name, description, price, (err, item) => {
    if (err) {
      res.status(500).json({ error: 'Failed to create item' });
      return;
    }
    res.status(201).json({ data: item });
  });
});

export default router;
