<script setup>
import { computed } from 'vue'
import { Doughnut } from 'vue-chartjs'
import {
  Chart as ChartJS,
  ArcElement,
  Tooltip,
  Legend,
} from 'chart.js'
import { ChartPieIcon } from '@heroicons/vue/24/outline'

ChartJS.register(ArcElement, Tooltip, Legend)

const props = defineProps({
  data: {
    type: Array,
    default: () => [],
  },
})

// Consistent palette — warm semantic tones matching status context
const PALETTE = [
  '#22c55e', '#f59e0b', '#ef4444', '#3b82f6',
  '#8b5cf6', '#14b8a6', '#f97316', '#6366f1',
]

const isEmpty = computed(() => !props.data || props.data.length === 0)

const chartData = computed(() => ({
  labels: props.data.map((item) => item.label),
  datasets: [
    {
      data: props.data.map((item) => item.value),
      backgroundColor: props.data.map((_, i) => PALETTE[i % PALETTE.length]),
      hoverOffset: 6,
      borderWidth: 2,
      borderColor: '#ffffff',
    },
  ],
}))

const chartOptions = {
  responsive: true,
  maintainAspectRatio: false,
  cutout: '65%',
  animation: {
    duration: 600,
    easing: 'easeOutQuart',
  },
  plugins: {
    legend: {
      display: true,
      position: 'bottom',
      labels: {
        color: '#374151',
        font: { size: 12 },
        padding: 16,
        usePointStyle: true,
        pointStyleWidth: 10,
      },
    },
    tooltip: {
      backgroundColor: '#1e1b4b',
      titleColor: '#c7d2fe',
      bodyColor: '#ffffff',
      padding: 10,
      cornerRadius: 8,
      callbacks: {
        label: (ctx) => ` ${ctx.label}: ${ctx.parsed.toLocaleString()} unit`,
      },
    },
  },
}
</script>

<template>
  <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
    <h2 class="mb-4 text-sm font-semibold text-gray-700">Inventaris per Status</h2>

    <!-- Empty State -->
    <div
      v-if="isEmpty"
      class="flex h-56 flex-col items-center justify-center gap-2 rounded-lg bg-gray-50"
    >
      <ChartPieIcon class="h-10 w-10 text-gray-300" />
      <p class="text-sm text-gray-400">Belum ada data status</p>
    </div>

    <!-- Doughnut Chart -->
    <div v-else class="h-56">
      <Doughnut :data="chartData" :options="chartOptions" />
    </div>
  </div>
</template>
