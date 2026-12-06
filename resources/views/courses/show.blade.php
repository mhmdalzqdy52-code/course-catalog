@extends('layouts.app')

@section('title', $course->title)

@section('content')
    <p><a href="{{ route('courses.index') }}">&larr; Back to all courses</a></p>

    <div class="card">
        <span class="code">{{ $course->code }}</span>
        <h1>{{ $course->title }}</h1>

        <p>{{ $course->description }}</p>

        <p><strong>Instructor:</strong> {{ $course->instructor->name }}
            <span class="muted">({{ $course->instructor->department }})</span></p>
        <p><strong>Credits:</strong> {{ $course->credits }}</p>
        <p><strong>Status:</strong>
            @if ($course->is_open)
                <span class="badge open">Open for registration</span>
            @else
                <span class="badge closed">Closed</span>
            @endif
        </p>
    </div>

    <h2>Other courses by {{ $course->instructor->name }}</h2>
    @php($others = $course->instructor->courses->where('id', '!=', $course->id))

    @if ($others->isEmpty())
        <p class="muted">This instructor has no other courses.</p>
    @else
        <ul>
            @foreach ($others as $other)
                <li><a href="{{ route('courses.show', $other->id) }}">{{ $other->code }} – {{ $other->title }}</a></li>
            @endforeach
        </ul>
    @endif
@endsection
