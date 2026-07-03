<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreProjectRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
{
    return true;
}

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
{
    return [
        'name' => 'required|max:255',
        'client_name' => 'required|max:255',
        'platform' => 'required',
        'status' => 'required',
        'priority' => 'required',
        'deadline' => 'nullable|date',
        'description' => 'nullable|string',
    ];
}
}
