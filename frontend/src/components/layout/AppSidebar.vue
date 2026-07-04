<script setup>
import { RouterLink, useRoute } from 'vue-router'
import {
  UsersIcon,
  CubeIcon,
  ChartBarIcon,
  ArrowRightOnRectangleIcon,
  HomeIcon,
  BuildingOfficeIcon,
  DocumentChartBarIcon,
  Cog6ToothIcon
} from '@heroicons/vue/24/outline'
import { useAuthStore } from '@/stores/auth'
import { useRouter } from 'vue-router'

const route = useRoute()
const router = useRouter()
const authStore = useAuthStore()

const navigation = [
  { name: 'Dashboard', to: '/dashboard', icon: HomeIcon },
  { name: 'Members', to: '/members', icon: UsersIcon },
  { name: 'Inventory', to: '/inventories', icon: CubeIcon },
  { name: 'Departments', to: '#', icon: BuildingOfficeIcon, disabled: true },
  { name: 'Reports', to: '#', icon: DocumentChartBarIcon, disabled: true },
  { name: 'Settings', to: '#', icon: Cog6ToothIcon, disabled: true },
]

async function handleLogout() {
  await authStore.logout()
  router.push({ name: 'login' })
}
</script>

<template>
  <aside class="fixed inset-y-0 left-0 z-40 flex w-64 flex-col bg-sidebar text-white">
    <div class="flex h-16 items-center gap-3 border-b border-white/10 px-6">
      <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-primary-600 font-bold">IM</div>
      <div>
        <p class="text-sm font-semibold">Inventory</p>
        <p class="text-xs text-indigo-200">Management System</p>
      </div>
    </div>

    <nav class="flex-1 space-y-1 px-3 py-4">
      <template v-for="item in navigation" :key="item.name">
        <RouterLink
          v-if="!item.disabled"
          :to="item.to"
          class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition"
          :class="
            route.path === item.to || (item.to !== '/dashboard' && route.path.startsWith(item.to))
              ? 'bg-sidebar-active text-white'
              : 'text-indigo-200 hover:bg-sidebar-hover hover:text-white'
          "
        >
          <component :is="item.icon" class="h-5 w-5 shrink-0" />
          {{ item.name }}
        </RouterLink>
        <span
          v-else
          class="flex cursor-not-allowed items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-indigo-300/50"
          title="Coming in next phase"
        >
          <component :is="item.icon" class="h-5 w-5 shrink-0" />
          {{ item.name }}
          <span class="ml-auto rounded bg-white/10 px-1.5 py-0.5 text-[10px] uppercase">Soon</span>
        </span>
      </template>
    </nav>

    <div class="border-t border-white/10 p-4">
      <div class="mb-3 px-2">
        <p class="truncate text-sm font-medium">{{ authStore.user?.name }}</p>
        <p class="truncate text-xs text-indigo-200">{{ authStore.user?.email }}</p>
      </div>
      <button
        type="button"
        class="flex w-full items-center gap-2 rounded-lg px-3 py-2 text-sm text-indigo-200 transition hover:bg-sidebar-hover hover:text-white"
        @click="handleLogout"
      >
        <ArrowRightOnRectangleIcon class="h-5 w-5" />
        Logout
      </button>
    </div>
  </aside>
</template>
