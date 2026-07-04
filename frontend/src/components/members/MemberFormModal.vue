<script setup>
import { computed, onMounted, reactive, ref, watch } from 'vue'
import AppButton from '@/components/ui/AppButton.vue'
import AppInput from '@/components/ui/AppInput.vue'
import AppModal from '@/components/ui/AppModal.vue'
import AppSelect from '@/components/ui/AppSelect.vue'
import { departmentService } from '@/services/departmentService'
import { positionService } from '@/services/positionService'

const props = defineProps({
  show: {
    type: Boolean,
    default: false,
  },
  member: {
    type: Object,
    default: null,
  },
})

const emit = defineEmits(['close', 'saved'])

const loading = ref(false)
const errors = ref({})
const departments = ref([])
const positions = ref([])
const photoPreview = ref(null)

const form = reactive({
  name: '',
  email: '',
  phone: '',
  department_id: '',
  position_id: '',
  is_active: true,
  photo: null,
})

const isEditing = computed(() => Boolean(props.member))

const departmentOptions = computed(() =>
  departments.value.map((item) => ({ value: item.id, label: item.name })),
)

const positionOptions = computed(() =>
  positions.value.map((item) => ({ value: item.id, label: item.name })),
)

function resetForm() {
  form.name = ''
  form.email = ''
  form.phone = ''
  form.department_id = ''
  form.position_id = ''
  form.is_active = true
  form.photo = null
  photoPreview.value = props.member?.photo_url || null
  errors.value = {}
}

function fillForm(member) {
  form.name = member.name
  form.email = member.email || ''
  form.phone = member.phone || ''
  form.department_id = member.department_id
  form.position_id = member.position_id
  form.is_active = member.is_active
  form.photo = null
  photoPreview.value = member.photo_url
}

watch(
  () => props.show,
  (visible) => {
    if (visible) {
      if (props.member) {
        fillForm(props.member)
      } else {
        resetForm()
      }
    }
  },
)

watch(
  () => props.member,
  (member) => {
    if (member && props.show) {
      fillForm(member)
    }
  },
)

function handlePhotoChange(event) {
  const file = event.target.files?.[0]
  form.photo = file || null

  if (file) {
    photoPreview.value = URL.createObjectURL(file)
  }
}

function buildFormData() {
  const payload = new FormData()
  payload.append('name', form.name)
  payload.append('email', form.email)
  payload.append('phone', form.phone)
  payload.append('department_id', form.department_id)
  payload.append('position_id', form.position_id)
  payload.append('is_active', form.is_active ? '1' : '0')

  if (form.photo) {
    payload.append('photo', form.photo)
  }

  return payload
}

async function loadOptions() {
  const [departmentResponse, positionResponse] = await Promise.all([
    departmentService.getAll(),
    positionService.getAll(),
  ])

  departments.value = departmentResponse.data.data || []
  positions.value = positionResponse.data.data || []
}

function handleSubmit() {
  emit('saved', {
    payload: buildFormData(),
    isEditing: isEditing.value,
    memberId: props.member?.id,
  })
}

onMounted(loadOptions)

defineExpose({ setLoading: (value) => (loading.value = value), setErrors: (value) => (errors.value = value) })
</script>

<template>
  <AppModal
    :show="show"
    :title="isEditing ? 'Edit Member' : 'Add Member'"
    size="lg"
    @close="$emit('close')"
  >
    <form class="space-y-4" @submit.prevent="handleSubmit">
      <div class="flex items-center gap-4">
        <div class="flex h-16 w-16 items-center justify-center overflow-hidden rounded-full bg-gray-100">
          <img v-if="photoPreview" :src="photoPreview" alt="Preview" class="h-full w-full object-cover" />
          <span v-else class="text-xl font-semibold text-gray-400">{{ form.name?.charAt(0) || '?' }}</span>
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700">Photo</label>
          <input
            type="file"
            accept="image/*"
            class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:rounded-lg file:border-0 file:bg-primary-50 file:px-4 file:py-2 file:text-sm file:font-medium file:text-primary-700 hover:file:bg-primary-100"
            @change="handlePhotoChange"
          />
          <p v-if="errors.photo?.[0]" class="mt-1 text-sm text-red-600">{{ errors.photo[0] }}</p>
        </div>
      </div>

      <AppInput v-model="form.name" label="Full Name" required :error="errors.name?.[0]" />
      <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
        <AppInput v-model="form.email" label="Email" type="email" :error="errors.email?.[0]" />
        <AppInput v-model="form.phone" label="Phone" :error="errors.phone?.[0]" />
      </div>
      <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
        <AppSelect
          v-model="form.department_id"
          label="Department"
          :options="departmentOptions"
          required
          :error="errors.department_id?.[0]"
        />
        <AppSelect
          v-model="form.position_id"
          label="Position"
          :options="positionOptions"
          required
          :error="errors.position_id?.[0]"
        />
      </div>
      <label class="flex items-center gap-2">
        <input v-model="form.is_active" type="checkbox" class="rounded border-gray-300 text-primary-600 focus:ring-primary-500" />
        <span class="text-sm text-gray-700">Active member</span>
      </label>
    </form>

    <template #footer>
      <AppButton variant="secondary" @click="$emit('close')">Cancel</AppButton>
      <AppButton :loading="loading" @click="handleSubmit">
        {{ isEditing ? 'Update Member' : 'Create Member' }}
      </AppButton>
    </template>
  </AppModal>
</template>
