<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Symfony\Component\String\TruncateMode;

class TipoConteudoRequest extends FormRequest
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
            'tipo' => ['required', 'string', 'max:100'],
            'status' => ['required']
        ];
    }

    public function messages(): array
    {
        return [
            'tipo.required' => 'O campo tipo é obrigatório!',
            'tipo.max' => 'O campo tipo deve ter no máximo 100 caracteres!',
            'status.required' => 'O campo status é obrigatório, favor selecionar uma opção!'
        ];
    }
}
