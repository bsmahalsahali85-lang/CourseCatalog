@extends('layouts.app')

@section('content')
    <h1>Courses</h1>
    @if ($courses->isEmpty())
        <p>No courses are currently available.</p>
    @else
        <div class="grid">
            @foreach ($courses as $course)
                <x-course-card :course="$course" />
            @endforeach
        </div>
    @endif
@endsection
