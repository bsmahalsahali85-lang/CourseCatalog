<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Course Catalog')</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>
<body>
<header><nav><a href="{{ route('courses.index') }}">Course Catalog</a></nav></header>
<main>@yield('content')</main>
</body>
</html>
