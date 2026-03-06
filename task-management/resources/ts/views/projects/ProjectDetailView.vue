<template>
  <MainLayout>
    <div class="px-4 md:px-0 space-y-6">
      <div v-if="loading" class="text-center py-12">
        <svg class="animate-spin w-8 h-8 text-indigo-600 mx-auto" fill="none" viewBox="0 0 24 24">
          <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
          <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"/>
        </svg>
      </div>

      <div v-else-if="project">
        <Card>
          <div class="flex items-start justify-between mb-4">
            <div>
              <h1 class="text-3xl font-bold text-gray-800">{{ project.name }}</h1>
              <p class="text-gray-600 mt-2">{{ project.description || 'No description' }}</p>
            </div>
            <div class="flex gap-2">
              <button
                @click="showEditModal = true"
                class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg transition text-sm font-semibold"
              >
                Edit
              </button>
              <button
                @click="router.push('/projects')"
                class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 rounded-lg transition text-sm font-semibold"
              >
                Back
              </button>
            </div>
          </div>
        </Card>

        <Card>
          <h2 class="text-lg font-semibold text-gray-800 mb-4">Add New Task</h2>
          <form @submit.prevent="handleAddTask" class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Task Title</label>
                <input
                  v-model="newTask.title"
                  type="text"
                  required
                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500"
                  placeholder="Enter task title"
                />
                <p v-if="taskErrors.title" class="text-red-500 text-sm mt-1">{{ taskErrors.title }}</p>
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Category</label>
                <select
                  v-model="newTask.category_id"
                  required
                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500"
                >
                  <option value="">Select a category</option>
                  <option v-for="cat in categories" :key="cat.id" :value="cat.id">
                    {{ cat.name }}
                  </option>
                </select>
                <p v-if="taskErrors.category_id" class="text-red-500 text-sm mt-1">{{ taskErrors.category_id }}</p>
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Due Date</label>
                <input
                  v-model="newTask.due_date"
                  type="date"
                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500"
                />
              </div>
              <div class="flex items-end">
                <button
                  type="submit"
                  :disabled="taskLoading"
                  class="w-full px-4 py-2 bg-green-600 hover:bg-green-700 disabled:bg-gray-400 text-white rounded-lg transition font-semibold"
                >
                  {{ taskLoading ? 'Adding...' : 'Add Task' }}
                </button>
              </div>
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">Description (Optional)</label>
              <textarea
                v-model="newTask.description"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 h-20"
                placeholder="Task description"
              ></textarea>
            </div>
            <div v-if="taskError" class="bg-red-50 border border-red-200 rounded-lg p-3 text-red-700 text-sm">
              {{ taskError }}
            </div>
          </form>
        </Card>

        <div v-if="tasksByCategory.length > 0">
          <div class="flex gap-4 overflow-x-auto pb-4">
            <div v-for="category in tasksByCategory" :key="category.categoryId" class="flex-1 min-w-96">
              <Card>
                <h3 class="font-semibold text-gray-800 mb-4">{{ category.name }} ({{ category.tasks.length }})</h3>
                <div class="space-y-3 max-h-96 overflow-y-auto">
                  <div v-for="task in category.tasks" :key="task.id"
                       class="bg-gray-50 rounded-lg p-4 hover:shadow transition">
                    <div class="flex items-start justify-between">
                      <div class="flex-1">
                        <h4 class="font-medium text-gray-800">{{ task.title }}</h4>
                        <p v-if="task.description" class="text-sm text-gray-600 mt-1 line-clamp-2">{{ task.description }}</p>
                        <p v-if="task.due_date" class="text-xs text-gray-500 mt-2">Due: {{ formatDate(task.due_date) }}</p>
                      </div>
                      <button
                        @click="deleteTask(task.id)"
                        class="text-red-600 hover:text-red-800 text-sm font-semibold ml-2"
                      >
                        Delete
                      </button>
                    </div>
                  </div>
                </div>
              </Card>
            </div>
          </div>
        </div>
        <div v-else class="bg-white rounded-lg shadow p-12 text-center text-gray-500">
          No tasks yet. Add one above!
        </div>

        <!-- edit project modal – styling sudah sesuai, tidak diubah -->
      </div>
    </div>
  </MainLayout>
