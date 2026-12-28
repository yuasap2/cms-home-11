<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContactRequest extends FormRequest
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
            'company' => 'required|string|max:20',
            'name' => 'required|string|max:20',
            'phone' => 'required|string|regex:/^[0-9-]+$/',
            'mail' => 'required|email|max:255',
            'birthday' => 'required|date|before_or_equal:today',
            'sex' => 'required|in:男,女',
            'job' => 'required|in:会社員（正社員）,パート・アルバイト',
            'contact' => 'required|string',
        ];
    }
}
