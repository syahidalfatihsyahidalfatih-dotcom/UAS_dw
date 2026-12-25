<?php

namespace App\Http\Requests\Admin;

use App\Models\MaritimeCourse;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateMaritimeCourseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('slug') && trim((string) $this->input('slug')) === '') {
            $this->merge(['slug' => null]);
        }
    }

    public function rules(): array
    {
        /** @var MaritimeCourse $course */
        $course = $this->route('maritime_course');

        return [
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', Rule::unique('maritime_courses', 'slug')->ignore($course->id)],
            'summary' => ['nullable', 'string', 'max:1000'],
            'description' => ['required', 'string'],
            'duration_days' => ['nullable', 'integer', 'min:1', 'max:365'],
            'requirements' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}
