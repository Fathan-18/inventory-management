<script setup>
import { computed, onMounted, reactive, ref, watch } from 'vue'
import AppButton from '@/components/ui/AppButton.vue'
import AppInput from '@/components/ui/AppInput.vue'
import AppModal from '@/components/ui/AppModal.vue'
import AppSelect from '@/components/ui/AppSelect.vue'
import { categoryService } from '@/services/categoryService'
import { inventoryStatusService } from '@/services/inventoryStatusService'
import { memberService } from '@/services/memberService'
import { inventoryService } from '@/services/inventoryService'
import { useNotification, useConfirm } from '@/composables/useNotification'
import { XMarkIcon } from '@heroicons/vue/20/solid'

const props = defineProps({
  show: {
    type: Boolean,
    default: false,
  },
  inventory: {
    type: Object,
    default: null,
  },
})

const emit = defineEmits(['close', 'saved'])

const loading = ref(false)
const errors = ref({})
const categories = ref([])
const statuses = ref([])
const members = ref([])
const newImagesPreviews = ref([])
const existingImages = ref([])
const { confirmDelete } = useConfirm()
const { success, error: notifyError } = useNotification()

const form = reactive({
  name: '',
  serial_number: '',
  description: '',
  category_id: '',
  inventory_status_id: '',
  member_id: '',
  quantity: 0,
  purchase_date: '',
  purchase_price: '',
  notes: '',
  newImages: [],
})

const isEditing = computed(() => Boolean(props.inventory))

const categoryOptions = computed(() =>
  categories.value.map((item) => ({ value: item.id, label: item.name })),
)

const statusOptions = computed(() =>
  statuses.value.map((item) => ({ value: item.id, label: item.name })),
)

const memberOptions = computed(() => [
  { value: '', label: 'Tidak Ditugaskan' },
  ...members.value.map((item) => ({ value: item.id, label: item.name }))
])

const totalImageCount = computed(() => {
  return existingImages.value.length + form.newImages.length
})

function resetForm() {
  form.name = ''
  form.serial_number = ''
  form.description = ''
  form.category_id = ''
  form.inventory_status_id = ''
  form.member_id = ''
  form.quantity = 0
  form.purchase_date = ''
  form.purchase_price = ''
  form.notes = ''
  form.newImages = []
  
  newImagesPreviews.value.forEach(url => URL.revokeObjectURL(url))
  newImagesPreviews.value = []
  existingImages.value = []
  errors.value = {}
}

function fillForm(inventory) {
  form.name = inventory.name
  form.serial_number = inventory.serial_number || ''
  form.description = inventory.description || ''
  form.category_id = inventory.category_id
  form.inventory_status_id = inventory.inventory_status_id
  form.member_id = inventory.member_id || ''
  form.quantity = inventory.quantity
  form.purchase_date = inventory.purchase_date || ''
  form.purchase_price = inventory.purchase_price || ''
  form.notes = inventory.notes || ''
  
  form.newImages = []
  newImagesPreviews.value.forEach(url => URL.revokeObjectURL(url))
  newImagesPreviews.value = []
  
  existingImages.value = inventory.images ? [...inventory.images] : []
}

watch(
  () => props.show,
  (visible) => {
    if (visible) {
      if (props.inventory) {
        fillForm(props.inventory)
      } else {
        resetForm()
      }
    }
  },
)

watch(
  () => props.inventory,
  (inventory) => {
    if (inventory && props.show) {
      fillForm(inventory)
    }
  },
)

function handleImagesChange(event) {
  const files = Array.from(event.target.files)
  if (!files.length) return
  
  const availableSlots = Math.max(0, 5 - existingImages.value.length)
  const allowedFiles = files.slice(0, availableSlots)
  
  form.newImages = allowedFiles
  
  // Clean up old preview URLs
  newImagesPreviews.value.forEach(url => URL.revokeObjectURL(url))
  
  newImagesPreviews.value = allowedFiles.map(file => URL.createObjectURL(file))
  
  // Clear input value so selecting the same file again triggers change event
  event.target.value = ''
}

