<script setup>
import { onMounted } from 'vue'
import { storeToRefs } from 'pinia'
import {
  UsersIcon,
  CubeIcon,
  TagIcon,
  BuildingOfficeIcon,
  CheckCircleIcon,
  XCircleIcon,
  ArrowPathIcon,
  ChartBarIcon,
} from '@heroicons/vue/24/outline'
import AppLayout from '@/components/layout/AppLayout.vue'
import AppNavbar from '@/components/layout/AppNavbar.vue'
import AppButton from '@/components/ui/AppButton.vue'
import StatCard from '@/components/dashboard/StatCard.vue'
import DashboardSkeleton from '@/components/dashboard/DashboardSkeleton.vue'
import { useDashboardStore } from '@/stores/dashboard'

const store = useDashboardStore()
const { loading, error, summary } = storeToRefs(store)

const statCards = [
  {
    key: 'total_members',
    label: 'Total Anggota',
    icon: UsersIcon,
    iconBgClass: 'bg-blue-100',
    iconTextClass: 'text-blue-600',
  },
  {
    key: 'total_inventory',
    label: 'Total Inventaris',
    icon: CubeIcon,
    iconBgClass: 'bg-violet-100',
    iconTextClass: 'text-violet-600',
  },
  {
    key: 'total_categories',
    label: 'Total Kategori',
    icon: TagIcon,
    iconBgClass: 'bg-amber-100',
    iconTextClass: 'text-amber-600',
  },
  {
    key: 'total_departments',
    label: 'Total Departemen',
    icon: BuildingOfficeIcon,
    iconBgClass: 'bg-teal-100',
    iconTextClass: 'text-teal-600',
  },
  {
    key: 'assigned_inventory',
    label: 'Inventaris Ditugaskan',
    icon: CheckCircleIcon,
    iconBgClass: 'bg-green-100',
    iconTextClass: 'text-green-600',
  },
  {
    key: 'unassigned_inventory',
    label: 'Inventaris Bebas',
    icon: XCircleIcon,
    iconBgClass: 'bg-red-100',
    iconTextClass: 'text-red-600',
  },
]

onMounted(() => store.fetchSummary())
</script>

<template>
  <AppLayout>
    <AppNavbar title="Dashboard" subtitle="Ringkasan data inventaris dan anggota organisasi">
      <template #actions>
        <AppButton variant="secondary" :loading="loading" @click="store.fetchSummary()">
          <ArrowPathIcon class="h-4 w-4" :class="{ 'animate-spin': loading }" />
          Refresh
        </AppButton>
      </template>
    </AppNavbar>

    <main class="space-y-6 p-6">

      <!-- Loading Skeleton -->
      <DashboardSkeleton v-if="loading" />

      <!-- Error State -->
      <div
        v-else-if="error"
        class="flex flex-col items-center justify-center rounded-xl border border-red-200 bg-red-50 py-16 text-center"
      >
        <XCircleIcon class="mx-auto mb-3 h-12 w-12 text-red-400" />
        <p class="text-sm font-medium text-red-700">{{ error }}</p>
        <AppButton variant="secondary" class="mt-4" @click="store.fetchSummary()">
          Coba Lagi
        </AppButton>
      </div>

      <!-- Dashboard Content -->
      <template v-else>

        <!-- Summary Cards -->
        <section>
          <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6">
            <StatCard
              v-for="card in statCards"
              :key="card.key"
              :label="card.label"
              :value="summary[card.key] ?? 0"
              :icon="card.icon"
              :icon-bg-class="card.iconBgClass"
              :icon-text-class="card.iconTextClass"
            />
          </div>
        </section>

        <!-- Charts Placeholder (Phase 3) -->
        <section class="grid grid-cols-1 gap-6 lg:grid-cols-2">
          <div class="rounded-xl border border-dashed border-gray-300 bg-white p-6 shadow-sm">
            <div class="mb-4 flex items-center gap-2 text-gray-500">
              <ChartBarIcon class="h-5 w-5" />
              <h2 class="text-sm font-semibold">Inventaris per Kategori</h2>
            </div>
            <div class="flex h-56 items-center justify-center rounded-lg bg-gray-50">
              <p class="text-sm text-gray-400">Grafik tersedia di Sprint 3 Phase 3</p>
            </div>
          </div>

          <div class="rounded-xl border border-dashed border-gray-300 bg-white p-6 shadow-sm">
            <div class="mb-4 flex items-center gap-2 text-gray-500">
              <ChartBarIcon class="h-5 w-5" />
              <h2 class="text-sm font-semibold">Inventaris per Status</h2>
            </div>
            <div class="flex h-56 items-center justify-center rounded-lg bg-gray-50">
              <p class="text-sm text-gray-400">Grafik tersedia di Sprint 3 Phase 3</p>
            </div>
          </div>
        </section>

        <!-- Recent Sections Placeholder (Phase 3) -->
        <section class="grid grid-cols-1 gap-6 lg:grid-cols-2">
          <div class="rounded-xl border border-dashed border-gray-300 bg-white p-6 shadow-sm">
            <h2 class="mb-4 text-sm font-semibold text-gray-500">Inventaris Terbaru</h2>
            <div class="flex h-40 items-center justify-center rounded-lg bg-gray-50">
              <p class="text-sm text-gray-400">Daftar tersedia di Sprint 3 Phase 3</p>
            </div>
          </div>

          <div class="rounded-xl border border-dashed border-gray-300 bg-white p-6 shadow-sm">
            <h2 class="mb-4 text-sm font-semibold text-gray-500">Anggota Terbaru</h2>
            <div class="flex h-40 items-center justify-center rounded-lg bg-gray-50">
              <p class="text-sm text-gray-400">Daftar tersedia di Sprint 3 Phase 3</p>
            </div>
          </div>
        </section>

      </template>
    </main>
  </AppLayout>
</template>
