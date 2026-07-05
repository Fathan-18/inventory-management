<script setup>
import { computed } from 'vue'
import { Bar } from 'vue-chartjs'
import {
  Chart as ChartJS,
  CategoryScale,
  LinearScale,
  BarElement,
  Title,
  Tooltip,
  Legend,
} from 'chart.js'
import { ChartBarIcon } from '@heroicons/vue/24/outline'

ChartJS.register(CategoryScale, LinearScale, BarElement, Title, Tooltip, Legend)

const props = defineProps({
  data: {
    type: Array,
    default: () => [],
  },
})

// Consistent palette — cool indigo/violet tones
const PALETTE = [
  '#6366f1', '#8b5cf6', '#a78bfa', '#818cf8',
  '#c4b5fd', '#7c3aed', '#4f46e5', '#5b21b6',
]

const isEmpty = computed(() => !props.data || props.data.length === 0)

const chartData = computed(() => ({
  labels: props.data.map((item) => item.label),
  datasets: [
    {
      label: 'Jumlah',
      data: props.data.map((item) => item.value),
      backgroundColor: props.data.map((_, i) => PALETTE[i % PALETTE.length]),
      borderRadius: 6,
      borderSkipped: false,
      borderWidth: 0,
    },
  ],
}))

const chartOptions = {
  responsive: true,
  maintainAspectRatio: false,
  animation: {
    duration: 600,
    easing: 'easeOutQuart',
  },
  plugins: {
    legend: {
      display: false,
    },
    tooltip: {
      backgroundColor: '#1e1b4b',
      titleColor: '#c7d2fe',
      bodyColor: '#ffffff',
      padding: 10,
      cornerRadius: 8,
      callbacks: {
        label: (ctx) => ` ${ctx.parsed.y.toLocaleString()} unit`,
      },
    },
  },
  scales: {
    x: {
      grid: {
        display: false,
      },
      ticks: {
        color: '#6b7280',
        font: { size: 12 },
      },
    },
    y: {
      beginAtZero: true,
      grid: {
        color: '#f3f4f6',
      },
      ticks: {
        color: '#6b7280',
        font: { size: 12 },
        precision: 0,
      },
    },
  },
}
</script>

<template>
  <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
    <h2 class="mb-4 text-sm font-semibold text-gray-700">Inventaris per Kategori</h2>

    <!-- Empty State -->
    <div
      v-if="isEmpty"
      class="flex h-56 flex-col items-center justify-center gap-2 rounded-lg bg-gray-50"
    >
      <ChartBarIcon class="h-10 w-10 text-gray-300" />
      <p class="text-sm text-gray-400">Belum ada data kategori</p>
    </div>

    <!-- Bar Chart -->
    <div v-else class="h-56">
      <Bar :data="chartData" :options="chartOptions" />
    </div>
  </div>
</template>
