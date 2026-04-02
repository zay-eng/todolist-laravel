# ✅ TodoList — Laravel 48h Sprint

<div align="center">

![Laravel](https://img.shields.io/badge/Laravel-12-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.2-777BB4?style=for-the-badge&logo=php&logoColor=white)
![SQLite](https://img.shields.io/badge/SQLite-003B57?style=for-the-badge&logo=sqlite&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)

A full-featured **Task Management** web application built with Laravel 12, featuring authentication, CRUD operations, filtering, search, and pagination.

</div>

---

## ✨ Features

- 🔐 **Authentication** — Register, Login, Logout with session management
- ➕ **Create Tasks** — Title, description, status, priority, due date
- 📋 **View Tasks** — List with statistics dashboard
- ✏️ **Edit Tasks** — Update any task details
- 🗑️ **Delete Tasks** — With confirmation dialog
- 🔄 **Toggle Status** — Quick status change (pending → in progress → completed)
- 🔍 **Search** — Search by title or description
- 🎛️ **Filter** — Filter by status and priority
- 📄 **Pagination** — 10 tasks per page
- 🔒 **Authorization** — Users can only access their own tasks
- 🌐 **RTL Design** — Full Arabic UI with Bootstrap 5 RTL

---

## 🖥️ Screenshots

| Login | Tasks List | Create Task |
|-------|-----------|-------------|
| ![login](https://via.placeholder.com/250x150/6C63FF/white?text=Login) | ![tasks](https://via.placeholder.com/250x150/43D9A2/white?text=Tasks) | ![create](https://via.placeholder.com/250x150/FFB830/white?text=Create) |

---

## 🗂️ Project Structure

```
app/
├── Http/Controllers/
│   ├── Auth/AuthController.php    # Register, Login, Logout
│   └── TaskController.php         # Full CRUD + toggleStatus
├── Models/
│   ├── Task.php                   # Task model with scopes & accessors
│   └── User.php                   # User model

database/migrations/
├── 0001_01_01_000000_create_users_table.php
└── 2024_01_01_000001_create_tasks_table.php

resources/views/
├── layouts/app.blade.php          # Main layout (Navbar + Flash messages)
├── auth/
│   ├── login.blade.php
│   └── register.blade.php
└── tasks/
    ├── index.blade.php            # List + stats + filter + search
    ├── create.blade.php
    ├── edit.blade.php
    └── show.blade.php

routes/web.php                     # All routes
```

---

## 🗃️ Database Schema

### `users` table
| Column | Type | Description |
|--------|------|-------------|
| id | bigint PK | Auto increment |
| name | string | Full name |
| email | string unique | Email address |
| password | string | Hashed password |
| timestamps | — | created_at, updated_at |

### `tasks` table
| Column | Type | Description |
|--------|------|-------------|
| id | bigint PK | Auto increment |
| user_id | FK → users | Task owner |
| title | string(255) | Task title |
| description | text nullable | Task description |
| status | enum | pending / in_progress / completed |
| priority | enum | low / medium / high |
| due_date | date nullable | Due date |
| timestamps | — | created_at, updated_at |

---

## 🌐 Routes

| Method | URL | Action | Middleware |
|--------|-----|--------|------------|
| GET | `/` | Redirect to tasks | — |
| GET | `/register` | Show register form | guest |
| POST | `/register` | Process registration | guest |
| GET | `/login` | Show login form | guest |
| POST | `/login` | Process login | guest |
| POST | `/logout` | Logout | auth |
| GET | `/tasks` | List all tasks | auth |
| GET | `/tasks/create` | Show create form | auth |
| POST | `/tasks` | Store new task | auth |
| GET | `/tasks/{id}` | Show task details | auth |
| GET | `/tasks/{id}/edit` | Show edit form | auth |
| PUT | `/tasks/{id}` | Update task | auth |
| DELETE | `/tasks/{id}` | Delete task | auth |
| PATCH | `/tasks/{id}/status` | Toggle status | auth |

---

## 🚀 Installation

### Requirements
- PHP >= 8.2
- Composer
- SQLite (included with PHP) or MySQL

### Steps

**1. Clone the repository**
```bash
git clone https://github.com/YOUR_USERNAME/todolist-laravel.git
cd todolist-laravel
```

**2. Install dependencies**
```bash
composer install
```

**3. Environment setup**
```bash
cp .env.example .env
php artisan key:generate
```

**4. Configure database in `.env`**
```env
# SQLite (easiest)
DB_CONNECTION=sqlite
# then create the file:
# touch database/database.sqlite

# OR MySQL
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=todolist
DB_USERNAME=root
DB_PASSWORD=
```

**5. Run migrations**
```bash
php artisan migrate
```

**6. Start the server**
```bash
php artisan serve
```

Open [http://localhost:8000](http://localhost:8000) 🎉

---

## 🛠️ Tech Stack

| Technology | Version | Purpose |
|-----------|---------|---------|
| Laravel | 12 | PHP Framework |
| PHP | 8.2 | Backend language |
| SQLite | 3 | Database |
| Bootstrap | 5.3 RTL | CSS Framework |
| Bootstrap Icons | 1.11 | Icon library |
| Cairo Font | — | Arabic typography |

---

## 👨‍💻 Development

Built as part of a **48-hour Sprint** competition — Day 1 deliverables:

- [x] Project setup & environment
- [x] Database migrations
- [x] Authentication system (Register/Login/Logout)
- [x] Task Model & Controller
- [x] Create task
- [x] View tasks (list + details)
- [x] Edit task
- [x] Delete task
- [x] Toggle task status
- [x] Search & Filter
- [x] Pagination
- [x] Arabic RTL UI

---

## 📄 License

This project is open source and available under the [MIT License](LICENSE).

---

<div align="center">
Made with ❤️ using Laravel
</div>