function removeNewImage(index) {
  URL.revokeObjectURL(newImagesPreviews.value[index])
  newImagesPreviews.value.splice(index, 1)
  form.newImages.splice(index, 1)
}

async function handleDeleteExistingImage(image) {
  const isConfirmed = await confirmDelete(
    'Gambar akan dihapus secara permanen.',
    'Ya, hapus gambar'
  )

  if (isConfirmed) {
    try {
      await inventoryService.deleteImage(props.inventory.id, image.id)
      // Remove from UI
      existingImages.value = existingImages.value.filter(i => i.id !== image.id)
      success('Gambar berhasil dihapus')
    } catch (error) {
      console.error('Failed to delete image', error)
      notifyError('Gagal menghapus gambar')
    }
  }
}

function buildFormData() {
  const payload = new FormData()
  payload.append('name', form.name)
  payload.append('serial_number', form.serial_number)
  payload.append('description', form.description)
  payload.append('category_id', form.category_id)
  payload.append('inventory_status_id', form.inventory_status_id)
  
  if (form.member_id) {
    payload.append('member_id', form.member_id)
  }
  
  payload.append('quantity', form.quantity)
  
  if (form.purchase_date) {
    payload.append('purchase_date', form.purchase_date)
  }
  
  if (form.purchase_price) {
    payload.append('purchase_price', form.purchase_price)
  }
  
  payload.append('notes', form.notes)
  
  form.newImages.forEach(file => {
    payload.append('images[]', file)
  })

  return payload
}

async function loadOptions() {
  const [catRes, statusRes, memberRes] = await Promise.all([
    categoryService.getAll(),
    inventoryStatusService.getAll(),
    memberService.getAll(),
  ])

  categories.value = catRes.data.data || []
  statuses.value = statusRes.data.data || []
  members.value = memberRes.data.data || []
}

function handleSubmit() {
  emit('saved', {
    payload: buildFormData(),
    isEditing: isEditing.value,
    inventoryId: props.inventory?.id,
  })
}

onMounted(loadOptions)

defineExpose({ setLoading: (value) => (loading.value = value), setErrors: (value) => (errors.value = value) })
</script>

