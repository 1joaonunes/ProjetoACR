<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class UpdateProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return Auth::check() && Auth::user()->isAdmin;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required',
            'desc' => 'required',
            'cost' => 'required|numeric',
            'cat' => 'required|exists:categories,id',
            'img' => 'nullable',
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'O nome do produto é obrigatório.',
            'desc.required' => 'A descrição é obrigatória.',
            'cost.required' => 'O valor é obrigatório.',
            'cost.numeric' => 'O valor deve ser numérico.',
            'cat.required' => 'A categoria é obrigatória.',
            'cat.exists' => 'A categoria selecionada não existe.',
        ];
    }
}
