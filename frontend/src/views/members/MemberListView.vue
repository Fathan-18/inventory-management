<script setup>
import { onMounted, reactive, ref } from 'vue'
import { PencilSquareIcon, TrashIcon, PlusIcon } from '@heroicons/vue/24/outline'
import AppLayout from '@/components/layout/AppLayout.vue'
import AppNavbar from '@/components/layout/AppNavbar.vue'
import AppButton from '@/components/ui/AppButton.vue'
import AppInput from '@/components/ui/AppInput.vue'
import AppSelect from '@/components/ui/AppSelect.vue'
import AppTable from '@/components/ui/AppTable.vue'
import AppBadge from '@/components/ui/AppBadge.vue'
import AppPagination from '@/components/ui/AppPagination.vue'
import MemberFormModal from '@/components/members/MemberFormModal.vue'
import { memberService } from '@/services/memberService'
import { departmentService } from '@/services/departmentService'
import { positionService } from '@/services/positionService'
import { useConfirm, useNotification } from '@/composables/useNotification'

const { confirmDelete } = useConfirm()
const { success, error } = useNotification()

const members = ref([])
const departments = ref([])
const positions = ref([])
const loading = ref(false)
const showModal = ref(false)
const selectedMember = ref(null)
const formModalRef = ref(null)

const pagination = reactive({
  current_page: 1,
  last_page: 1,
  per_page: 10,
  total: 0,
})

const filters = reactive({
  search: '',
  department_id: '',
  position_id: '',
  is_active: '',
})

const columns = [
  { key: 'name', label: 'Member' },
  { key: 'department', label: 'Department' },
  { key: 'position', label: 'Position' },
  { key: 'contact', label: 'Contact' },
  { key: 'status', label: 'Status' },
  { key: 'actions', label: 'Actions' },
]

const statusOptions = [
  { value: '', label: 'All Status' },
  { value: '1', label: 'Active' },
  { value: '0', label: 'Inactive' },
]

const departmentFilterOptions = ref([{ value: '', label: 'All Departments' }])
const positionFilterOptions = ref([{ value: '', label: 'All Positions' }])

async function loadMembers(page = 1) {
  loading.value = true

  try {
    const response = await memberService.getAll({
      page,
      per_page: pagination.per_page,
      search: filters.search || undefined,
      department_id: filters.department_id || undefined,
      position_id: filters.position_id || undefined,
      is_active: filters.is_active !== '' ? filters.is_active : undefined,
    })

    const responseData = response.data.data || {}
    members.value = responseData.items || []
    if (responseData.meta) {
      Object.assign(pagination, responseData.meta)
    }
  } catch (err) {
    error(err.response?.data?.message || 'Failed to load members')
  } finally {
    loading.value = false
  }
}

async function loadFilterOptions() {
  const [departmentResponse, positionResponse] = await Promise.all([
    departmentService.getAll(),
    positionService.getAll(),
  ])

  departments.value = departmentResponse.data.data || []
  positions.value = positionResponse.data.data || []

  departmentFilterOptions.value = [
    { value: '', label: 'All Departments' },
    ...departments.value.map((item) => ({ value: item.id, label: item.name })),
  ]

  positionFilterOptions.value = [
    { value: '', label: 'All Positions' },
    ...positions.value.map((item) => ({ value: item.id, label: item.name })),
  ]
}

function openCreateModal() {
  selectedMember.value = null
  showModal.value = true
}

function openEditModal(member) {
  selectedMember.value = member
  showModal.value = true
}

function closeModal() {
  showModal.value = false
  selectedMember.value = null
}

async function handleSaved({ payload, isEditing, memberId }) {
  formModalRef.value?.setLoading(true)
  formModalRef.value?.setErrors({})

  try {
    if (isEditing) {
      await memberService.update(memberId, payload)
      success('Member updated successfully')
    } else {
      await memberService.create(payload)
      success('Member created successfully')
    }

    closeModal()
    await loadMembers(pagination.current_page)
  } catch (err) {
    if (err.response?.status === 422) {
      formModalRef.value?.setErrors(err.response.data.errors || {})
      error(err.response.data.message || 'Validation failed')
    } else {
      error(err.response?.data?.message || 'Failed to save member')
    }
  } finally {
    formModalRef.value?.setLoading(false)
  }
}

