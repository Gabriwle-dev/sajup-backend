<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UsuarioRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nome' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:usuarios,email,' . $this->id,
            'senha' => $this->isMethod('post') ? 'required|string|min:6' : 'nullable|string|min:6',
            'tipo' => 'required|in:aluno,advogado,admin',
        ];
    }
}
