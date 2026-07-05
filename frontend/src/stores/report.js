import { defineStore } from 'pinia';
import { ref } from 'vue';
import { reportService } from '@/services/reportService';

export const useReportStore = defineStore('report', () => {
  const loading = ref(false);
  const error = ref(null);

  // Filter state
  const filters = ref({
    search: '',
    category_id: '',
    inventory_status_id: '',
    department_id: '',
    assignment_status: '',
    purchase_date_start: '',
    purchase_date_end: '',
  });

  // Pagination state
  const pagination = ref({
    page: 1,
    per_page: 15,
    total: 0,
    last_page: 1,
  });

  // Data state
  const summary = ref({
    total_items: 0,
    total_value: 0,
    total_assigned: 0,
    total_unassigned: 0,
  });
  
  const reportData = ref([]);

  // Fetch Action
  async function fetchReport(page = 1) {
    loading.value = true;
    error.value = null;
    pagination.value.page = page;

    try {
      // Clean up empty filters before sending
      const params = {
        page: pagination.value.page,
        per_page: pagination.value.per_page,
      };

      for (const [key, value] of Object.entries(filters.value)) {
        if (value !== '' && value !== null) {
          params[key] = value;
        }
      }

      const res = await reportService.getInventoryReport(params);
      const payload = res.data.data;

      // Update state with response data
      summary.value = payload.summary;
      reportData.value = payload.report.data;
      
      pagination.value.total = payload.report.meta.total;
      pagination.value.last_page = payload.report.meta.last_page;

    } catch (err) {
      console.error('Failed to fetch inventory report:', err);
      error.value = 'Gagal memuat data laporan. Silakan coba lagi.';
    } finally {
      loading.value = false;
    }
  }

  // Helper to reset filters
  function resetFilters() {
    filters.value = {
      search: '',
      category_id: '',
      inventory_status_id: '',
      department_id: '',
      assignment_status: '',
      purchase_date_start: '',
      purchase_date_end: '',
    };
    fetchReport(1);
  }

  return {
    loading,
    error,
    filters,
    pagination,
    summary,
    reportData,
    fetchReport,
    resetFilters,
  };
});
