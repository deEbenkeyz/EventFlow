<?php

namespace App\Http\Requests\Api\V1\Event;

use App\Enums\EventStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateEventRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'description' => ['sometimes', 'nullable', 'string'],
            'timezone' => ['sometimes', 'required', 'timezone'],
            'status' => ['sometimes', 'required', Rule::in(EventStatus::values())],
            'settings' => ['sometimes', 'nullable', 'array'],
        ];
    }
}
