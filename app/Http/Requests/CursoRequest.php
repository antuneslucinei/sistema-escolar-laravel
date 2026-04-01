<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CursoRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return True;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    //rules: regras de validação
    public function rules(): array
    {
        return [
            //validação dos campos
            'nome' => ['required', 'string', 'max:150'],
            'descricao' => ['required', 'string', 'max:200'],
            'status' => ['required']
        ];
    }

    public function messages(): array
    {
        return [
            'nome.required' => 'O campo nome é obrigatório!',
            'nome.string' => 'O campo nome deve ser um texto!',
            'nome.max' => 'O campo nome deve ter no máximo 150 caracteres!',

            'status.required' => 'O campo status é obrigatório, favor selecionar uma opção!',

            'descricao.required' => 'O campo descrição é obrigatório!',
            'descricao.string' => 'O campo descrição deve ser um texto!',
            'descricao.max' => 'O campo descrição deve ter no máximo 200 caracteres!'
        ];
    }
}
