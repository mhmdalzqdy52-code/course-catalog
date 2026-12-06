<?php

namespace Database\Seeders;

use App\Models\Instructor;
use Illuminate\Database\Seeder;

class CatalogSeeder extends Seeder
{
    /**
     * Creates 3 instructors and 10 courses.
     */
    public function run(): void
    {
        $catalog = [
            [
                'instructor' => ['name' => 'Dr. Sara Al-Harbi', 'email' => 'sara.alharbi@example.edu', 'department' => 'Computer Science'],
                'courses' => [
                    ['code' => 'CS101', 'title' => 'Introduction to Programming', 'credits' => 3, 'is_open' => true,
                     'description' => 'Variables, control flow, functions and basic data structures using Python.'],
                    ['code' => 'CS201', 'title' => 'Data Structures', 'credits' => 3, 'is_open' => true,
                     'description' => 'Lists, stacks, queues, trees, hash tables and how to choose between them.'],
                    ['code' => 'CS305', 'title' => 'Algorithms', 'credits' => 4, 'is_open' => false,
                     'description' => 'Sorting, searching, graph algorithms and complexity analysis.'],
                    ['code' => 'CS410', 'title' => 'Machine Learning Basics', 'credits' => 3, 'is_open' => true,
                     'description' => 'Regression, classification and model evaluation with real datasets.'],
                ],
            ],
            [
                'instructor' => ['name' => 'Dr. Omar Haddad', 'email' => 'omar.haddad@example.edu', 'department' => 'Information Systems'],
                'courses' => [
                    ['code' => 'IS210', 'title' => 'Database Systems', 'credits' => 3, 'is_open' => true,
                     'description' => 'Relational modelling, SQL, normalisation and transactions.'],
                    ['code' => 'IS250', 'title' => 'Web Development with Laravel', 'credits' => 3, 'is_open' => true,
                     'description' => 'Routing, controllers, Blade templates and Eloquent ORM.'],
                    ['code' => 'IS330', 'title' => 'Systems Analysis and Design', 'credits' => 3, 'is_open' => false,
                     'description' => 'Requirements gathering, UML diagrams and project planning.'],
                ],
            ],
            [
                'instructor' => ['name' => 'Prof. Lina Mansour', 'email' => 'lina.mansour@example.edu', 'department' => 'Cybersecurity'],
                'courses' => [
                    ['code' => 'CY120', 'title' => 'Cybersecurity Fundamentals', 'credits' => 3, 'is_open' => true,
                     'description' => 'Threats, vulnerabilities, risk and the basics of defence.'],
                    ['code' => 'CY240', 'title' => 'Secure Web Applications', 'credits' => 3, 'is_open' => true,
                     'description' => 'OWASP Top 10, input validation, authentication and session security.'],
                    ['code' => 'CY350', 'title' => 'Ethics and Professional Practice', 'credits' => 2, 'is_open' => false,
                     'description' => 'Privacy, intellectual property and professional codes of conduct.'],
                ],
            ],
        ];

        foreach ($catalog as $entry) {
            $instructor = Instructor::create($entry['instructor']);

            // Creating through the hasMany relationship fills in instructor_id.
            foreach ($entry['courses'] as $course) {
                $instructor->courses()->create($course);
            }
        }
    }
}
