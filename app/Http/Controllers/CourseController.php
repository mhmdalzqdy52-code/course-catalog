<?php

namespace App\Http\Controllers;

use App\Models\Course;

class CourseController extends Controller
{
    /**
     * GET /courses - show every course with its instructor.
     */
    public function index()
    {
        // with('instructor') loads all instructors in one extra query
        // instead of one query per course (avoids the N+1 problem).
        $courses = Course::with('instructor')->orderBy('code')->get();

        return view('courses.index', compact('courses'));
    }

    /**
     * GET /courses/{id} - show one course.
     */
    public function show(int $id)
    {
        // findOrFail returns a 404 page if no course has this id.
        $course = Course::with('instructor')->findOrFail($id);

        return view('courses.show', compact('course'));
    }
}
