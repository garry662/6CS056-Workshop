<?php
namespace App\Http\Controllers;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
class CourseController extends Controller
{
/**
* Admin sees every course; a normal user sees only their own.
*/
public function index(Request $request)
{
$user = $request->user();
$courses = $user->isAdmin()
? Course::with('user')->orderBy('id', 'asc')->get()
: $user->courses()->with('user')->orderBy('id', 'asc')->get();
return view('course.list', ['courses' => $courses]);
}

public function search(Request $request)
{
    $search = $request->query('search', '');
    $user = $request->user();

    $query = $user->isAdmin()
        ? Course::with('user')->orderBy('id', 'asc')
        : $user->courses()->with('user')->orderBy('id', 'asc');

    if ($search !== null && trim($search) !== '') {
        $query->where('name', 'like', '%' . trim($search) . '%');
    }

    return response()->json($query->get());
}
public function create()
{
return view('course.create');
}
/**
* The owner is always the logged-in user, never a value from the form.
*/
public function store(Request $request)
{
$validated = $request->validate($this->rules());
$course = $request->user()->courses()->create($validated);
return redirect()
->route('courses.index')
->with('success', "Course {$course->name} created successfully!");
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
$course->update($request->validate($this->rules()));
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
/**
* Validation rules. Note: there is no 'user_id' rule, so it can never come from the browser.
*/
private function rules(): array
{
return [
'name' => 'required|string|max:255',
'description' => 'nullable|string|max:1000',
'duration' => 'required|integer|min:1',
'fee' => 'required|numeric|min:0',
'difficulty' => ['required', Rule::in(['Easy', 'Medium', 'Hard'])],
'is_active' => 'boolean',
];
}
}