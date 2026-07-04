import { defineStore } from 'pinia';
import { ref, reactive } from 'vue';
import { inventoryService } from '@/services/inventoryService';
import { categoryService } from '@/services/categoryService';
import { inventoryStatusService } from '@/services/inventoryStatusService';

export const useInventoryStore = defineStore('inventory', () => {
  // Dropdown options (loaded once, shared between list and modal)
  const categories = ref([]);
  const statuses = ref([]);

  // List state
  const inventories = ref([]);
  const pagination = reactive({
    current_page: 1,
    last_page: 1,
    per_page: 10,
    total: 0,
  });
  
  const filters = reactive({
    search: '',
    category_id: '',
    inventory_status_id: '',
    department_id: '',
  });
  
  const loading = ref(false);

  async function fetchInventories(page = 1) {
    loading.value = true;
    try {
      const activeFilters = Object.fromEntries(
        Object.entries(filters).filter(([, v]) => v !== '' && v !== null)
      );

      const res = await inventoryService.getAll({
        page,
        per_page: pagination.per_page,
        ...activeFilters,
      });
      
      const responseData = res.data.data || {};
      inventories.value = responseData.items || [];
      
      if (responseData.meta) {
        Object.assign(pagination, responseData.meta);
      }
    } catch (error) {
      console.error('Failed to fetch inventories:', error);
      inventories.value = [];
    } finally {
      loading.value = false;
    }
  }

  async function fetchFilterOptions() {
    try {
      const [catRes, statusRes] = await Promise.all([
        categoryService.getAll(),
        inventoryStatusService.getAll(),
      ]);
      categories.value = catRes.data.data || [];
      statuses.value = statusRes.data.data || [];
    } catch (error) {
      console.error('Failed to fetch filter options:', error);
    }
  }

  function resetFilters() {
    Object.assign(filters, { 
      search: '', 
      category_id: '', 
      inventory_status_id: '', 
      department_id: '' 
    });
  }

  return {
    categories,
    statuses,
    inventories,
    pagination,
    filters,
    loading,
    fetchInventories,
    fetchFilterOptions,
    resetFilters,
  };
});
