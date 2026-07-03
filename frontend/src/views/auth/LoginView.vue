<script setup>
import { reactive, ref } from 'vue'
import { useRouter } from 'vue-router'
import AppButton from '@/components/ui/AppButton.vue'
import AppInput from '@/components/ui/AppInput.vue'
import { useAuthStore } from '@/stores/auth'
import { useNotification } from '@/composables/useNotification'

const router = useRouter()
const authStore = useAuthStore()
const { error: notifyError } = useNotification()

const form = reactive({
  email: 'admin@example.com',
  password: 'password',
})

const errors = ref({})

async function handleSubmit() {
  errors.value = {}

  try {
    await authStore.login(form)
    router.push({ name: 'members' })
  } catch (err) {
    if (err.response?.status === 422) {
      errors.value = err.response.data.errors || {}
      notifyError(err.response.data.message || 'Invalid credentials')
    } else {
      notifyError('Unable to connect to server. Please try again.')
    }
  }
}
</script>

<template>
  <div class="flex min-h-screen">
    <div class="hidden w-1/2 bg-sidebar lg:flex lg:flex-col lg:justify-between lg:p-12">
      <div class="flex items-center gap-3">
        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-primary-600 text-lg font-bold text-white">
          IM
        </div>
        <span class="text-xl font-semibold text-white">Inventory Management</span>
      </div>
      <div>
        <h2 class="text-3xl font-bold leading-tight text-white">
          Manage members and inventory with ease
        </h2>
        <p class="mt-4 max-w-md text-indigo-200">
          A centralized system to track members, inventory items, and analytics in one place.
        </p>
      </div>
      <p class="text-sm text-indigo-300">&copy; 2026 Inventory Management System</p>
    </div>

    <div class="flex w-full flex-col justify-center px-6 py-12 lg:w-1/2 lg:px-16">
      <div class="mx-auto w-full max-w-md">
        <div class="mb-8 lg:hidden">
          <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-primary-600 text-lg font-bold text-white">
            IM
          </div>
        </div>
        <h1 class="text-2xl font-bold text-gray-900">Welcome back</h1>
        <p class="mt-2 text-sm text-gray-500">Sign in to your admin account</p>

        <form class="mt-8 space-y-5" @submit.prevent="handleSubmit">
          <AppInput
            v-model="form.email"
            label="Email"
            type="email"
            placeholder="admin@example.com"
            required
            :error="errors.email?.[0]"
          />
          <AppInput
            v-model="form.password"
            label="Password"
            type="password"
            placeholder="Enter your password"
            required
            :error="errors.password?.[0]"
          />
          <AppButton type="submit" class="w-full" :loading="authStore.loading">
            Sign in
          </AppButton>
        </form>
      </div>
    </div>
  </div>
</template>
