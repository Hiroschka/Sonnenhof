const express = require('express');
const GalleryImage = require('../models/GalleryImage');
const auth = require('../middleware/auth');
const router = express.Router();

// Get all gallery images
router.get('/', async (req, res) => {
  try {
    const images = await GalleryImage.find({ isPublished: true }).sort({ order: 1 });
    res.json(images);
  } catch (error) {
    res.status(500).json({ error: error.message });
  }
});

// Create gallery image (admin)
router.post('/', auth, async (req, res) => {
  try {
    const image = new GalleryImage(req.body);
    await image.save();
    res.status(201).json(image);
  } catch (error) {
    res.status(500).json({ error: error.message });
  }
});

// Update gallery image (admin)
router.put('/:id', auth, async (req, res) => {
  try {
    const image = await GalleryImage.findByIdAndUpdate(req.params.id, req.body, { new: true });
    if (!image) return res.status(404).json({ message: 'Gallery image not found' });
    res.json(image);
  } catch (error) {
    res.status(500).json({ error: error.message });
  }
});

// Delete gallery image (admin)
router.delete('/:id', auth, async (req, res) => {
  try {
    const image = await GalleryImage.findByIdAndDelete(req.params.id);
    if (!image) return res.status(404).json({ message: 'Gallery image not found' });
    res.json({ message: 'Gallery image deleted' });
  } catch (error) {
    res.status(500).json({ error: error.message });
  }
});

module.exports = router;
