import api from './api';

export const inventoryService = {
  getAll: (params) => api.get('/inventories', { params }),
  getById: (id) => api.get(`/inventories/${id}`),
  create: (payload) => {
    return api.post('/inventories', payload, {
      headers: {
        'Content-Type': 'multipart/form-data',
      },
    });
  },
  update: (id, payload) => {
    // Note: for PUT requests with multipart/form-data in Laravel,
    // we need to use POST and add _method=PUT to the payload
    payload.append('_method', 'PUT');
    return api.post(`/inventories/${id}`, payload, {
      headers: {
        'Content-Type': 'multipart/form-data',
      },
    });
  },
  delete: (id) => api.delete(`/inventories/${id}`),
  deleteImage: (inventoryId, imageId) => api.delete(`/inventories/${inventoryId}/images/${imageId}`),
};
