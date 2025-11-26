<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    use HasFactory;

    protected $fillable = [
        'nome','cpf','telefone','email','endereco'
    ];

    public function casos()
    {
        return $this->hasMany(Caso::class, 'cliente_id');
    }
}
