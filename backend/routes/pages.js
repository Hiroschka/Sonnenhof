const express = require('express');
const Page = require('../models/Page');
const auth = require('../middleware/auth');
const router = express.Router();

// Get all pages
router.get('/', async (req, res) => {
  try {
    const pages = await Page.find({ isPublished: true });
    res.json(pages);
  } catch (error) {
    res.status(500).json({ error: error.message });
  }
});

// Get page by slug
router.get('/:slug', async (req, res) => {
  try {
    const page = await Page.findOne({ slug: req.params.slug, isPublished: true });
    if (!page) return res.status(404).json({ message: 'Page not found' });
    res.json(page);
  } catch (error) {
    res.status(500).json({ error: error.message });
  }
});

// Create page (admin)
router.post('/', auth, async (req, res) => {
  try {
    const { title, slug, content, description, heroImage, isPublished } = req.body;
    const page = new Page({ title, slug, content, description, heroImage, isPublished });
    await page.save();
    res.status(201).json(page);
  } catch (error) {
    res.status(500).json({ error: error.message });
  }
});

// Update page (admin)
router.put('/:id', auth, async (req, res) => {
  try {
    const page = await Page.findByIdAndUpdate(req.params.id, req.body, { new: true });
    if (!page) return res.status(404).json({ message: 'Page not found' });
    res.json(page);
  } catch (error) {
    res.status(500).json({ error: error.message });
  }
});

// Delete page (admin)
router.delete('/:id', auth, async (req, res) => {
  try {
    const page = await Page.findByIdAndDelete(req.params.id);
    if (!page) return res.status(404).json({ message: 'Page not found' });
    res.json({ message: 'Page deleted' });
  } catch (error) {
    res.status(500).json({ error: error.message });
  }
});

module.exports = router;
