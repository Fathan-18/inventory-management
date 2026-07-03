import api from './api';

export const inventoryStatusService = {
  getAll: (params = {}) => api.get('/inventory-statuses', { params: { ...params, all: true } }),
  getList: (params) => api.get('/inventory-statuses', { params }),
  getById: (id) => api.get(`/inventory-statuses/${id}`),
  create: (payload) => api.post('/inventory-statuses', payload),
  update: (id, payload) => api.put(`/inventory-statuses/${id}`, payload),
  delete: (id) => api.delete(`/inventory-statuses/${id}`),
};
