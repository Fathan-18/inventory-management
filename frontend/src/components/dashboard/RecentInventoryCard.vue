<script setup>
import { PhotoIcon, CubeIcon } from '@heroicons/vue/24/outline'
import AppBadge from '@/components/ui/AppBadge.vue'

defineProps({
  inventories: {
    type: Array,
    default: () => [],
  },
})

/**
 * Return the primary image URL for an inventory item.
 * Falls back to the first image, then null.
 */
function getPrimaryImage(inventory) {
  if (!inventory.images || inventory.images.length === 0) return null
  const primary = inventory.images.find((img) => img.is_primary)
  return primary ? primary.url : inventory.images[0].url
}

/**
 * Map inventory status name to AppBadge variant.
 */
function statusVariant(statusName) {
  const map = {
    Baik: 'success',
    Rusak: 'danger',
    Dilelang: 'warning',
    'Tidak Dipakai': 'default',
  }
  return map[statusName] ?? 'default'
}
</script>

<template>
  <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
    <h2 class="mb-4 text-sm font-semibold text-gray-700">Inventaris Terbaru</h2>

    <!-- Empty State -->
    <div
      v-if="!inventories || inventories.length === 0"
      class="flex flex-col items-center justify-center gap-2 rounded-lg bg-gray-50 py-10"
    >
      <CubeIcon class="h-10 w-10 text-gray-300" />
      <p class="text-sm text-gray-400">Belum ada inventaris</p>
    </div>

    <!-- List -->
    <ul v-else class="divide-y divide-gray-100">
      <li
        v-for="item in inventories.slice(0, 5)"
        :key="item.id"
        class="flex items-center gap-3 rounded-lg px-2 py-3 transition hover:bg-gray-50"
      >
        <!-- Thumbnail -->
        <div class="flex h-10 w-10 shrink-0 items-center justify-center overflow-hidden rounded-lg border border-gray-200 bg-gray-100">
          <img
            v-if="getPrimaryImage(item)"
            :src="getPrimaryImage(item)"
            :alt="item.name"
            class="h-full w-full object-cover"
          />
          <PhotoIcon v-else class="h-5 w-5 text-gray-400" />
        </div>

        <!-- Info -->
        <div class="min-w-0 flex-1">
          <p class="truncate text-sm font-medium text-gray-900">{{ item.name }}</p>
          <div class="mt-0.5 flex flex-wrap items-center gap-1.5">
            <span class="font-mono text-xs text-gray-400">{{ item.code }}</span>
            <span v-if="item.category" class="text-xs text-gray-400">· {{ item.category.name }}</span>
          </div>
        </div>

        <!-- Status Badge -->
        <AppBadge
          v-if="item.inventory_status"
          :variant="statusVariant(item.inventory_status.name)"
          class="shrink-0"
        >
          {{ item.inventory_status.name }}
        </AppBadge>
      </li>
    </ul>
  </div>
</template>
