<?php

namespace App\Http\Requests\Notification;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RegisterTokenRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // User must be authenticated via middleware
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'deviceId' => ['required', 'string', 'max:255'],
            'token' => ['required', 'string'],
            'platform' => ['required', 'string', Rule::in(['android', 'ios', 'web'])],
            'deviceInfo' => ['sometimes', 'array'],
            'deviceInfo.model' => ['sometimes', 'string', 'max:255'],
            'deviceInfo.brand' => ['sometimes', 'string', 'max:255'],
            'deviceInfo.version' => ['sometimes', 'string', 'max:255'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'deviceId.required' => 'Device ID is required.',
            'token.required' => 'Push token is required.',
            'platform.in' => 'Platform must be one of: android, ios, web.',
        ];
    }
}

