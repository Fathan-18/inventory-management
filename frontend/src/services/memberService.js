import api from './api'

export const memberService = {
  async getAll(params = {}) {
    const { data } = await api.get('/members', { params })
    return data
  },

  async getById(id) {
    const { data } = await api.get(`/members/${id}`)
    return data
  },

  async create(payload) {
    const { data } = await api.post('/members', payload, {
      headers: { 'Content-Type': 'multipart/form-data' },
    })
    return data
  },

  async update(id, payload) {
    const { data } = await api.put(`/members/${id}`, payload, {
      headers: { 'Content-Type': 'multipart/form-data' },
    })
    return data
  },

  async delete(id) {
    const { data } = await api.delete(`/members/${id}`)
    return data
  },
}
