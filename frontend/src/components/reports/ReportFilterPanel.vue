<script setup>
import { ref, onMounted } from 'vue'
import { ArrowPathIcon } from '@heroicons/vue/24/outline'
import AppInput from '@/components/ui/AppInput.vue'
import AppSelect from '@/components/ui/AppSelect.vue'
import AppButton from '@/components/ui/AppButton.vue'
import { useReportStore } from '@/stores/report'
import { categoryService } from '@/services/categoryService'
import { inventoryStatusService } from '@/services/inventoryStatusService'
import { departmentService } from '@/services/departmentService'

const store = useReportStore()

const categoryOptions = ref([{ value: '', label: 'Semua Kategori' }])
const statusOptions = ref([{ value: '', label: 'Semua Status' }])
const departmentOptions = ref([{ value: '', label: 'Semua Departemen' }])

const assignmentOptions = [
  { value: '', label: 'Semua (Assigned / Unassigned)' },
  { value: 'assigned', label: 'Ditugaskan (Assigned)' },
  { value: 'unassigned', label: 'Belum Ditugaskan (Unassigned)' },
]

async function loadOptions() {
  try {
    const [catRes, statRes, depRes] = await Promise.all([
      categoryService.getAll(),
      inventoryStatusService.getAll(),
      departmentService.getAll(),
    ])

    categoryOptions.value = [
      { value: '', label: 'Semua Kategori' },
      ...(catRes.data.data || []).map((i) => ({ value: i.id, label: i.name })),
    ]

    statusOptions.value = [
      { value: '', label: 'Semua Status' },
      ...(statRes.data.data || []).map((i) => ({ value: i.id, label: i.name })),
    ]

    departmentOptions.value = [
      { value: '', label: 'Semua Departemen' },
      ...(depRes.data.data || []).map((i) => ({ value: i.id, label: i.name })),
    ]
  } catch (err) {
    console.error('Failed to load filter options:', err)
  }
}

onMounted(() => {
  loadOptions()
})
</script>

<template>
  <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm space-y-4">
    <div class="flex items-center justify-between">
      <h3 class="text-sm font-semibold text-gray-700">Filter Laporan</h3>
      <AppButton variant="secondary" size="sm" @click="store.resetFilters">
        <ArrowPathIcon class="h-4 w-4" />
        Reset Filter
      </AppButton>
    </div>

    <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-4 items-end">
      <AppInput
        v-model="store.filters.search"
        label="Pencarian"
        placeholder="Cari kode, nama, SN..."
        class="xl:col-span-2"
      />
      <AppSelect
        v-model="store.filters.assignment_status"
        label="Status Penugasan"
        :options="assignmentOptions"
      />
      <AppSelect
        v-model="store.filters.department_id"
        label="Departemen"
        :options="departmentOptions"
      />
      <AppSelect
        v-model="store.filters.category_id"
        label="Kategori"
        :options="categoryOptions"
      />
      <AppSelect
        v-model="store.filters.inventory_status_id"
        label="Status Barang"
        :options="statusOptions"
      />
      <AppInput
        type="date"
        v-model="store.filters.purchase_date_start"
        label="Tgl Pembelian (Mulai)"
      />
      <AppInput
        type="date"
        v-model="store.filters.purchase_date_end"
        label="Tgl Pembelian (Sampai)"
      />
    </div>
  </div>
</template>
