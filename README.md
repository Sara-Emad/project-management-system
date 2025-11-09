# Project Management System

A comprehensive backend system built with Laravel 12, featuring authentication, project & task management, comments, role-based access control, notifications, caching, and automated testing.

## Features

- ✅ **Authentication** - Registration, Login, Logout using Laravel Sanctum
- ✅ **Project Management** - Full CRUD operations with role-based access
- ✅ **Task Management** - Task assignment and tracking
- ✅ **Comments System** - Polymorphic comments on projects and tasks
- ✅ **Role-Based Access Control** - Using Spatie Laravel Permission package
- ✅ **Notifications** - Email and Push notifications with Queue support
- ✅ **Caching** - Project listings with cache optimization
- ✅ **API Logging** - Custom middleware for request logging
- ✅ **Automated Testing** - Feature and Unit tests with 85%+ coverage

## Requirements

- PHP >= 8.2
- Composer
- MySQL/PostgreSQL/SQLite
- Node.js & NPM (for frontend assets)

## Installation

### 1. Clone the repository

```bash
git clone <repository-url>
cd project-management-system
```

### 2. Install dependencies

```bash
composer install
npm install
```

### 3. Environment Configuration

Copy the `.env.example` file to `.env`:

```bash
cp .env.example .env
```

Generate application key:

```bash
php artisan key:generate
```

### 4. Database Setup

Update your `.env` file with database credentials:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=project_management
DB_USERNAME=root
DB_PASSWORD=
```

Run migrations:

```bash
php artisan migrate
```

### 5. Seed Database

Seed the database with test data (3 admins, 3 managers, 5 users, 5 projects, 10 tasks, 10 comments):

```bash
php artisan db:seed
```

### 6. Queue Configuration

For development, you can use sync driver (default in `.env`):

```env
QUEUE_CONNECTION=sync
```

For production, use database or redis:

```env
QUEUE_CONNECTION=database
```

Then run the queue worker:

```bash
php artisan queue:work
```

### 7. Start Development Server

```bash
php artisan serve
```

The API will be available at `http://localhost:8000`

## API Documentation

### Base URL

```
http://localhost:8000/api
```

### Authentication

All protected routes require Bearer token authentication. Get your token by logging in:

```bash
POST /api/login
```

Include the token in the Authorization header:

```
Authorization: Bearer {your_token}
```

### Postman Collection

Import the `postman_collection.json` file into Postman to test all endpoints.

**Steps:**
1. Open Postman
2. Click Import
3. Select `postman_collection.json`
4. The collection will be imported with all endpoints and examples

### API Endpoints

#### Authentication

- `POST /api/register` - Register a new user
- `POST /api/login` - Login and get token
- `POST /api/logout` - Logout (revoke token)
- `GET /api/me` - Get current authenticated user

#### Projects

- `GET /api/projects` - List all projects (cached)
- `GET /api/projects/{id}` - Get single project
- `POST /api/projects` - Create project (Admin only)
- `PUT /api/projects/{id}` - Update project (Admin only)
- `DELETE /api/projects/{id}` - Delete project (Admin only)

#### Tasks

- `GET /api/projects/{project_id}/tasks` - List tasks for a project
- `GET /api/tasks/{id}` - Get single task
- `POST /api/projects/{project_id}/tasks` - Create task (Manager only)
- `PUT /api/tasks/{id}` - Update task (Manager/Assigned user)
- `DELETE /api/tasks/{id}` - Delete task (Manager only)

#### Comments

- `GET /api/tasks/{task_id}/comments` - List comments for a task
- `POST /api/tasks/{task_id}/comments` - Create comment on task
- `POST /api/projects/{project_id}/comments` - Create comment on project

#### Notifications

- `POST /api/v1/notifications/register-token` - Register device token
- `GET /api/v1/notifications/devices` - List my registered devices
- `PATCH /api/v1/notifications/remove-token/{deviceId}` - Remove device token
- `POST /api/v1/notifications/send-notification` - Send notification to device
- `POST /api/v1/notifications/send-notification-all` - Send broadcast notification

## Role-Based Access Control

### Roles

