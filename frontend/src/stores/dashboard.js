import { defineStore } from 'pinia';
import { ref } from 'vue';
import { dashboardService } from '@/services/dashboardService';

export const useDashboardStore = defineStore('dashboard', () => {
  const loading = ref(false);
  const error = ref(null);
  const generatedAt = ref(null);

  const summary = ref({
    total_members: 0,
    total_inventory: 0,
    total_categories: 0,
    total_departments: 0,
    assigned_inventory: 0,
    unassigned_inventory: 0,
  });

  const charts = ref({
    by_category: [],
    by_status: [],
  });

  const recent = ref({
    inventories: [],
    members: [],
  });

  async function fetchSummary() {
    loading.value = true;
    error.value = null;

    try {
      const res = await dashboardService.getSummary();
      const payload = res.data;

      generatedAt.value = payload.generated_at ?? null;
      summary.value = payload.data?.summary ?? summary.value;
      charts.value = payload.data?.charts ?? charts.value;
      recent.value = payload.data?.recent ?? recent.value;
    } catch (err) {
      console.error('Failed to fetch dashboard summary:', err);
      error.value = 'Gagal memuat data dashboard. Silakan coba lagi.';
    } finally {
      loading.value = false;
    }
  }

  return {
    loading,
    error,
    generatedAt,
    summary,
    charts,
    recent,
    fetchSummary,
  };
});
