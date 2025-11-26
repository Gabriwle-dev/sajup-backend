<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

class Usuario extends Authenticatable
{
    use HasFactory, HasApiTokens;

    protected $table = 'usuarios';

    protected $fillable = [
        'nome',
        'email',
        'senha',
        'tipo',
    ];

    protected $hidden = [
        'senha',
        'remember_token',
    ];

    // Mutator para hash automático da senha
    public function setSenhaAttribute($value)
    {
        $this->attributes['senha'] = bcrypt($value);
    }

    // Laravel usa "password" internamente → vamos mapear
    public function getAuthPassword()
    {
        return $this->senha;
    }
}
