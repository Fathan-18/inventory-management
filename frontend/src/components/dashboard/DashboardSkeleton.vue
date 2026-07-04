<template>
  <div class="space-y-6">
    <!-- Stat Cards skeleton -->
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6">
      <div
        v-for="i in 6"
        :key="`stat-skeleton-${i}`"
        class="flex items-center gap-4 rounded-xl border border-gray-200 bg-white p-5 shadow-sm animate-pulse"
      >
        <div class="h-12 w-12 shrink-0 rounded-xl bg-gray-200"></div>
        <div class="flex-1 space-y-2">
          <div class="h-3 w-24 rounded bg-gray-200"></div>
          <div class="h-6 w-16 rounded bg-gray-200"></div>
        </div>
      </div>
    </div>

    <!-- Charts placeholder skeleton -->
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
      <div
        v-for="i in 2"
        :key="`chart-skeleton-${i}`"
        class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm animate-pulse"
      >
        <div class="mb-4 h-5 w-40 rounded bg-gray-200"></div>
        <div class="h-56 rounded-lg bg-gray-100"></div>
      </div>
    </div>

    <!-- Recent sections skeleton -->
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
      <div
        v-for="i in 2"
        :key="`recent-skeleton-${i}`"
        class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm animate-pulse"
      >
        <div class="mb-4 h-5 w-36 rounded bg-gray-200"></div>
        <div class="space-y-3">
          <div v-for="j in 5" :key="`recent-row-${j}`" class="flex items-center gap-3">
            <div class="h-9 w-9 shrink-0 rounded-full bg-gray-200"></div>
            <div class="flex-1 space-y-1.5">
              <div class="h-3 w-32 rounded bg-gray-200"></div>
              <div class="h-2.5 w-20 rounded bg-gray-200"></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>
