<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TodoRequest extends FormRequest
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
        $rules = [
            'task' => 'required|string|min:3',
        ];

        // Only enforce is_done validation during updates
        if ($this->isMethod('PUT') || $this->isMethod('PATCH')) {
            $rules['is_done'] = 'required|boolean';
        }

        return $rules;
    }

    /**
     * Custom messages for validation errors.
     */
    public function messages(): array
    {
        return [
            'task.required' => 'Task harus diisi.',
            'task.min' => 'Task minimal harus terdiri dari 3 karakter.',
            'is_done.required' => 'Status task harus diisi.',
            'is_done.boolean' => 'Status task harus bernilai benar atau salah.',
        ];
    }
}
