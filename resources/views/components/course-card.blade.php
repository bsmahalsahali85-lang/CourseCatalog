@props(['course'])

<article class="panel">
    <p class="code">{{ $course->code }}</p>
    <h2><a href="{{ route('courses.show', ['id' => $course->id]) }}">{{ $course->title }}</a></h2>
    <p>{{ $course->instructor->name }}</p>
</article>
