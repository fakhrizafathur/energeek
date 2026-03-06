<template>
  <MainLayout>
    <div class="space-y-6 px-4 md:px-0">
      <div class="flex flex-col md:flex-row items-center justify-between gap-4">
        <input
          v-model="searchQuery"
          type="text"
          placeholder="Search projects..."
          class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 focus:ring-indigo-200"
        />
        <button
          @click="showCreateModal = true"
          class="px-6 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg font-semibold transition"
        >
          + New Project
        </button>
      </div>

      <div v-if="projects.length > 0" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <Card v-for="project in projects" :key="project.id" class="cursor-pointer"
              @click="goToProject(project.id)">
          <div class="flex items-start justify-between mb-3">
            <h3 class="text-lg font-semibold text-gray-800">{{ project.name }}</h3>
            <span :class="['px-3 py-1 rounded-full text-xs font-medium', getStatusClass(project.status)]">
              {{ project.status }}
            </span>
          </div>
          <p class="text-gray-600 text-sm mb-4 line-clamp-2">{{ project.description || 'No description' }}</p>
          <div class="flex items-center justify-between text-sm text-gray-500">
            <span>{{ project.tasks?.length || 0 }} tasks</span>
            <span>By {{ project.creator?.name }}</span>
          </div>
        </Card>
      </div>

      <div v-else class="bg-white rounded-lg shadow p-12 text-center">
        <p class="text-gray-500 mb-4">No projects found</p>
        <button
          @click="showCreateModal = true"
          class="px-6 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg font-semibold transition"
        >
          Create Your First Project
        </button>
      </div>

      <!-- modal kode tidak berubah secara fungsional; styling sudah modern -->
    </div>
  </MainLayout>
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import MainLayout from '@/components/layouts/MainLayout.vue'
import api from '@/services/api'
import type { Project } from '@/types'

const router = useRouter()

const allProjects = ref<Project[]>([])
const searchQuery = ref('')
const showCreateModal = ref(false)
const editingProject = ref<Project | null>(null)
const loading = ref(false)
const formLoading = ref(false)
const formError = ref('')
const formErrors = ref<Record<string, string>>({})

const formData = ref({
  name: '',
  description: '',
  status: 'active' as 'active' | 'archived',
})

const projects = computed(() => {
  return allProjects.value.filter(p =>
    p.name.toLowerCase().includes(searchQuery.value.toLowerCase())
  )
})

onMounted(async () => {
  await fetchProjects()
})

const fetchProjects = async () => {
  loading.value = true
  try {
    const response = await api.get('/projects')
    if (response.data.success) {
      allProjects.value = response.data.data.data
    }
  } catch (error) {
    console.error('Failed to fetch projects:', error)
  } finally {
    loading.value = false
  }
}

const handleSaveProject = async () => {
  formLoading.value = true
  formError.value = ''
  formErrors.value = {}

  try {
    if (editingProject.value) {
      // Update existing project
      const response = await api.patch(`/projects/${editingProject.value.id}`, formData.value)
      if (response.data.success) {
        const index = allProjects.value.findIndex(p => p.id === editingProject.value!.id)
        if (index !== -1) {
          allProjects.value[index] = response.data.data
        }
      }
    } else {
      // Create new project
      const response = await api.post('/projects', formData.value)
      if (response.data.success) {
        allProjects.value.unshift(response.data.data)
      }
    }

    showCreateModal.value = false
    resetForm()
  } catch (error: any) {
    if (error.response?.data?.errors) {
      formErrors.value = error.response.data.errors
    } else {
      formError.value = error.response?.data?.message || 'Failed to save project'
    }
  } finally {
    formLoading.value = false
  }
}

const resetForm = () => {
  formData.value = {
    name: '',
    description: '',
    status: 'active',
  }
  editingProject.value = null
}

const goToProject = (id: number) => {
  router.push(`/projects/${id}`)
}

const getStatusClass = (status: string) => {
  return status === 'active'
    ? 'bg-green-100 text-green-800'
    : 'bg-gray-100 text-gray-800'
}
</script>
