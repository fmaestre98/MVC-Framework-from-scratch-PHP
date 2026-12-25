# MVC Framework from Scratch (PHP)

A small, reusable MVC starter. It keeps the original shape of this project — front controller, routes, controllers, models, and PHP views — and adds the pieces a new application usually needs on day one.

Ecommerce was used only as evidence of which generic capabilities matter in a real app. Product-specific UnDosTres code is not part of this framework.

## Features

- Routing for GET, POST, PUT, PATCH, and DELETE, including `:param` segments and query strings
- Middleware (`csrf`, `auth`) and a `Request` / `Response` layer
- Controllers with views, redirects, and JSON helpers
- Layouts and HTML escaping
- Session login demo, secure cookies, and CSRF protection
- PDO mini-ORM with prepared statements
- Versioned migrations
- Environment config via `.env`
- Validation helpers
- Dockerized Apache + MySQL
- PHPUnit tests

## Project structure

```
app/
  Controllers/
  Middleware/
  Models/
bootstrap/app.php
config/
database/
  migrations/
  migrate.php
lib/
public/
resources/views/
routes/web.php
tests/
```

## Getting started

### 1. Configure the environment

```sh
cp .env.example .env
composer install
```

### 2. Run with Docker Compose

```sh
docker compose up --build
```

The app waits for MySQL, runs migrations, and serves [http://localhost:8080](http://localhost:8080).

Demo login:

- Email: `demo@example.com`
- Password: `password`

### 3. Useful routes

- `/` home
- `/about`
- `/users` user list
- `/users/create` create user (login required)
- `/login`
- `/group/{groupName}` dynamic route

## Routing

```php
use App\Controllers\UserController;
use Lib\Route;

Route::get('/users', [UserController::class, 'index']);
Route::post('/users', [UserController::class, 'store'])->middleware(['csrf', 'auth']);
Route::get('/users/:id', [UserController::class, 'show']);
```

`routes/web.php` only registers routes. `public/index.php` loads the bootstrap and calls `Route::dispatch()`.

If a controller method type-hints `Lib\Request` as its first argument, the router injects the current request. Remaining arguments are route parameters.

Read input with `$request->input('email')`, which uses `$_REQUEST`.

## Controllers and views

```php
return $this->view('users.index', [
    'title' => 'Users',
    'users' => $users,
]);
```

Views live in `resources/views/`. Dots become directories: `users.index` → `resources/views/users/index.php`. Escape output with `e($value)`.

## Models

```php
class User extends Model
{
    public static string $tableName = 'users';
    public static array $schema = [
        'id' => 'INT AUTO_INCREMENT PRIMARY KEY',
        'name' => 'VARCHAR(255) NOT NULL',
        'email' => 'VARCHAR(255) NOT NULL UNIQUE',
        'password' => 'VARCHAR(255) NOT NULL',
    ];
    public static array $fillable = ['name', 'email', 'password'];
}
```

```php
User::all();
User::find($id);
User::where('email', $email);
User::create([...]);
User::update($id, [...]);
User::delete($id);
```

Run migrations:

```sh
php database/migrate.php
php database/migrate.php --from-models
```

## CSRF and sessions

POST, PUT, PATCH, and DELETE routes that change state should use the `csrf` middleware. Forms include `csrf_field()`. JSON clients can send `X-CSRF-Token`.

This starter stores the CSRF token in the PHP session. A multi-pod deployment can later replace that with a signed double-submit cookie.

## Tests

```sh
composer test
```

Tests use SQLite in memory and do not need MySQL.

## Notes for new projects

- Copy `.env.example` and change credentials before any shared environment.
- Keep DocumentRoot on `public/`.
- Add middleware in `app/Middleware` and register aliases in `bootstrap/app.php`.
