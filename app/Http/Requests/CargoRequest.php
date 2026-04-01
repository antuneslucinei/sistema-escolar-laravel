<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CargoRequest extends FormRequest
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
            //validação dos campos
            'titulo' => ['required', 'string', 'max:150'],
            'descricao' => ['required', 'string', 'max:200'],
            'status' => ['required']
        ];
    }

    public function messages(): array
    {
        return [
            'titulo.required' => 'O campo título é obrigatório!',
            'titulo.string' => 'O campo título deve ser um texto!',
            'titulo.max' => 'O campo título deve ter no máximo 100 caracteres!',

            'status.required' => 'O campo status é obrigatório, favor selecionar uma opção!',

            'descricao.required' => 'O campo descrição é obrigatório!',
            'descricao.string' => 'O campo descrição deve ser um texto!',
            'descricao.max' => 'O campo descrição deve ter no máximo 200 caracteres!'
        ];
    }
}

