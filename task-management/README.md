# Task & Project Tracker

A comprehensive Full-Stack application for managing projects and tasks efficiently. Built with Laravel 12, Vue.js 3 + TypeScript, and PostgreSQL.

## Features

### Core Features
- **Authentication**: Login/logout using Laravel Sanctum (Personal Access Tokens)
- **Project Management**: Create, read, update projects with status tracking (active/archived)
- **Task Management**: Full CRUD operations with soft delete functionality
- **Task Categories**: Organize tasks with predefined categories (To Do, In Progress, Done)
- **Global Task View**: View all tasks across projects with search and filtering
- **Dashboard**: View project statistics and upcoming deadlines
- **Responsive Design**: Clean, intuitive UI with Tailwind CSS

### Advanced Features
- Soft delete for tasks with deletion tracking (deleted_by, deleted_at)
- Project-specific task views with category-based cards
- Search functionality for projects and tasks
- Pagination for large data sets
- Real-time validation with field-specific error messages
- Comprehensive API documentation

## Tech Stack

### Backend
- **Framework**: Laravel 12
- **Language**: PHP 8.2+
- **Database**: PostgreSQL
- **Authentication**: Laravel Sanctum (PAT)
- **Testing**: PHPUnit

### Frontend
- **Framework**: Vue.js 3
- **Language**: TypeScript
- **State Management**: Pinia
- **HTTP Client**: Axios
- **Styling**: Tailwind CSS
- **Testing**: Vitest + Vue Test Utils
- **Build Tool**: Vite

### DevOps
- **Containerization**: Docker & Docker Compose
- **Web Server**: Nginx
- **PHP Runtime**: PHP 8.2

## Installation

### Prerequisites
- PHP 8.2 or higher
- PostgreSQL 12 or higher
- Node.js 18+ (for frontend)
- Composer
- Docker & Docker Compose (optional)

### Local Setup

1. **Clone the repository**
```bash
git clone <repository-url>
cd task-management
```

2. **Install PHP dependencies**
```bash
composer install
```

3. **Copy environment file and generate key**
```bash
cp .env.example .env
php artisan key:generate
```

4. **Configure database in `.env`**
```
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=task_tracker
DB_USERNAME=postgres
DB_PASSWORD=your_password
```

5. **Run database migrations and seeders**
```bash
php artisan migrate
php artisan db:seed
```

6. **Install frontend dependencies**
```bash
npm install
```

7. **Start development server**

Option A: Using Composer script (runs Laravel + Vite concurrently)
```bash
composer run dev
```

Option B: Manually in separate terminals
```bash
# Terminal 1 - Laravel
php artisan serve

# Terminal 2 - Vite
npm run dev
```

The application will be available at:
- Frontend: `http://localhost:5173`
- API: `http://localhost:8000/api`

## Default Credentials

After running seeders, use these credentials to login:

**Admin Account:**
- Email: `admin@example.com`
- Password: `password`

**Test Account:**
- Email: `test@example.com`
- Password: `password`

## Running Tests

### Backend Tests (PHPUnit)
```bash
# Run all tests
npm run test

# Or using artisan directly
php artisan test

# Run specific test file
php artisan test tests/Feature/AuthTest.php
```

### Frontend Tests (Vitest)
```bash
# Run all tests
npm run test

# Run tests in watch mode
npm run test -- --watch

# Run tests with UI
npm run test:ui
```

## API Documentation

Complete API documentation is available in [API_DOCUMENTATION.json](./API_DOCUMENTATION.json)

### Quick API Reference

**Authentication**
- `POST /api/auth/login` - Login
- `POST /api/auth/logout` - Logout
- `GET /api/auth/user` - Get current user

**Projects**
- `GET /api/projects` - List all projects (searchable, paginated)
- `GET /api/projects/{id}` - Get project with tasks
- `POST /api/projects` - Create project
- `PATCH /api/projects/{id}` - Update project

**Tasks**
- `GET /api/tasks` - List all tasks (searchable, filterable, paginated)
- `GET /api/tasks/{id}` - Get task details
- `POST /api/tasks` - Create task
- `PATCH /api/tasks/{id}` - Update task
- `DELETE /api/tasks/{id}` - Soft delete task
- `POST /api/tasks/{id}/restore` - Restore deleted task

**Dashboard**
- `GET /api/dashboard/stats` - Get dashboard statistics

**Categories**
- `GET /api/categories` - List all categories

All endpoints except `/api/auth/login` require authentication (Bearer token in headers).

## Project Structure

```
task-management/
├── app/
│   ├── Http/
│   │   └── Controllers/        # API Controllers
│   ├── Models/                 # Eloquent Models
│   └── Providers/
├── resources/
│   ├── ts/                     # Vue.js TypeScript source
│   │   ├── components/         # Reusable Vue components
│   │   ├── stores/             # Pinia store for state management
│   │   ├── views/              # Page components
│   │   ├── services/           # API service layer
│   │   ├── router/             # Vue Router configuration
│   │   ├── types/              # TypeScript types & interfaces
│   │   └── __tests__/          # Frontend tests
│   └── views/                  # Blade templates
├── routes/
│   ├── api.php                 # API routes
│   └── web.php                 # Web routes (SPA fallback)
├── database/
│   ├── migrations/             # Database migrations
│   └── seeders/                # Database seeders
├── tests/
│   ├── Feature/                # Feature tests
│   └── Unit/                   # Unit tests
├── docker-compose.yml          # Docker Compose setup
├── vite.config.js              # Vite configuration
├── tailwind.config.js          # Tailwind CSS configuration
└── README.md
```

