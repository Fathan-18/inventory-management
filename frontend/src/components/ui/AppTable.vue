<script setup>
defineProps({
  columns: {
    type: Array,
    required: true,
  },
  loading: {
    type: Boolean,
    default: false,
  },
})
</script>

<template>
  <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
    <div class="overflow-x-auto">
      <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
          <tr>
            <th
              v-for="column in columns"
              :key="column.key"
              scope="col"
              class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500"
            >
              {{ column.label }}
            </th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-200 bg-white">
          <template v-if="loading">
            <tr v-for="i in 5" :key="`skeleton-${i}`" class="animate-pulse">
              <td
                v-for="(column, index) in columns"
                :key="`skeleton-col-${index}`"
                class="px-6 py-4 whitespace-nowrap"
              >
                <div class="h-4 bg-gray-200 rounded w-full max-w-[150px]"></div>
              </td>
            </tr>
          </template>
          <tr v-else-if="!$slots.default">
            <td :colspan="columns.length" class="px-6 py-12 text-center text-sm text-gray-500">
              No data available
            </td>
          </tr>
          <slot v-else />
        </tbody>
      </table>
    </div>
  </div>
</template>
