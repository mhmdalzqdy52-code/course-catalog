# Course Catalog (Laravel)

A small Laravel app where students can browse courses and see each course's instructor.

- `/courses` lists every course
- `/courses/{id}` shows one course and its instructor

## Requirements

- PHP 8.2 or newer
- Composer
- SQLite (default) or MySQL

## Setup

```bash
git clone <your-repo-url> course-catalog
cd course-catalog
composer install
cp .env.example .env          # Windows: copy .env.example .env
php artisan key:generate
php artisan migrate --seed    # creates the tables and adds 3 instructors and 10 courses
php artisan serve
```

Open http://127.0.0.1:8000/courses

To reset the data: `php artisan migrate:fresh --seed`

## Project structure

| Part | File |
|---|---|
| Routes | `routes/web.php` |
| Controller (made with `php artisan make:controller CourseController`) | `app/Http/Controllers/CourseController.php` |
| Models and relationships (`hasMany` / `belongsTo`) | `app/Models/Instructor.php`, `app/Models/Course.php` |
| Migrations (courses has a foreign key to instructors) | `database/migrations/2026_12_06_104124_create_instructors_table.php`, `2026_12_06_104125_create_courses_table.php` |
| Seeder | `database/seeders/CatalogSeeder.php` |
| Layout | `resources/views/layouts/app.blade.php` |
| Blade component | `resources/views/components/course-card.blade.php` |
| Pages | `resources/views/courses/index.blade.php`, `show.blade.php` |

## Security

`.env` holds the app key and database settings. It is listed in `.gitignore` and is not committed. Only `.env.example` (no secrets) is in the repository.

## The Laravel request lifecycle

<!-- WRITE THIS PARAGRAPH YOURSELF, in your own words. The brief requires it. -->

## AI use statement

<!-- Fill this in honestly. Example structure:
I used <tool name> to <what you used it for: e.g. generate a first draft of the
models, migrations, seeder and Blade views>. I then <what you did yourself:
e.g. ran and tested every route, changed X, wrote the lifecycle paragraph>.
-->
