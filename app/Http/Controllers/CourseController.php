<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Contracts\View\View;

class CourseController
{
    public function index(): View
    {
        $courses = Course::with('instructor')->orderBy('code')->get();

        return view('courses.index', compact('courses'));
    }

    public function show(string $id): View
    {
        $course = Course::with('instructor')->findOrFail($id);

        return view('courses.show', compact('course'));
    }
}
