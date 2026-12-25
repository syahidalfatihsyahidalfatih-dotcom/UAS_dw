<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTrainingShipScheduleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'maritime_course_id' => ['required', 'integer', 'exists:maritime_courses,id'],
            'ship_name' => ['required', 'string', 'max:255'],
            'departure_port' => ['required', 'string', 'max:255'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'capacity' => ['required', 'integer', 'min:1'],
            'status' => ['required', Rule::in(['dijadwalkan', 'berlangsung', 'selesai', 'dibatalkan'])],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
