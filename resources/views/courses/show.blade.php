@extends('layouts.app')

@section('title', $course->title . ' | Course Catalog')

@section('content')
    <a href="{{ route('courses.index') }}">Back to courses</a>
    <article class="panel">
        <p class="code">{{ $course->code }}</p>
        <h1>{{ $course->title }}</h1>
        <p>{{ $course->description }}</p>
        <dl><dt>Instructor</dt><dd>{{ $course->instructor->name }}</dd></dl>
    </article>
@endsection
