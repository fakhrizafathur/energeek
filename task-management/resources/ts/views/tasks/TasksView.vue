<template>
  <MainLayout>
    <div class="space-y-6 px-4 md:px-0">
      <Card>
        <div class="space-y-4">
          <input
            v-model="searchQuery"
            type="text"
            placeholder="Search tasks by title..."
            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-200"
          />
          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <select
              v-model="filterProject"
              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-200"
            >
              <option value="">All Projects</option>
              <option v-for="proj in projects" :key="proj.id" :value="proj.id">
                {{ proj.name }}
              </option>
            </select>
            <select
              v-model="filterCategory"
              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-200"
            >
              <option value="">All Categories</option>
              <option v-for="cat in categories" :key="cat.id" :value="cat.id">
                {{ cat.name }}
              </option>
            </select>
          </div>
        </div>
      </Card>

      <Card>
        <div class="overflow-x-auto">
          <table v-if="filteredTasks.length > 0" class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-200">
              <tr>
                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Title</th>
                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Project</th>
                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Status</th>
                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Due Date</th>
                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Actions</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="task in filteredTasks" :key="task.id"
                  class="border-b border-gray-200 hover:bg-gray-50">
                <td class="px-6 py-4">
                  <div>
                    <h4 class="font-semibold text-gray-800">{{ task.title }}</h4>
                    <p v-if="task.description" class="text-sm text-gray-600 line-clamp-1">{{ task.description }}</p>
                  </div>
                </td>
                <td class="px-6 py-4 text-sm text-gray-600">{{ task.project?.name }}</td>
                <td class="px-6 py-4">
                  <select
                    :value="task.category_id"
                    @change="updateTaskStatus(task.id, $event.target.value)"
                    class="px-3 py-1 rounded-full text-xs font-medium border-0 cursor-pointer"
                    :class="getCategoryClass(task.category?.name)"
                  >
                    <option v-for="cat in categories" :key="cat.id" :value="cat.id">
                      {{ cat.name }}
                    </option>
                  </select>
                </td>
                <td class="px-6 py-4 text-sm text-gray-600">{{ formatDate(task.due_date) }}</td>
                <td class="px-6 py-4 text-sm">
                  <button
                    @click="deleteTask(task.id)"
                    class="text-red-600 hover:text-red-800 font-semibold">Delete</button>
                </td>
              </tr>
            </tbody>
          </table>
          <div v-else class="p-12 text-center text-gray-500">
            No tasks found
          </div>
        </div>
      </Card>
    </div>
  </MainLayout>
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from 'vue'
import MainLayout from '@/components/layouts/MainLayout.vue'
import api from '@/services/api'
import type { Task, Project, Category } from '@/types'

const searchQuery = ref('')
const filterProject = ref('')
const filterCategory = ref('')
const tasks = ref<Task[]>([])
const projects = ref<Project[]>([])
const categories = ref<Category[]>([])
const loading = ref(false)

const filteredTasks = computed(() => {
  return tasks.value.filter(task => {
    const matchesSearch = task.title.toLowerCase().includes(searchQuery.value.toLowerCase())
    const matchesProject = !filterProject.value || task.project_id.toString() === filterProject.value
    const matchesCategory = !filterCategory.value || task.category_id.toString() === filterCategory.value
    return matchesSearch && matchesProject && matchesCategory
  })
})

onMounted(async () => {
  await Promise.all([fetchTasks(), fetchProjects(), fetchCategories()])
})

const fetchTasks = async () => {
  loading.value = true
  try {
    const response = await api.get('/tasks')
    if (response.data.success) {
      tasks.value = response.data.data.data
    }
  } catch (error) {
    console.error('Failed to fetch tasks:', error)
  } finally {
    loading.value = false
  }
}

const fetchProjects = async () => {
  try {
    const response = await api.get('/projects')
    if (response.data.success) {
      projects.value = response.data.data.data
    }
  } catch (error) {
    console.error('Failed to fetch projects:', error)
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

const updateTaskStatus = async (taskId: number, categoryId: string) => {
  try {
    const response = await api.patch(`/tasks/${taskId}`, {
      category_id: categoryId
    })
    if (response.data.success) {
      const taskIndex = tasks.value.findIndex(t => t.id === taskId)
      if (taskIndex !== -1) {
        const updatedCategory = categories.value.find(c => c.id === parseInt(categoryId))
        tasks.value[taskIndex].category_id = parseInt(categoryId)
        if (updatedCategory) {
          tasks.value[taskIndex].category = updatedCategory
        }
      }
    }
  } catch (error) {
    console.error('Failed to update task status:', error)
    alert('Failed to update task status')
    await fetchTasks()
  }
}

const deleteTask = async (taskId: number) => {
  if (!confirm('Are you sure you want to delete this task?')) return

  try {
    const response = await api.delete(`/tasks/${taskId}`)
    if (response.data.success) {
      tasks.value = tasks.value.filter(t => t.id !== taskId)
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

const getCategoryClass = (category: string | undefined) => {
  const classes: Record<string, string> = {
    'To Do': 'bg-gray-100 text-gray-800',
    'In Progress': 'bg-blue-100 text-blue-800',
    'Done': 'bg-green-100 text-green-800',
  }
  return classes[category || ''] || 'bg-gray-100 text-gray-800'
}
</script>
