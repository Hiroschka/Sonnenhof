import axios from 'axios';

const API_URL = process.env.NEXT_PUBLIC_API_URL || 'http://localhost:5000';

export const auth = {
  login: (email, password) => 
    axios.post(`${API_URL}/api/auth/login`, { email, password }),
  register: (email, password, name) => 
    axios.post(`${API_URL}/api/auth/register`, { email, password, name }),
};

export const pages = {
  getAll: () => axios.get(`${API_URL}/api/pages`),
  getBySlug: (slug) => axios.get(`${API_URL}/api/pages/${slug}`),
  create: (data, token) => 
    axios.post(`${API_URL}/api/pages`, data, { headers: { Authorization: `Bearer ${token}` } }),
  update: (id, data, token) => 
    axios.put(`${API_URL}/api/pages/${id}`, data, { headers: { Authorization: `Bearer ${token}` } }),
  delete: (id, token) => 
    axios.delete(`${API_URL}/api/pages/${id}`, { headers: { Authorization: `Bearer ${token}` } }),
};

export const services = {
  getAll: () => axios.get(`${API_URL}/api/services`),
  getById: (id) => axios.get(`${API_URL}/api/services/${id}`),
  create: (data, token) => 
    axios.post(`${API_URL}/api/services`, data, { headers: { Authorization: `Bearer ${token}` } }),
  update: (id, data, token) => 
    axios.put(`${API_URL}/api/services/${id}`, data, { headers: { Authorization: `Bearer ${token}` } }),
  delete: (id, token) => 
    axios.delete(`${API_URL}/api/services/${id}`, { headers: { Authorization: `Bearer ${token}` } }),
};

export const testimonials = {
  getAll: () => axios.get(`${API_URL}/api/testimonials`),
  create: (data, token) => 
    axios.post(`${API_URL}/api/testimonials`, data, { headers: { Authorization: `Bearer ${token}` } }),
  update: (id, data, token) => 
    axios.put(`${API_URL}/api/testimonials/${id}`, data, { headers: { Authorization: `Bearer ${token}` } }),
  delete: (id, token) => 
    axios.delete(`${API_URL}/api/testimonials/${id}`, { headers: { Authorization: `Bearer ${token}` } }),
};

export const gallery = {
  getAll: () => axios.get(`${API_URL}/api/gallery`),
  create: (data, token) => 
    axios.post(`${API_URL}/api/gallery`, data, { headers: { Authorization: `Bearer ${token}` } }),
  update: (id, data, token) => 
    axios.put(`${API_URL}/api/gallery/${id}`, data, { headers: { Authorization: `Bearer ${token}` } }),
  delete: (id, token) => 
    axios.delete(`${API_URL}/api/gallery/${id}`, { headers: { Authorization: `Bearer ${token}` } }),
};

export const blog = {
  getAll: () => axios.get(`${API_URL}/api/blog`),
  getBySlug: (slug) => axios.get(`${API_URL}/api/blog/${slug}`),
  create: (data, token) => 
    axios.post(`${API_URL}/api/blog`, data, { headers: { Authorization: `Bearer ${token}` } }),
  update: (id, data, token) => 
    axios.put(`${API_URL}/api/blog/${id}`, data, { headers: { Authorization: `Bearer ${token}` } }),
  delete: (id, token) => 
    axios.delete(`${API_URL}/api/blog/${id}`, { headers: { Authorization: `Bearer ${token}` } }),
};

export const contact = {
  submit: (data) => axios.post(`${API_URL}/api/contact`, data),
  getAll: (token) => axios.get(`${API_URL}/api/contact`, { headers: { Authorization: `Bearer ${token}` } }),
  markAsRead: (id, token) => 
    axios.put(`${API_URL}/api/contact/${id}/read`, {}, { headers: { Authorization: `Bearer ${token}` } }),
  delete: (id, token) => 
    axios.delete(`${API_URL}/api/contact/${id}`, { headers: { Authorization: `Bearer ${token}` } }),
};

export const settings = {
  get: () => axios.get(`${API_URL}/api/settings`),
  update: (data, token) => 
    axios.put(`${API_URL}/api/settings`, data, { headers: { Authorization: `Bearer ${token}` } }),
};
