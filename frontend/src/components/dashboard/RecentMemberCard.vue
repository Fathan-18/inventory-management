<script setup>
import { UserCircleIcon, UsersIcon } from '@heroicons/vue/24/outline'

defineProps({
  members: {
    type: Array,
    default: () => [],
  },
})
</script>

<template>
  <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
    <h2 class="mb-4 text-sm font-semibold text-gray-700">Anggota Terbaru</h2>

    <!-- Empty State -->
    <div
      v-if="!members || members.length === 0"
      class="flex flex-col items-center justify-center gap-2 rounded-lg bg-gray-50 py-10"
    >
      <UsersIcon class="h-10 w-10 text-gray-300" />
      <p class="text-sm text-gray-400">Belum ada anggota</p>
    </div>

    <!-- List -->
    <ul v-else class="divide-y divide-gray-100">
      <li
        v-for="member in members.slice(0, 5)"
        :key="member.id"
        class="flex items-center gap-3 rounded-lg px-2 py-3 transition hover:bg-gray-50"
      >
        <!-- Avatar -->
        <div class="flex h-10 w-10 shrink-0 items-center justify-center overflow-hidden rounded-full bg-primary-100">
          <img
            v-if="member.photo_url"
            :src="member.photo_url"
            :alt="member.name"
            class="h-full w-full object-cover"
          />
          <template v-else>
            <span v-if="member.name" class="text-sm font-semibold text-primary-700">
              {{ member.name.charAt(0).toUpperCase() }}
            </span>
            <UserCircleIcon v-else class="h-6 w-6 text-primary-400" />
          </template>
        </div>

        <!-- Info -->
        <div class="min-w-0 flex-1">
          <p class="truncate text-sm font-medium text-gray-900">{{ member.name }}</p>
          <p class="mt-0.5 truncate text-xs text-gray-400">
            {{ member.department?.name ?? '-' }}
            <span v-if="member.position"> · {{ member.position.name }}</span>
          </p>
        </div>
      </li>
    </ul>
  </div>
</template>
