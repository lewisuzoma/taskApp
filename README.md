# Laravel Task App (API + Vanilla JS + Tailwind)

## Overview
Small Task app with:
- Roles: Admin, User
- Admin: CRUD Tasks
- User: View tasks, create/manage Lists under tasks (all via API & Vanilla JS)
- Laravel Sanctum for API auth
- TailwindCSS frontend (Vanilla JS)
- Seeder creates Admin and User samples

## Requirements
- PHP 8.1+
- Composer
- MySQL

## Setup (quickstart)
1. Clone repo
2. `composer install`
3. Copy `.env.example` to `.env` and set DB settings.
4. Database name `task_app`.
5. Generate key:
   - `php artisan key:generate`
6. Migrate & seed:
   - `php artisan migrate --seed`
7. Serve:
   - `php artisan serve`

## Default seeded accounts
- Admin:
  - Email: admin@example.com
  - Password: password
- User:
  - Email: user@example.com
  - Password: password

## API endpoints
- POST `/api/register` - register {name,email,password,password_confirmation,role}
- POST `/api/login` - login {email,password}
- POST `/api/logout` - logout (auth)
- GET `/api/me` - current user (auth)
- GET `/api/tasks` - list tasks (public)
- GET `/api/tasks/{id}` - show task (public)
- POST `/api/tasks` - create task (admin)
- PUT `/api/tasks/{id}` - update task (admin)
- DELETE `/api/tasks/{id}` - delete task (admin)
- GET `/api/my-lists` - lists for authenticated user
- GET `/api/lists` - lists (authenticated, filtered to user)
- POST `/api/lists` - create list (auth)
- PUT `/api/lists/{id}` - update list (owner)
- DELETE `/api/lists/{id}` - delete list (owner)

## Run tests
`php artisan test`

## Frontend
Static files are in `public/`:
- `/js/api.js` - helper

View files are in `resource/`:
- `/auth`
   - `/login.blade.php` - login
   - `/register.blade.php` - register
- `/admin/task.blade.php` - admin dashboard
- `/user/tasks.blade.php` - user dashboard

## Notes
- For production, use cookie-based Sanctum SPA auth (not localStorage).
- Add HTTPS, strong passwords, password reset flows, email verification.
