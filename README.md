<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

# MI API (Backend)

This repository contains the Laravel backend for the Management Inventaris application. It exposes JSON REST endpoints consumed by the Nuxt frontend (`mi_web`).

---

## Quick start ✅

1. Copy `.env.example` to `.env` and configure DB credentials

```bash
cp .env.example .env
php artisan key:generate
```

2. Install dependencies

```bash
composer install
```

3. Run migrations and seeders

```bash
php artisan migrate --seed
# or to refresh
php artisan migrate:fresh --seed
```

4. Run app

```bash
php artisan serve --port=8000
```

---

## Architecture & Key Files

- `app/Models/` — Eloquent models (Department, Member, Item, User)
- `app/Http/Controllers/` — Controllers for Departments, Members, Items, Analytics, Auth
- `routes/api.php` — API route definitions (routes are protected using `AttachJwtFromCookie` middleware)
- `database/migrations/` — Table definitions (departments, members, items)
- `database/seeders/` — Seed initial data

---

## Database / ERD

Derived from migrations:

- departments
    - `id` (PK), `name`, timestamps
- members
    - `id` (PK), `name`, `position`, `department_id` (FK -> departments.id), timestamps
- items
    - `id` (PK), `inv_id`, `name`, `serial_number`, `specification`, `status`, `department_id` (FK -> departments.id), `member_id` (FK -> members.id), timestamps

Mermaid ERD (can be rendered in supporting viewers):

```mermaid
erDiagram
    DEPARTMENTS {
        INT id PK
        VARCHAR name
    }
    MEMBERS {
        INT id PK
        VARCHAR name
        VARCHAR position
        INT department_id FK
    }
    ITEMS {
        INT id PK
        INT inv_id
        VARCHAR name
        VARCHAR serial_number
        TEXT specification
        VARCHAR status
        INT department_id FK
        INT member_id FK
    }

    DEPARTMENTS ||--o{ MEMBERS : has
    DEPARTMENTS ||--o{ ITEMS : has
    MEMBERS ||--o{ ITEMS : owns
```

---

## API Endpoints

All endpoints are under `/api` and most require cookie-based JWT authentication (middleware: `AttachJwtFromCookie`). Use `credentials: 'include'` from the frontend.

- Auth
    - POST `/api/login` — login and set cookie
        - Body: `{ login: string (email or username), password: string }`
        - Response: `{ user: {...} }` + cookie
    - GET `/api/me` — current user
    - POST `/api/logout` — logout (clear cookie)
    - POST `/api/refresh` — refresh token

- Departments
    - GET `/api/departments` — list departments
        - Example Response: `[{ id: 1, name: 'IT', created_at: '...', updated_at: '...' }, ...]`
    - POST `/api/departments` — create (body `{ name }`)
    - PUT `/api/departments/{id}` — update
    - DELETE `/api/departments/{id}` — delete

- Members
    - GET `/api/members` — list members (includes department relation)
        - Example Response: `[{ id:1, name:'Alice', position:'Manager', department: { id:1, name:'IT' } }, ...]`
    - POST `/api/members` — create (body `{ name, position, department_id }`)
    - PUT `/api/members/{id}` — update
    - DELETE `/api/members/{id}` — delete

- Items
    - GET `/api/items` — list items (includes department & member relations)
    - POST `/api/items` — create (body `{ inv_id, name, serial_number, specification, status, department_id, member_id }`)
    - PUT `/api/items/{id}` — update
    - DELETE `/api/items/{id}` — delete

- Analytics
    - GET `/api/analytics/status` — returns counts grouped by item status
        - Example Response: `{ barangBaik: 10, barangRusak: 2, dilelang: 0, tidakDipakai: 1 }`

---

## Example cURL

Login and fetch departments using cookie session:

```bash
curl -c cookies.txt -X POST http://localhost:8000/api/login -H "Content-Type: application/json" -d '{"login":"admin@example.com","password":"password"}'
curl -b cookies.txt http://localhost:8000/api/departments
```

---

## Seeders

Seeders are in `database/seeders`. To run department seeds individually:

```bash
php artisan db:seed --class=DepartmentsTableSeeder
```

---

## Debugging & Logs

- Enable debug in `.env` (`APP_DEBUG=true`) for detailed exceptions (do not use in production)
- Tail logs:

```bash
Get-Content .\storage\logs\laravel.log -Tail 200 -Wait
```

---

## Contributing

Follow the standard Laravel contribution patterns. Run `composer dump-autoload` and `php artisan optimize:clear` after controller/model changes when needed.

---

(Original Laravel README content continues below)

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework. You can also check out [Laravel Learn](https://laravel.com/learn), where you will be guided through building a modern Laravel application.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
