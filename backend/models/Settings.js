const mongoose = require('mongoose');

const settingsSchema = new mongoose.Schema({
  siteName: {
    type: String,
    default: 'Sonnenhof Reittherapie',
  },
  siteDescription: String,
  contactEmail: String,
  contactPhone: String,
  address: String,
  coordinates: {
    lat: Number,
    lng: Number,
  },
  socialMedia: {
    facebook: String,
    instagram: String,
    twitter: String,
  },
  logo: String,
  favicon: String,
  updatedAt: {
    type: Date,
    default: Date.now,
  },
});

module.exports = mongoose.model('Settings', settingsSchema);
