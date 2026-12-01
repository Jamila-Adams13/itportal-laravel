<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CourseController extends Controller
{
    public function index(): View
    {
        return view('admin.courses.index', [
            'courses' => Course::orderBy('name')->orderBy('id')->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('admin.courses.form', ['course' => new Course()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $course = new Course();
        $course->forceFill($this->validateCourse($request, $course))->save();

        return redirect()->route('admin.courses.index')
            ->with('status', 'Course added.');
    }

    public function edit(Course $course): View
    {
        return view('admin.courses.form', ['course' => $course]);
    }

    public function update(Request $request, Course $course): RedirectResponse
    {
        $course->forceFill($this->validateCourse($request, $course))->save();

        return redirect()->route('admin.courses.index')
            ->with('status', 'Course updated.');
    }

    public function confirmDelete(Course $course): View
    {
        return view('admin.courses.confirm-delete', ['course' => $course]);
    }

    public function destroy(Course $course): RedirectResponse
    {
        try {
            $course->delete();
        } catch (QueryException $exception) {
            report($exception);

            return redirect()->route('admin.courses.index')
                ->with('error', 'The course could not be deleted.');
        }

        return redirect()->route('admin.courses.index')
            ->with('status', 'Course deleted.');
    }

    private function validateCourse(Request $request, Course $course): array
    {
        $uniqueCode = Rule::unique('courses', 'cde');

        if ($course->exists) {
            $uniqueCode->ignore($course);
        }

        return $request->validate([
            'cde' => ['required', 'string', 'max:10', $uniqueCode],
            'name' => ['required', 'string', 'max:255'],
            'credits' => ['required', 'integer', 'between:0,255'],
            'prerequisites' => ['nullable', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:16000'],
        ]);
    }
}