<?php

namespace App\Http\Requests\Course;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCourseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $course = $this->route('course');

        return [
            'title' => [
                'required',
                'string',
                'max:255',
                Rule::unique('courses', 'title')->ignore($course->id),
            ],
            'description' => 'nullable|string|max:1000',
            'duration_weeks' => 'required|integer|min:1',
            'fee' => 'required|numeric|min:0',
        ];
    }
}
