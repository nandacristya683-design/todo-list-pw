# Todo List PW - Laravel

Aplikasi Todo List berbasis Laravel yang memungkinkan pengguna mengelola daftar tugas dengan sistem autentikasi login.

## Features

* User Authentication (Login & Logout)
* Remember Me Login
* Create Todo
* Read Todo List
* Update Todo
* Delete Todo
* Mark Todo as Completed / Incomplete
* Form Validation
* Middleware Authentication & Guest

## Tech Stack

* Laravel 12
* PHP 8+
* MySQL / MariaDB
* Blade Template Engine
* Tailwind CSS

## Installation

### Clone Repository

```bash
git clone https://github.com/nandacristya683-design/todo-list-pw.git
cd todo-list-pw
```

### Install Dependencies

```bash
composer install
```

### Configure Environment

```bash
cp .env.example .env
```

Generate application key:

```bash
php artisan key:generate
```

### Configure Database

Edit file `.env`

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=todo_list
DB_USERNAME=root
DB_PASSWORD=
```

### Run Migration

```bash
php artisan migrate
```

### Start Development Server

```bash
php artisan serve
```

Open:

```text
http://127.0.0.1:8000
```

## Project Structure

```text
app/
├── Http/
│   ├── Controllers/
│   └── Requests/
database/
├── migrations/
├── seeders/
resources/
├── views/
routes/
└── web.php
```

## Improvements & Refactoring

### Bug Fixes

* Fixed incorrect namespace casing in Seeder.
* Fixed Remember Me authentication logic.
* Added default value for `is_done` column.
* Protected login routes using `guest` middleware.

### Refactoring

#### Form Request Validation

Validation logic moved to:

```text
app/Http/Requests/TodoRequest.php
```

Benefits:

* Cleaner Controller
* Reusable Validation Rules
* Easier Maintenance

#### Secure Logout

Logout process:

* Moved from Route Closure to Controller
* Changed method from GET to POST
* Protected with CSRF Token

## Testing

Run all tests:

```bash
php artisan test
```

## Author

**Veronca Ananda Eka Cristya**
NIM: 24102021
