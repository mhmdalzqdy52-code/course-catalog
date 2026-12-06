@extends('layouts.app')

@section('title', 'All Courses')

@section('content')
    <h1>All Courses</h1>

    @if ($courses->isEmpty())
        <p class="muted">No courses yet. Run <code>php artisan migrate --seed</code>.</p>
    @else
        <p class="muted">{{ $courses->count() }} courses available</p>

        <div class="grid">
            @foreach ($courses as $course)
                <x-course-card :course="$course" />
            @endforeach
        </div>
    @endif
@endsection
