<script setup>
import { computed } from 'vue'
import {
  CubeIcon,
  BanknotesIcon,
  CheckCircleIcon,
  XCircleIcon,
} from '@heroicons/vue/24/outline'
import StatCard from '@/components/dashboard/StatCard.vue'
import { useReportStore } from '@/stores/report'
import { storeToRefs } from 'pinia'

const store = useReportStore()
const { summary } = storeToRefs(store)

const formattedTotalValue = computed(() => {
  return new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    minimumFractionDigits: 0,
    maximumFractionDigits: 0,
  }).format(summary.value.total_value || 0)
})

const statCards = computed(() => [
  {
    key: 'total_items',
    label: 'Total Items',
    value: summary.value.total_items || 0,
    icon: CubeIcon,
    iconBgClass: 'bg-blue-100',
    iconTextClass: 'text-blue-600',
  },
  {
    key: 'total_value',
    label: 'Total Nilai (Rp)',
    value: formattedTotalValue.value,
    icon: BanknotesIcon,
    iconBgClass: 'bg-emerald-100',
    iconTextClass: 'text-emerald-600',
  },
  {
    key: 'total_assigned',
    label: 'Ditugaskan',
    value: summary.value.total_assigned || 0,
    icon: CheckCircleIcon,
    iconBgClass: 'bg-indigo-100',
    iconTextClass: 'text-indigo-600',
  },
  {
    key: 'total_unassigned',
    label: 'Belum Ditugaskan',
    value: summary.value.total_unassigned || 0,
    icon: XCircleIcon,
    iconBgClass: 'bg-amber-100',
    iconTextClass: 'text-amber-600',
  },
])
</script>

<template>
  <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
    <StatCard
      v-for="card in statCards"
      :key="card.key"
      :label="card.label"
      :value="card.value"
      :icon="card.icon"
      :icon-bg-class="card.iconBgClass"
      :icon-text-class="card.iconTextClass"
    />
  </div>
</template>
