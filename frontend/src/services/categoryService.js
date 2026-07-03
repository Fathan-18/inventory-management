import api from './api';

export const categoryService = {
  getAll: (params = {}) => api.get('/categories', { params: { ...params, all: true } }),
  getList: (params) => api.get('/categories', { params }),
  getById: (id) => api.get(`/categories/${id}`),
  create: (payload) => api.post('/categories', payload),
  update: (id, payload) => api.put(`/categories/${id}`, payload),
  delete: (id) => api.delete(`/categories/${id}`),
};
