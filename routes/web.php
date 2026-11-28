<?php

use App\Models\Course;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/students');
});

// ================= STUDENT ROUTES =================

// Main page: List all students & courses
Route::get('/students', function () {
    $students = Student::all();
    $courses = Course::all();
    return view('students.index', compact('students', 'courses'));
});

// Show create student form
Route::get('/students/create', function () {
    return view('students.create');
});

// Store new student
Route::post('/students', function (Request $request) {
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:students,email',
        'phone' => 'required|string|max:20',
        'address' => 'nullable|string',
        'date_of_birth' => 'nullable|date',
    ]);

    Student::create($validated);
    return redirect('/students')->with('student_success', 'Student added successfully.');
});

// Show edit student form
Route::get('/students/{student}/edit', function (Student $student) {
    return view('students.edit', compact('student'));
});

// Update student
Route::put('/students/{student}', function (Request $request, Student $student) {
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:students,email,' . $student->id,
        'phone' => 'required|string|max:20',
        'address' => 'nullable|string',
        'date_of_birth' => 'nullable|date',
    ]);

    $student->update($validated);
    return redirect('/students')->with('student_success', 'Student updated successfully.');
});

// Delete student
Route::delete('/students/{student}', function (Student $student) {
    $student->delete();
    return redirect('/students')->with('student_success', 'Student deleted successfully.');
});

// ================= COURSE ROUTES =================

// Redirect /courses to main dashboard
Route::get('/courses', function () {
    return redirect('/students');
});

// Show create course form
Route::get('/courses/create', function () {
    return view('courses.create');
});

// Store new course
Route::post('/courses', function (Request $request) {
    $validated = $request->validate([
        'code' => 'required|string|max:50|unique:courses,code',
        'title' => 'required|string|max:255',
        'credits' => 'required|integer|min:1',
        'description' => 'nullable|string',
    ]);

    Course::create($validated);
    return redirect('/students')->with('course_success', 'Course added successfully.');
});

// Show single course detail
Route::get('/courses/{course}', function (Course $course) {
    return view('courses.show', compact('course'));
});

// Show edit course form
Route::get('/courses/{course}/edit', function (Course $course) {
    return view('courses.edit', compact('course'));
});

// Update course
Route::put('/courses/{course}', function (Request $request, Course $course) {
    $validated = $request->validate([
        'code' => 'required|string|max:50|unique:courses,code,' . $course->id,
        'title' => 'required|string|max:255',
        'credits' => 'required|integer|min:1',
        'description' => 'nullable|string',
    ]);

    $course->update($validated);
    return redirect('/students')->with('course_success', 'Course updated successfully.');
});

// Delete course
Route::delete('/courses/{course}', function (Course $course) {
    $course->delete();
    return redirect('/students')->with('course_success', 'Course deleted successfully.');
});