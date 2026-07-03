<script setup>
import AppSidebar from '@/components/layout/AppSidebar.vue'
</script>

<template>
  <div class="min-h-screen bg-gray-50">
    <AppSidebar />
    <div class="pl-64">
      <slot />
    </div>
  </div>
</template>
