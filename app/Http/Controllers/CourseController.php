<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $courses = $request->user()->role === 'admin'
            ? Course::latest()->get()
            : $request->user()->courses()->latest()->get();

        return view('course.list', [
            'courses' => $courses,
        ]);
    }

    public function search(Request $request)
    {
        $search = $request->query('search', '');

        $query = $request->user()->role === 'admin'
            ? Course::query()
            : $request->user()->courses();

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%");
            });
        }

        $courses = $query->latest()->get();

        return response()->json($courses);
    }

    public function create()
    {
        return view('course.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->rules());
        $course = $request->user()->courses()->create($validated);

        return redirect()
            ->route('courses.index')
            ->with('success', "Course {$course->title} created successfully!");
    }

    public function show(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('course.detail', ['course' => $course]);
    }

    public function edit(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('course.edit', ['course' => $course]);
    }

    public function update(Request $request, Course $course)
    {
        Gate::authorize('manage-course', $course);

        $course->update($request->validate($this->rules($course)));

        return redirect()
            ->route('courses.show', $course)
            ->with('success', 'Course updated successfully!');
    }

    public function destroy(Course $course)
    {
        Gate::authorize('manage-course', $course);

        $course->delete();

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course deleted successfully!');
    }

    private function rules(?Course $course = null): array
    {
        return [
            'code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('courses')->ignore($course?->id),
            ],
            'title' => 'required|string|max:255',
            'credits' => 'required|integer|min:1',
            'description' => 'nullable|string',
        ];
    }
}