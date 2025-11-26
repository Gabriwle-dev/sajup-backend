<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Grupo extends Model
{
    use HasFactory;

    protected $fillable = ['nome'];

    public function alunos()
    {
        return $this->belongsToMany(Usuario::class, 'grupo_alunos', 'grupo_id', 'aluno_id');
    }
}
