<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMateriRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'subject_id' => ['required', 'exists:mata_pelajarans,id'],
            'title' => ['required', 'string', 'max:255'],
            'file' => ['nullable', 'file', 'max:20480'], // Nullable during update
            'user_id' => ['required', 'exists:users,id'],
        ];
    }
}