<template>
  <AppModal
    :show="show"
    :title="isEditing ? 'Edit Data Inventaris' : 'Tambah Data Inventaris'"
    size="xl"
    @close="$emit('close')"
  >
    <form class="space-y-4" @submit.prevent="handleSubmit">
      <div v-if="isEditing" class="mb-4">
        <label class="block text-sm font-medium text-gray-700">Kode Inventaris</label>
        <div class="mt-1 p-2 bg-gray-50 border rounded-md text-gray-500 font-mono text-sm">
          {{ inventory?.code }}
        </div>
      </div>

      <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
        <AppInput v-model="form.name" label="Nama Barang" required :error="errors.name?.[0]" />
        <AppInput v-model="form.serial_number" label="Serial Number" :error="errors.serial_number?.[0]" />
      </div>

      <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
        <AppSelect
          v-model="form.category_id"
          label="Kategori"
          :options="categoryOptions"
          required
          :error="errors.category_id?.[0]"
        />
        <AppSelect
          v-model="form.inventory_status_id"
          label="Status"
          :options="statusOptions"
          required
          :error="errors.inventory_status_id?.[0]"
        />
      </div>

      <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
        <AppSelect
          v-model="form.member_id"
          label="Anggota Penanggung Jawab"
          :options="memberOptions"
          :error="errors.member_id?.[0]"
        />
        <AppInput v-model="form.quantity" label="Jumlah" type="number" required min="0" :error="errors.quantity?.[0]" />
      </div>

      <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
        <AppInput v-model="form.purchase_date" label="Tanggal Pembelian" type="date" :error="errors.purchase_date?.[0]" />
        <AppInput v-model="form.purchase_price" label="Harga Pembelian" type="number" min="0" step="0.01" :error="errors.purchase_price?.[0]" />
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700">Deskripsi</label>
        <textarea
          v-model="form.description"
          rows="3"
          class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm"
        ></textarea>
        <p v-if="errors.description?.[0]" class="mt-1 text-sm text-red-600">{{ errors.description[0] }}</p>
      </div>
      
      <div>
        <label class="block text-sm font-medium text-gray-700">Catatan</label>
        <textarea
          v-model="form.notes"
          rows="2"
          class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm"
        ></textarea>
        <p v-if="errors.notes?.[0]" class="mt-1 text-sm text-red-600">{{ errors.notes[0] }}</p>
      </div>

      <!-- Image Upload Section -->
      <div class="pt-4 border-t">
        <div class="flex items-center justify-between mb-2">
          <label class="block text-sm font-medium text-gray-700">Foto Barang (Maks. 5)</label>
          <span class="text-xs text-gray-500">{{ totalImageCount }} dari 5 digunakan</span>
        </div>
        
        <!-- Existing Images -->
        <div v-if="existingImages.length > 0" class="mb-4 grid grid-cols-5 gap-2">
          <div v-for="img in existingImages" :key="img.id" class="relative group aspect-square rounded-lg border bg-gray-50 overflow-hidden">
            <img :src="img.url" class="object-cover w-full h-full" alt="Inventory image" />
            <button 
              type="button"
              @click="handleDeleteExistingImage(img)"
              class="absolute top-1 right-1 p-1 bg-white rounded-full text-red-500 opacity-0 group-hover:opacity-100 transition-opacity shadow-sm hover:bg-red-50"
            >
              <XMarkIcon class="w-4 h-4" />
            </button>
          </div>
        </div>

        <!-- New Image Previews -->
        <div v-if="newImagesPreviews.length > 0" class="mb-4 grid grid-cols-5 gap-2">
          <div v-for="(preview, index) in newImagesPreviews" :key="index" class="relative group aspect-square rounded-lg border-2 border-primary-500 bg-gray-50 overflow-hidden">
            <img :src="preview" class="object-cover w-full h-full" alt="New preview" />
            <div class="absolute inset-0 bg-primary-500/10"></div>
            <button 
              type="button"
              @click="removeNewImage(index)"
              class="absolute top-1 right-1 p-1 bg-white rounded-full text-red-500 opacity-0 group-hover:opacity-100 transition-opacity shadow-sm hover:bg-red-50"
            >
              <XMarkIcon class="w-4 h-4" />
            </button>
          </div>
        </div>

        <!-- Upload Input -->
        <div v-if="totalImageCount < 5">
          <input
            type="file"
            accept=".jpg,.jpeg,.png,.webp"
            multiple
            class="block w-full text-sm text-gray-500 file:mr-4 file:rounded-lg file:border-0 file:bg-primary-50 file:px-4 file:py-2 file:text-sm file:font-medium file:text-primary-700 hover:file:bg-primary-100"
            @change="handleImagesChange"
          />
          <p v-if="errors.images?.[0]" class="mt-1 text-sm text-red-600">{{ errors.images[0] }}</p>
          <div v-for="(err, i) in Object.keys(errors).filter(k => k.startsWith('images.'))" :key="i">
            <p class="mt-1 text-sm text-red-600">{{ errors[err][0] }}</p>
          </div>
        </div>
      </div>
    </form>

    <template #footer>
      <AppButton variant="secondary" @click="$emit('close')">Batal</AppButton>
      <AppButton :loading="loading" @click="handleSubmit">
        {{ isEditing ? 'Simpan Perubahan' : 'Tambah Inventaris' }}
      </AppButton>
    </template>
  </AppModal>
</template>
