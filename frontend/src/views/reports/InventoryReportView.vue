<script setup>
import AppLayout from '@/components/layout/AppLayout.vue'
import AppNavbar from '@/components/layout/AppNavbar.vue'
import { useReportStore } from '@/stores/report'
import { onMounted } from 'vue'

const store = useReportStore()

onMounted(() => {
  store.fetchReport()
})
</script>

<template>
  <AppLayout>
    <AppNavbar title="Laporan Inventaris" subtitle="Data laporan inventaris berdasarkan filter" />
    <main class="p-6 space-y-6">
      <div v-if="store.loading" class="text-gray-500">Memuat data laporan...</div>
      <div v-else-if="store.error" class="text-red-500">{{ store.error }}</div>
      <div v-else>
        <p class="text-gray-500 text-sm">UI Laporan akan diimplementasikan pada Phase 3.</p>
        <p class="mt-4 text-xs text-gray-400">Total Items: {{ store.summary.total_items }}</p>
      </div>
    </main>
  </AppLayout>
</template>
