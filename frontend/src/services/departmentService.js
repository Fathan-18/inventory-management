import api from './api'

export const departmentService = {
  async getAll() {
    const { data } = await api.get('/departments', { params: { all: true } })
    return data
  },
}