- **Admin** - Full access to projects (create, update, delete)
- **Manager** - Full access to tasks (create, update, delete)
- **User** - Can view projects/tasks and create comments

### Permissions

- `projects.create`, `projects.update`, `projects.delete`, `projects.view`
- `tasks.create`, `tasks.update`, `tasks.delete`, `tasks.view`
- `comments.create`, `comments.view`

## Testing

### Run Tests

```bash
# Run all tests
php artisan test

# Run with coverage
php artisan test --coverage

# Run specific test suite
php artisan test --testsuite=Feature
php artisan test --testsuite=Unit

# Run specific test
php artisan test --filter AuthTest
```

### Test Coverage

The project aims for 85%+ test coverage across controllers and services.

## Database Seeding

The seeder creates:
- 3 Admin users
- 3 Manager users
- 5 Regular users
- 5 Projects
- 10 Tasks
- 10 Comments

All users are assigned their respective roles using Spatie Permission.

## Environment Variables

Key environment variables:

```env
APP_NAME="Project Management System"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=project_management
DB_USERNAME=root
DB_PASSWORD=

MAIL_MAILER=smtp
MAIL_HOST=mailpit
MAIL_PORT=1025
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS="hello@example.com"
MAIL_FROM_NAME="${APP_NAME}"

QUEUE_CONNECTION=sync
CACHE_DRIVER=file
SESSION_DRIVER=file
```

## Project Structure

```
app/
├── DTO/                    # Data Transfer Objects
├── Events/                # Event classes
├── Http/
│   ├── Controllers/        # API Controllers
│   ├── Middleware/         # Custom middleware
│   └── Requests/           # Form Request validation
├── Jobs/                   # Queue jobs
├── Listeners/              # Event listeners
├── Models/                 # Eloquent models
├── Notifications/         # Notification classes
├── Providers/             # Service providers
├── Services/              # Business logic services
└── Traits/                # Reusable traits

database/
├── factories/             # Model factories
├── migrations/            # Database migrations
└── seeders/              # Database seeders

routes/
└── api.php               # API routes

tests/
├── Feature/              # Feature tests
└── Unit/                 # Unit tests
```

## Key Features Implementation

### 1. Authentication & Authorization
- Laravel Sanctum for API authentication
- Spatie Permission for role-based access control
- Custom middleware for API logging

### 2. Caching
- Project listings are cached for 15 minutes
- Cache is automatically cleared on project updates
- Uses Laravel Cache facade

### 3. Notifications
- Email notifications when tasks are assigned
- Push notifications via queue jobs
- Event-driven architecture

### 4. Polymorphic Relationships
- Comments can be attached to both Projects and Tasks
- Uses Laravel's morphMany relationship

### 5. Services & Traits
- TaskAssignmentService for task assignment logic
- NotificationService for push notifications
- ProjectCacheService for caching
- CommonQueryScopes trait for reusable query scopes

## Queue Configuration

For development, use sync driver (default). For production:

1. Set `QUEUE_CONNECTION=database` in `.env`
2. Run migrations (jobs table already exists)
3. Start queue worker:

```bash
php artisan queue:work
```

Or use supervisor for production:

```ini
[program:laravel-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /path/to/artisan queue:work --sleep=3 --tries=3
autostart=true
autorestart=true
user=www-data
numprocs=2
redirect_stderr=true
stdout_logfile=/path/to/worker.log
```

## Mail Configuration

For development, use Mailpit or Mailtrap:

```env
MAIL_MAILER=smtp
MAIL_HOST=127.0.0.1
MAIL_PORT=1025
```

## Troubleshooting

### Permission Issues
If you encounter permission errors:
```bash
php artisan permission:cache-reset
php artisan cache:clear
```

### Queue Not Processing
Make sure queue worker is running:
```bash
php artisan queue:work
```

### Tests Failing
Clear cache and run migrations:
```bash
php artisan cache:clear
php artisan config:clear
php artisan migrate:fresh --seed
```

## Contributing

1. Fork the repository
2. Create your feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## Support

For support, email support@example.com or create an issue in the repository.

---

**Built with ❤️ using Laravel 12**