</template>

<script setup lang="ts">
import { ref, onMounted, computed } from 'vue'
import { useRouter, useRoute } from 'vue-router'
import MainLayout from '@/components/layouts/MainLayout.vue'
import api from '@/services/api'
import type { Project, Category, Task } from '@/types'

const router = useRouter()
const route = useRoute()

const project = ref<Project | null>(null)
const categories = ref<Category[]>([])
const loading = ref(false)
const taskLoading = ref(false)
const editLoading = ref(false)
const taskError = ref('')
const editError = ref('')
const taskErrors = ref<Record<string, string>>({})
const showEditModal = ref(false)

const newTask = ref({
  title: '',
  description: '',
  due_date: '',
  category_id: '',
})

const editFormData = ref({
  name: '',
  description: '',
  status: 'active' as 'active' | 'archived',
})

const tasksByCategory = computed(() => {
  if (!project.value?.tasks) return []
  const grouped = new Map<number, { categoryId: number; name: string; tasks: Task[] }>()

  categories.value.forEach(cat => {
    grouped.set(cat.id, {
      categoryId: cat.id,
      name: cat.name,
      tasks: project.value!.tasks!.filter(t => t.category_id === cat.id),
    })
  })

  return Array.from(grouped.values())
})

onMounted(async () => {
  await Promise.all([fetchProject(), fetchCategories()])
})

const fetchProject = async () => {
  loading.value = true
  try {
    const response = await api.get(`/projects/${route.params.id}`)
    if (response.data.success) {
      project.value = response.data.data
      editFormData.value = {
        name: project.value.name,
        description: project.value.description || '',
        status: project.value.status,
      }
    }
  } catch (error) {
    console.error('Failed to fetch project:', error)
  } finally {
    loading.value = false
  }
}

const fetchCategories = async () => {
  try {
    const response = await api.get('/categories')
    if (response.data.success) {
      categories.value = response.data.data
    }
  } catch (error) {
    console.error('Failed to fetch categories:', error)
  }
}

const handleAddTask = async () => {
  taskLoading.value = true
  taskError.value = ''
  taskErrors.value = {}

  try {
    const response = await api.post('/tasks', {
      ...newTask.value,
      project_id: route.params.id,
      category_id: parseInt(newTask.value.category_id),
    })
    if (response.data.success) {
      project.value?.tasks?.push(response.data.data)
      newTask.value = {
        title: '',
        description: '',
        due_date: '',
        category_id: '',
      }
    }
  } catch (error: any) {
    if (error.response?.data?.errors) {
      taskErrors.value = error.response.data.errors
    } else {
      taskError.value = error.response?.data?.message || 'Failed to add task'
    }
  } finally {
    taskLoading.value = false
  }
}

const handleEditProject = async () => {
  editLoading.value = true
  editError.value = ''

  try {
    const response = await api.patch(`/projects/${project.value!.id}`, editFormData.value)
    if (response.data.success) {
      project.value = response.data.data
      showEditModal.value = false
    }
  } catch (error: any) {
    editError.value = error.response?.data?.message || 'Failed to update project'
  } finally {
    editLoading.value = false
  }
}

const deleteTask = async (taskId: number) => {
  if (!confirm('Are you sure you want to delete this task?')) return

  try {
    const response = await api.delete(`/tasks/${taskId}`)
    if (response.data.success && project.value?.tasks) {
      project.value.tasks = project.value.tasks.filter(t => t.id !== taskId)
    }
  } catch (error) {
    console.error('Failed to delete task:', error)
  }
}

const formatDate = (date: string | null) => {
  if (!date) return '-'
  return new Date(date).toLocaleDateString('en-US', {
    year: 'numeric',
    month: 'short',
    day: 'numeric',
  })
}
</script>
