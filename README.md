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

When a user opens a page like `/courses/3`, the browser sends an HTTP request that always enters the app through `public/index.php`. This file loads Composer's autoloader and boots the Laravel application, which reads the configuration and registers the service providers. The request is then passed through the middleware, which handles things like sessions, cookies and CSRF protection. Next, the router looks in `routes/web.php` for a route that matches the URL and sends the request to `CourseController@show`, passing `3` as the `{id}` parameter. The controller uses the Eloquent `Course` model to fetch the course and its instructor from the database, then returns the `courses.show` Blade view with that data. Blade turns the view into HTML, Laravel wraps it in a response, the response goes back out through the middleware, and the browser displays the page.

## AI use statement

I used Claude (Anthropic) for this assignment. Claude wrote the code for the models, migrations, seeders, controller, routes and Blade views, wrote this README including the request lifecycle paragraph above, and guided me step by step through installing Laravel Herd, using Git and pushing to GitHub. I ran the Artisan commands (`make:controller`, `make:model`, `migrate --seed`) and the Git commands myself, and tested both routes in the browser.
