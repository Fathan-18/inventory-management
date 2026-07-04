<script setup>
defineProps({
  label: {
    type: String,
    required: true,
  },
  value: {
    type: [Number, String],
    default: 0,
  },
  icon: {
    type: Object, // Heroicon component
    default: null,
  },
  iconBgClass: {
    type: String,
    default: 'bg-primary-100',
  },
  iconTextClass: {
    type: String,
    default: 'text-primary-600',
  },
})
</script>

<template>
  <div class="flex items-center gap-4 rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:shadow-md">
    <!-- Icon -->
    <div
      class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl"
      :class="iconBgClass"
    >
      <component :is="icon" v-if="icon" class="h-6 w-6" :class="iconTextClass" />
    </div>

    <!-- Content -->
    <div class="min-w-0">
      <p class="text-sm font-medium text-gray-500">{{ label }}</p>
      <p class="mt-0.5 text-2xl font-bold text-gray-900">{{ value.toLocaleString() }}</p>
    </div>
  </div>
</template>
