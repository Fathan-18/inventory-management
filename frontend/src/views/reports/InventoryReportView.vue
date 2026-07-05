<script setup>
import { onMounted, watch } from 'vue'
import { XCircleIcon, ArrowPathIcon } from '@heroicons/vue/24/outline'
import AppLayout from '@/components/layout/AppLayout.vue'
import AppNavbar from '@/components/layout/AppNavbar.vue'
import AppButton from '@/components/ui/AppButton.vue'
import ReportFilterPanel from '@/components/reports/ReportFilterPanel.vue'
import ReportSummaryCards from '@/components/reports/ReportSummaryCards.vue'
import ReportTable from '@/components/reports/ReportTable.vue'
import DashboardSkeleton from '@/components/dashboard/DashboardSkeleton.vue'
import { useReportStore } from '@/stores/report'

const store = useReportStore()

let filterTimeout
watch(
  () => store.filters,
  () => {
    clearTimeout(filterTimeout)
    filterTimeout = setTimeout(() => {
      store.fetchReport(1)
    }, 400)
  },
  { deep: true }
)

onMounted(() => {
  store.fetchReport()
})
</script>

<template>
  <AppLayout>
    <AppNavbar title="Laporan Inventaris" subtitle="Data laporan inventaris berdasarkan filter">
      <template #actions>
        <AppButton variant="secondary" :loading="store.loading" @click="store.fetchReport(1)">
          <ArrowPathIcon class="h-4 w-4" :class="{ 'animate-spin': store.loading }" />
          Refresh
        </AppButton>
      </template>
    </AppNavbar>
    
    <main class="p-6 space-y-6">
      
      <!-- Filter Panel -->
      <ReportFilterPanel />

      <!-- Error State -->
      <div
        v-if="store.error"
        class="flex flex-col items-center justify-center rounded-xl border border-red-200 bg-red-50 py-16 text-center"
      >
        <XCircleIcon class="mx-auto mb-3 h-12 w-12 text-red-400" />
        <p class="text-sm font-medium text-red-700">{{ store.error }}</p>
        <AppButton variant="secondary" class="mt-4" @click="store.fetchReport(1)">
          Coba Lagi
        </AppButton>
      </div>

      <template v-else>
        <!-- Loading Skeleton (Initial Load Only) -->
        <DashboardSkeleton v-if="store.loading && store.reportData.length === 0" />

        <div v-else class="space-y-6">
          <!-- Summary Cards -->
          <ReportSummaryCards />

          <!-- Report Table -->
          <ReportTable />
        </div>
      </template>

    </main>
  </AppLayout>
</template>