## Database Schema

### Users Table
- id (Primary Key)
- name (String)
- email (String, Unique)
- password (String)
- is_admin (Boolean)
- timestamps

### Projects Table
- id (Primary Key)
- name (String)
- description (Text, Nullable)
- status (Enum: active, archived)
- created_by (Foreign Key → users.id)
- timestamps

### Tasks Table
- id (Primary Key)
- title (String)
- description (Text, Nullable)
- due_date (Date, Nullable)
- project_id (Foreign Key → projects.id)
- category_id (Foreign Key → categories.id)
- created_by (Foreign Key → users.id)
- deleted_by (Foreign Key → users.id, Nullable)
- deleted_at (Timestamp, Nullable) - Soft Delete
- timestamps

### Categories Table
- id (Primary Key)
- name (String)
- timestamps

### Relationships
- User → Projects (1:M)
- User → Tasks (1:M)
- Project → Tasks (1:M)
- Category → Tasks (1:M)

## Docker Deployment

### Using Docker Compose

1. **Build and start containers**
```bash
docker-compose up -d
```

2. **Run migrations inside the container**
```bash
docker-compose exec app php artisan migrate
docker-compose exec app php artisan db:seed
```

3. **Access the application**
- Frontend: `http://localhost`
- API: `http://localhost/api`

### Docker Compose Services
- **app**: PHP 8.2 + Laravel application
- **nginx**: Web server and reverse proxy
- **postgres**: PostgreSQL database
- **node**: Node.js for frontend builds

## Frontend Features

### Pages
1. **Login Page**: Secure authentication with email & password
2. **Dashboard**: Overview with active projects, incomplete tasks, and upcoming deadlines
3. **Projects**: List all projects with search, create/edit functionality
4. **Project Detail**: View project tasks organized by category with add task capability
5. **All Tasks**: Global task view with search and filtering by project/category

### Components
- **MainLayout**: Navigation sidebar and authenticated layout
- **Forms**: Input validation with field-specific error messages
- **Tables**: Paginated data display
- **Modals**: Dialog forms for create/edit operations
- **Cards**: Visual task and project representations

### State Management (Pinia)
- **Auth Store**: User authentication state and methods
- Centralized API token management
- User session persistence

## Error Handling

The application provides clear, descriptive error messages:

### Backend Validation
- Field-specific error messages for validation failures
- Structured error response format:
```json
{
  "success": false,
  "errors": {
    "email": ["The email field is required"],
    "password": ["Password must be at least 8 characters"]
  }
}
```

### Frontend Error Display
- Toast notifications for server errors
- Form-level field validation feedback
- User-friendly error messages
- Automatic logout on unauthorized (401) responses

## Development Workflow

### Adding a New Feature

1. **Create Database Migration**
```bash
php artisan make:migration create_feature_table
```

2. **Create Model**
```bash
php artisan make:model Feature
```

3. **Create Controller**
```bash
php artisan make:controller FeatureController
```

4. **Add Routes** in `routes/api.php`

5. **Create Frontend Service**
```typescript
// resources/ts/services/featureService.ts
export async function getFeatures() {
  const response = await api.get('/features')
  return response.data
}
```

6. **Create Vue Component**
```typescript
// resources/ts/views/FeatureView.vue
import { useFeatureStore } from '@/stores/feature'
```

7. **Write Tests**
- Backend: `tests/Feature/FeatureTest.php`
- Frontend: `resources/ts/__tests__/Feature.spec.ts`

## Troubleshooting

### Common Issues

**1. Database Connection Error**
```bash
# Check .env file PostgreSQL credentials
# Ensure PostgreSQL is running
# Create database if it doesn't exist
```

**2. Node Module Issues**
```bash
# Clear and reinstall
rm -rf node_modules package-lock.json
npm install
```

**3. Port Already in Use**
```bash
# Change port in laravel serve
php artisan serve --port=8001

# Change Vite port in vite.config.js
```

**4. CORS Issues**
- Configure `config/cors.php` for API access
- Ensure frontend URL is in allowed origins

## Performance Optimization

- Database query optimization with eager loading
- Pagination for large datasets
- API token caching in localStorage
- Frontend code splitting with lazy-loaded routes
- Optimized Tailwind CSS production build

## Security Features

- **CSRF Protection**: Laravel middleware
- **SQL Injection**: Eloquent ORM parameterized queries
- **XSS Protection**: Vue.js auto-escaping
- **Authentication**: Sanctum token-based auth
- **Authorization**: Middleware for protected routes
- **Password Hashing**: bcrypt hashing for passwords
- **HTTPS Ready**: Production deployment with SSL support

## Browser Support

- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)

## License

MIT License - see LICENSE file for details

## Contributing

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

## Support

For issues and questions:
1. Check existing GitHub issues
2. Create a new issue with detailed description
3. Include error messages and steps to reproduce

## Changelog

### Version 1.0.0 (2026-03-06)
- Initial release
- Full CRUD for projects and tasks
- Authentication with Sanctum
- Dashboard with statistics
- Comprehensive API documentation
- Unit tests for backend and frontend
- Docker deployment ready

---

**Built with ❤️ using Laravel, Vue.js, and PostgreSQL**


Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:


