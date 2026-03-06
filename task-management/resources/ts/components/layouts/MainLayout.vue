<template>
  <div class="flex h-screen bg-gray-100">
    <!-- Sidebar -->
    <nav class="w-64 bg-gray-900 text-white flex flex-col">
      <div class="p-6 border-b border-gray-800">
        <h1 class="text-2xl font-bold">Task Tracker</h1>
        <p class="text-sm text-gray-400 mt-1">{{ authStore.user?.name || 'User' }}</p>
      </div>

      <div class="flex-1 overflow-y-auto">
        <ul class="space-y-2 p-4">
          <li>
            <RouterLink
              to="/"
              :class="[
                'block px-4 py-2 rounded-lg transition',
                $route.path === '/' 
                  ? 'bg-blue-600' 
                  : 'hover:bg-gray-800'
              ]"
            >
              Dashboard
            </RouterLink>
          </li>
          <li>
            <RouterLink
              to="/projects"
              :class="[
                'block px-4 py-2 rounded-lg transition',
                $route.path.includes('/projects') 
                  ? 'bg-blue-600' 
                  : 'hover:bg-gray-800'
              ]"
            >
              Projects
            </RouterLink>
          </li>
          <li>
            <RouterLink
              to="/tasks"
              :class="[
                'block px-4 py-2 rounded-lg transition',
                $route.path === '/tasks' 
                  ? 'bg-blue-600' 
                  : 'hover:bg-gray-800'
              ]"
            >
              All Tasks
            </RouterLink>
          </li>
        </ul>
      </div>

      <div class="p-4 border-t border-gray-800">
        <button
          @click="handleLogout"
          class="w-full px-4 py-2 bg-red-600 hover:bg-red-700 rounded-lg transition font-semibold text-sm"
        >
          Logout
        </button>
      </div>
    </nav>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col overflow-hidden">
      <!-- Top Bar -->
      <div class="bg-white border-b border-gray-200 px-6 py-4">
        <div class="flex items-center justify-between">
          <h2 class="text-xl font-semibold text-gray-800">{{ pageTitle }}</h2>
        </div>
      </div>

      <!-- Content -->
      <div class="flex-1 overflow-auto p-6">
        <slot />
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { computed } from 'vue'
import { useRouter, useRoute } from 'vue-router'
import { useAuthStore } from '@/stores/auth'

const router = useRouter()
const route = useRoute()
const authStore = useAuthStore()

const pageTitle = computed(() => {
  const titles: Record<string, string> = {
    Dashboard: 'Dashboard',
    Projects: 'My Projects',
    ProjectDetail: 'Project Details',
    Tasks: 'All Tasks',
  }
  return titles[route.name as string] || 'Task Tracker'
})

const handleLogout = async () => {
  await authStore.logout()
  router.push('/login')
}
</script>
