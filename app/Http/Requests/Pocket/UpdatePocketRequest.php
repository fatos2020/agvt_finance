<?php

namespace App\Http\Requests\Pocket;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePocketRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:255'],
            'balance_goal' => ['nullable', 'numeric', 'min:0'],//le goal doit etre >= balance
            'due_date' => ['required', 'date', 'after:today'], // Une date optionnelle, mais si fournie, elle doit etre future
            'is_blocked' => ['nullable', 'boolean'],
        ];
    }
}
