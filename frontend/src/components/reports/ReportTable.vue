<script setup>
import { computed } from 'vue'
import { PhotoIcon, CubeIcon } from '@heroicons/vue/24/outline'
import AppTable from '@/components/ui/AppTable.vue'
import AppBadge from '@/components/ui/AppBadge.vue'
import AppPagination from '@/components/ui/AppPagination.vue'
import { useReportStore } from '@/stores/report'

const store = useReportStore()

const columns = [
  { key: 'image', label: 'Foto' },
  { key: 'code', label: 'Kode' },
  { key: 'item', label: 'Nama Barang' },
  { key: 'category', label: 'Kategori' },
  { key: 'status', label: 'Status' },
  { key: 'quantity', label: 'Qty' },
  { key: 'member', label: 'Ditugaskan Ke' },
  { key: 'purchase_date', label: 'Tgl Beli' },
  { key: 'purchase_price', label: 'Harga Beli' },
]

function getPrimaryImageUrl(inventory) {
  if (!inventory.images || inventory.images.length === 0) return null
  const primary = inventory.images.find(img => img.is_primary)
  return primary ? primary.url : inventory.images[0].url
}

function formatDate(dateString) {
  if (!dateString) return '-'
  const date = new Date(dateString)
  return date.toLocaleDateString('id-ID', {
    day: '2-digit',
    month: 'short',
    year: 'numeric'
  })
}

function formatCurrency(value) {
  if (value === null || value === undefined) return '-'
  return new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    minimumFractionDigits: 0,
    maximumFractionDigits: 0,
  }).format(value)
}

function handlePageChange(page) {
  store.fetchReport(page)
}
</script>

<template>
  <div>
    <AppTable :columns="columns" :loading="store.loading">
      <tr v-for="inventory in store.reportData" :key="inventory.id" class="hover:bg-gray-50 transition-colors duration-200">
        <td class="whitespace-nowrap px-6 py-4">
          <div class="flex h-12 w-12 items-center justify-center overflow-hidden rounded-lg bg-gray-50 border border-gray-200 shadow-sm">
            <img
              v-if="getPrimaryImageUrl(inventory)"
              :src="getPrimaryImageUrl(inventory)"
              :alt="inventory.name"
              class="h-full w-full object-cover"
            />
            <PhotoIcon v-else class="h-6 w-6 text-gray-400" />
          </div>
        </td>
        <td class="whitespace-nowrap px-6 py-4">
          <span class="text-xs font-mono bg-gray-100 text-gray-600 px-1.5 py-0.5 rounded">{{ inventory.code }}</span>
        </td>
        <td class="whitespace-nowrap px-6 py-4">
          <p class="text-sm font-bold text-gray-900">{{ inventory.name }}</p>
          <p class="text-xs text-gray-400 mt-0.5">SN: {{ inventory.serial_number || '-' }}</p>
        </td>
        <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-700">
          {{ inventory.category?.name || '-' }}
        </td>
        <td class="whitespace-nowrap px-6 py-4">
          <AppBadge v-if="inventory.inventory_status" :variant="inventory.inventory_status.name === 'Baik' ? 'success' : (inventory.inventory_status.name === 'Rusak' ? 'danger' : 'warning')">
            {{ inventory.inventory_status.name }}
          </AppBadge>
          <span v-else>-</span>
        </td>
        <td class="whitespace-nowrap px-6 py-4 text-sm font-semibold text-gray-700">
          {{ inventory.quantity }}
        </td>
        <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-700">
          <template v-if="inventory.member">
            <p class="font-medium text-gray-900">{{ inventory.member.name }}</p>
            <p class="text-xs text-gray-500">{{ inventory.member.department?.name }}</p>
          </template>
          <span v-else class="text-gray-400 italic">-</span>
        </td>
        <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-700">
          {{ formatDate(inventory.purchase_date) }}
        </td>
        <td class="whitespace-nowrap px-6 py-4 text-sm font-medium text-gray-900">
          {{ formatCurrency(inventory.purchase_price) }}
        </td>
      </tr>
      <tr v-if="store.reportData.length === 0 && !store.loading">
        <td colspan="9" class="px-6 py-16 text-center">
          <CubeIcon class="mx-auto h-12 w-12 text-gray-300 mb-3" />
          <p class="text-sm font-medium text-gray-900">Data tidak ditemukan</p>
          <p class="text-sm text-gray-500 mt-1">Coba sesuaikan filter pencarian untuk melihat hasil lainnya.</p>
        </td>
      </tr>
    </AppTable>

    <div class="mt-4 flex items-center justify-between">
      <div class="text-sm text-gray-500">
        Menampilkan data ke-{{ (store.pagination.page - 1) * store.pagination.per_page + (store.reportData.length ? 1 : 0) }} 
        hingga {{ (store.pagination.page - 1) * store.pagination.per_page + store.reportData.length }} 
        dari <span class="font-semibold">{{ store.pagination.total }}</span> laporan
      </div>
      <AppPagination
        v-if="store.pagination.total > 0"
        :current-page="store.pagination.page"
        :last-page="store.pagination.last_page"
        :total="store.pagination.total"
        :per-page="store.pagination.per_page"
        @page-change="handlePageChange"
      />
    </div>
  </div>
</template>