async function handleDelete(member) {
  const confirmed = await confirmDelete('Delete member?', `Remove ${member.name} from the system.`)

  if (!confirmed) return

  try {
    await memberService.delete(member.id)
    success('Member deleted successfully')
    await loadMembers(pagination.current_page)
  } catch (err) {
    error(err.response?.data?.message || 'Failed to delete member')
  }
}

function applyFilters() {
  loadMembers(1)
}

function handlePageChange(page) {
  loadMembers(page)
}

onMounted(async () => {
  await loadFilterOptions()
  await loadMembers()
})
</script>

<template>
  <AppLayout>
    <AppNavbar title="Member Management" subtitle="Manage organization members and their details">
      <template #actions>
        <AppButton @click="openCreateModal">
          <PlusIcon class="h-4 w-4" />
          Add Member
        </AppButton>
      </template>
    </AppNavbar>

    <main class="space-y-6 p-6">
      <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm">
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-5">
          <AppInput
            v-model="filters.search"
            placeholder="Search name, email, phone..."
            @keyup.enter="applyFilters"
          />
          <AppSelect v-model="filters.department_id" :options="departmentFilterOptions" placeholder="" />
          <AppSelect v-model="filters.position_id" :options="positionFilterOptions" placeholder="" />
          <AppSelect v-model="filters.is_active" :options="statusOptions" placeholder="" />
          <AppButton variant="secondary" @click="applyFilters">Apply Filters</AppButton>
        </div>
      </div>

      <div>
        <AppTable :columns="columns" :loading="loading">
          <tr v-for="member in members" :key="member.id" class="hover:bg-gray-50">
            <td class="whitespace-nowrap px-6 py-4">
              <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center overflow-hidden rounded-full bg-primary-100">
                  <img
                    v-if="member.photo_url"
                    :src="member.photo_url"
                    :alt="member.name"
                    class="h-full w-full object-cover"
                  />
                  <span v-else class="text-sm font-semibold text-primary-700">
                    {{ member.name.charAt(0) }}
                  </span>
                </div>
                <div>
                  <p class="text-sm font-medium text-gray-900">{{ member.name }}</p>
                  <p class="text-xs text-gray-500">ID: {{ member.id }}</p>
                </div>
              </div>
            </td>
            <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-700">
              {{ member.department?.name }}
            </td>
            <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-700">
              {{ member.position?.name }}
            </td>
            <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-500">
              <p>{{ member.email || '-' }}</p>
              <p>{{ member.phone || '-' }}</p>
            </td>
            <td class="whitespace-nowrap px-6 py-4">
              <AppBadge :variant="member.is_active ? 'success' : 'danger'">
                {{ member.is_active ? 'Active' : 'Inactive' }}
              </AppBadge>
            </td>
            <td class="whitespace-nowrap px-6 py-4">
              <div class="flex items-center gap-2">
                <button
                  type="button"
                  class="rounded-lg p-2 text-gray-400 hover:bg-gray-100 hover:text-primary-600"
                  title="Edit"
                  @click="openEditModal(member)"
                >
                  <PencilSquareIcon class="h-4 w-4" />
                </button>
                <button
                  type="button"
                  class="rounded-lg p-2 text-gray-400 hover:bg-gray-100 hover:text-red-600"
                  title="Delete"
                  @click="handleDelete(member)"
                >
                  <TrashIcon class="h-4 w-4" />
                </button>
              </div>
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

    <MemberFormModal
      ref="formModalRef"
      :show="showModal"
      :member="selectedMember"
      @close="closeModal"
      @saved="handleSaved"
    />
  </AppLayout>
</template>
