<script setup>
import { onMounted, ref } from 'vue'
import { PencilSquareIcon, TrashIcon, PlusIcon } from '@heroicons/vue/24/outline'
import AppLayout from '@/components/layout/AppLayout.vue'
import AppNavbar from '@/components/layout/AppNavbar.vue'
import AppButton from '@/components/ui/AppButton.vue'
import AppInput from '@/components/ui/AppInput.vue'
import AppSelect from '@/components/ui/AppSelect.vue'
import AppTable from '@/components/ui/AppTable.vue'
import AppBadge from '@/components/ui/AppBadge.vue'
import AppPagination from '@/components/ui/AppPagination.vue'
import InventoryFormModal from '@/components/inventories/InventoryFormModal.vue'
import { useInventoryStore } from '@/stores/inventory'
import { inventoryService } from '@/services/inventoryService'
import { departmentService } from '@/services/departmentService'
import { useConfirm, useNotification } from '@/composables/useNotification'
import { storeToRefs } from 'pinia'

const store = useInventoryStore()
const { inventories, categories, statuses, pagination, filters, loading } = storeToRefs(store)

const { confirmDelete } = useConfirm()
const { success, error } = useNotification()

const showModal = ref(false)
const selectedInventory = ref(null)
const formModalRef = ref(null)
const departments = ref([])

const columns = [
  { key: 'image', label: 'Foto' },
  { key: 'item', label: 'Barang' },
  { key: 'category', label: 'Kategori' },
  { key: 'status', label: 'Status' },
  { key: 'member', label: 'Penanggung Jawab' },
  { key: 'quantity', label: 'Jml' },
  { key: 'actions', label: 'Aksi' },
]

const perPageOptions = [
  { value: 5, label: '5 per halaman' },
  { value: 10, label: '10 per halaman' },
  { value: 25, label: '25 per halaman' },
  { value: 50, label: '50 per halaman' },
]

const categoryFilterOptions = ref([{ value: '', label: 'Semua Kategori' }])
const statusFilterOptions = ref([{ value: '', label: 'Semua Status' }])
const departmentFilterOptions = ref([{ value: '', label: 'Semua Departemen' }])

async function loadFilterOptions() {
  await store.fetchFilterOptions()
  
  categoryFilterOptions.value = [
    { value: '', label: 'Semua Kategori' },
    ...categories.value.map((item) => ({ value: item.id, label: item.name })),
  ]

  statusFilterOptions.value = [
    { value: '', label: 'Semua Status' },
    ...statuses.value.map((item) => ({ value: item.id, label: item.name })),
  ]

  try {
    const depRes = await departmentService.getAll()
    departments.value = depRes.data
    departmentFilterOptions.value = [
      { value: '', label: 'Semua Departemen' },
      ...departments.value.map((item) => ({ value: item.id, label: item.name })),
    ]
  } catch (err) {
    console.error('Failed to load departments', err)
  }
}

function openCreateModal() {
  selectedInventory.value = null
  showModal.value = true
}

function openEditModal(inventory) {
  selectedInventory.value = inventory
  showModal.value = true
}

function closeModal() {
  showModal.value = false
  selectedInventory.value = null
}

async function handleSaved({ payload, isEditing, inventoryId }) {
  formModalRef.value?.setLoading(true)
  formModalRef.value?.setErrors({})

  try {
    if (isEditing) {
      await inventoryService.update(inventoryId, payload)
      success('Data inventaris berhasil diperbarui')
    } else {
      await inventoryService.create(payload)
      success('Data inventaris berhasil ditambahkan')
    }

    closeModal()
    await store.fetchInventories(pagination.value.current_page)
  } catch (err) {
    if (err.response?.status === 422) {
      formModalRef.value?.setErrors(err.response.data.errors || {})
      error(err.response.data.message || 'Validasi gagal')
    } else {
      error(err.response?.data?.message || 'Gagal menyimpan data')
    }
  } finally {
    formModalRef.value?.setLoading(false)
  }
}

async function handleDelete(inventory) {
  const confirmed = await confirmDelete(
    'Hapus inventaris?', 
    `Anda yakin ingin menghapus ${inventory.name} (${inventory.code}) dari sistem?`
  )

  if (!confirmed) return

  try {
    await inventoryService.delete(inventory.id)
    success('Data inventaris berhasil dihapus')
    await store.fetchInventories(pagination.value.current_page)
  } catch (err) {
    error(err.response?.data?.message || 'Gagal menghapus inventaris')
  }
}

function applyFilters() {
  store.fetchInventories(1)
}

function handlePageChange(page) {
  store.fetchInventories(page)
}

function handlePerPageChange() {
  store.fetchInventories(1)
}

function getPrimaryImageUrl(inventory) {
  if (!inventory.images || inventory.images.length === 0) return null
  const primary = inventory.images.find(img => img.is_primary)
  return primary ? primary.url : inventory.images[0].url
}

