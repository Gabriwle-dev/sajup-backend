<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CasoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'cliente_id' => 'required|exists:clientes,id',
            'aluno_id' => 'nullable|exists:usuarios,id',
            'advogado_id' => 'nullable|exists:usuarios,id',
            'status' => 'required|string|in:aguardando_validacao,em_analise,concluido',
            'descricao' => 'required|string',
        ];
    }
}
