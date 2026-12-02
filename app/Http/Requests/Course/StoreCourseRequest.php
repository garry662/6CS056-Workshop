<?php

namespace App\Http\Requests\Course;

use Illuminate\Foundation\Http\FormRequest;

class StoreCourseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255|unique:courses,title',
            'description' => 'nullable|string|max:1000',
            'duration_weeks' => 'required|integer|min:1',
            'fee' => 'required|numeric|min:0',
        ];
    }
}
