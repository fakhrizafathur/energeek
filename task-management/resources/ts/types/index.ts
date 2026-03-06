import type { User } from './user'

export interface Category {
  id: number
  name: string
  created_at: string
  updated_at: string
}

export interface Project {
  id: number
  name: string
  description: string | null
  status: 'active' | 'archived'
  created_by: number
  creator?: User
  created_at: string
  updated_at: string
  tasks?: Task[]
}

export interface Task {
  id: number
  title: string
  description: string | null
  due_date: string | null
  project_id: number
  category_id: number
  created_by: number
  deleted_by: number | null
  deleted_at: string | null
  project?: Project
  category?: Category
  creator?: User
  deleter?: User | null
  created_at: string
  updated_at: string
}

export interface PaginatedResponse<T> {
  data: T[]
  links: {
    first: string | null
    last: string | null
    prev: string | null
    next: string | null
  }
  meta: {
    current_page: number
    from: number | null
    last_page: number
    links: Array<{
      url: string | null
      label: string
      active: boolean
    }>
    path: string
    per_page: number
    to: number | null
    total: number
  }
}