onMounted(async () => {
  await loadFilterOptions()
  await store.fetchInventories()
})
</script>

<template>
  <AppLayout>
    <AppNavbar title="Manajemen Inventaris" subtitle="Kelola data barang dan aset perusahaan">
      <template #actions>
        <AppButton @click="openCreateModal">
          <PlusIcon class="h-4 w-4" />
          Tambah Inventaris
        </AppButton>
      </template>
    </AppNavbar>

    <main class="space-y-6 p-6">
      <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm">
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-6">
          <AppInput
            v-model="filters.search"
            placeholder="Cari kode, nama, SN..."
            @keyup.enter="applyFilters"
            class="xl:col-span-2"
          />
          <AppSelect v-model="filters.category_id" :options="categoryFilterOptions" @change="applyFilters" />
          <AppSelect v-model="filters.inventory_status_id" :options="statusFilterOptions" @change="applyFilters" />
          <AppSelect v-model="filters.department_id" :options="departmentFilterOptions" @change="applyFilters" />
          <AppButton variant="secondary" @click="applyFilters">Terapkan Filter</AppButton>
        </div>
      </div>

      <div class="flex items-center justify-between mb-4">
        <div class="flex items-center gap-2">
          <span class="text-sm text-gray-500">Tampilkan:</span>
          <AppSelect v-model="pagination.per_page" :options="perPageOptions" @change="handlePerPageChange" class="w-40" />
        </div>
      </div>

      <div>
        <AppTable :columns="columns" :loading="loading">
          <tr v-for="inventory in inventories" :key="inventory.id" class="hover:bg-gray-50">
            <td class="whitespace-nowrap px-6 py-4">
              <div class="flex h-12 w-12 items-center justify-center overflow-hidden rounded-lg bg-gray-100 border">
                <img
                  v-if="getPrimaryImageUrl(inventory)"
                  :src="getPrimaryImageUrl(inventory)"
                  :alt="inventory.name"
                  class="h-full w-full object-cover"
                />
                <span v-else class="text-xs font-semibold text-gray-400">
                  N/A
                </span>
              </div>
            </td>
            <td class="whitespace-nowrap px-6 py-4">
              <div>
                <p class="text-sm font-medium text-gray-900">{{ inventory.name }}</p>
                <div class="flex flex-col gap-0.5 mt-0.5">
                  <span class="text-xs font-mono bg-gray-100 text-gray-600 px-1.5 py-0.5 rounded inline-block w-fit">{{ inventory.code }}</span>
                  <span v-if="inventory.serial_number" class="text-xs text-gray-500">SN: {{ inventory.serial_number }}</span>
                </div>
              </div>
            </td>
            <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-700">
              {{ inventory.category?.name }}
            </td>
            <td class="whitespace-nowrap px-6 py-4">
              <AppBadge :variant="inventory.inventory_status?.name === 'Baik' ? 'success' : (inventory.inventory_status?.name === 'Rusak' ? 'danger' : 'warning')">
                {{ inventory.inventory_status?.name }}
              </AppBadge>
            </td>
            <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-700">
              <template v-if="inventory.member">
                <p class="font-medium text-gray-900">{{ inventory.member.name }}</p>
                <p class="text-xs text-gray-500">{{ inventory.member.department?.name }}</p>
              </template>
              <span v-else class="text-gray-400 italic">Tidak Ditugaskan</span>
            </td>
            <td class="whitespace-nowrap px-6 py-4 text-sm font-semibold text-gray-700">
              {{ inventory.quantity }}
            </td>
            <td class="whitespace-nowrap px-6 py-4">
              <div class="flex items-center gap-2">
                <button
                  type="button"
                  class="rounded-lg p-2 text-gray-400 hover:bg-gray-100 hover:text-primary-600"
                  title="Edit"
                  @click="openEditModal(inventory)"
                >
                  <PencilSquareIcon class="h-4 w-4" />
                </button>
                <button
                  type="button"
                  class="rounded-lg p-2 text-gray-400 hover:bg-gray-100 hover:text-red-600"
                  title="Delete"
                  @click="handleDelete(inventory)"
                >
                  <TrashIcon class="h-4 w-4" />
                </button>
              </div>
            </td>
          </tr>
          <tr v-if="inventories.length === 0 && !loading">
            <td colspan="7" class="px-6 py-12 text-center text-gray-500">
              Tidak ada data inventaris yang ditemukan.
            </td>
          </tr>
        </AppTable>

        <AppPagination
          v-if="pagination.total > 0"
          :current-page="pagination.current_page"
          :last-page="pagination.last_page"
          :total="pagination.total"
          :per-page="pagination.per_page"
          @page-change="handlePageChange"
        />
      </div>
    </main>

    <InventoryFormModal
      ref="formModalRef"
      :show="showModal"
      :inventory="selectedInventory"
      @close="closeModal"
      @saved="handleSaved"
    />
  </AppLayout>
</template>
