import api from './api'

export const positionService = {
  async getAll() {
    const { data } = await api.get('/positions', { params: { all: true } })
    return data
  },
}
