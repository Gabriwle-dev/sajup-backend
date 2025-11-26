<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DocumentoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'caso_id' => 'required|exists:casos,id',
            'arquivo' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ];
    }
}
