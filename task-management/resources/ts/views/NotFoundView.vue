<template>
  <div class="min-h-screen bg-gradient-to-br from-indigo-600 to-indigo-800 flex items-center justify-center p-4">
    <div class="text-center">
      <h1 class="text-9xl font-extrabold text-white mb-4">404</h1>
      <h2 class="text-4xl font-semibold text-white mb-4">Page Not Found</h2>
      <p class="text-xl text-indigo-200 mb-8">The page you're looking for doesn't exist.</p>
      <RouterLink
        to="/"
        class="inline-block px-8 py-3 bg-white text-indigo-600 rounded-lg font-semibold hover:bg-indigo-50 transition"
      >
        Go Back Home
      </RouterLink>
    </div>
  </div>
</template>

<script setup lang="ts">
import { RouterLink } from 'vue-router'
</script>
