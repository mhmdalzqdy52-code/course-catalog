{{-- Reusable component: <x-course-card :course="$course" /> --}}
@props(['course'])

<div class="card">
    <span class="code">{{ $course->code }}</span>
    <h2>
        <a href="{{ route('courses.show', $course->id) }}">{{ $course->title }}</a>
    </h2>
    <p class="muted">Instructor: {{ $course->instructor->name }}</p>
    <p>
        {{ $course->credits }} credits
        @if ($course->is_open)
            <span class="badge open">Open</span>
        @else
            <span class="badge closed">Closed</span>
        @endif
    </p>
</div>
