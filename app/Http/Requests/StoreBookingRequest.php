<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'room_id' => ['required', 'integer', 'exists:rooms,id'],
            'title' => ['required', 'string', 'max:255'],
            'booked_by' => ['required', 'string', 'max:100'],
            'date' => ['required', 'date'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i'],
            'attendee_count' => ['nullable', 'integer', 'min:1'],
            'recurrence' => ['nullable', 'string', 'in:none,weekly_4'],
            'status' => ['prohibited'],
            'cancelled_at' => ['prohibited'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'title' => is_string($this->title) ? trim($this->title) : $this->title,
            'booked_by' => is_string($this->booked_by) ? trim($this->booked_by) : $this->booked_by,
            'recurrence' => $this->input('recurrence', 'none'),
        ]);
    }
}
