<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Menyaring parameter filter jadwal kapal latih.
 * Nilai yang tidak valid dianggap kosong (tidak menimbulkan error).
 */
class ScheduleFilterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Bersihkan parameter sebelum divalidasi agar filter tidak valid
     * otomatis diabaikan sesuai PRD.
     */
    protected function prepareForValidation(): void
    {
        $month = $this->query('month');
        $status = $this->query('status');

        $validMonth = is_string($month) && preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $month) === 1;
        $validStatus = is_string($status) && in_array($status, ['dijadwalkan', 'berlangsung', 'selesai', 'dibatalkan'], true);

        $this->merge([
            'month' => $validMonth ? $month : null,
            'status' => $validStatus ? $status : null,
        ]);
    }

    public function rules(): array
    {
        return [
            'month' => ['nullable', 'regex:/^\d{4}-(0[1-9]|1[0-2])$/'],
            'status' => ['nullable', Rule::in(['dijadwalkan', 'berlangsung', 'selesai', 'dibatalkan'])],
        ];
    }
}
