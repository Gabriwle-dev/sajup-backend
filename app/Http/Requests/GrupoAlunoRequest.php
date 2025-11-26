<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GrupoAlunoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'grupo_id' => 'required|exists:grupos,id',
            'aluno_id' => 'required|exists:usuarios,id',
        ];
    }
}
