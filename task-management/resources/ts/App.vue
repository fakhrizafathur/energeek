<template>
  <div id="app" class="min-h-screen bg-gray-50 font-sans antialiased text-gray-900">
    <router-view />
  </div>
</template>

<script setup lang="ts">
import { onMounted } from 'vue'
import { useAuthStore } from '@/stores/auth'
import { useRouter } from 'vue-router'

const authStore = useAuthStore()
const router = useRouter()

onMounted(async () => {
  const token = localStorage.getItem('auth_token')
  if (token) {
    authStore.setToken(token)
    try {
      await authStore.fetchUser()
    } catch (error) {
      localStorage.removeItem('auth_token')
      router.push('/login')
    }
  }
})
</script>

<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap');

* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

body {
  font-family: 'Inter', sans-serif;
}
</style>
