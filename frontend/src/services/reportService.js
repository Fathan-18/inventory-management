import api from './api';

export const reportService = {
  getInventoryReport: (params) => api.get('/reports/inventory', { params }),
};
