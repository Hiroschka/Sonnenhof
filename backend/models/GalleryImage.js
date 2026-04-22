const mongoose = require('mongoose');

const galleryImageSchema = new mongoose.Schema({
  title: String,
  image: {
    type: String,
    required: true,
  },
  category: String,
  order: {
    type: Number,
    default: 0,
  },
  isPublished: {
    type: Boolean,
    default: false,
  },
  createdAt: {
    type: Date,
    default: Date.now,
  },
});

module.exports = mongoose.model('GalleryImage', galleryImageSchema);
