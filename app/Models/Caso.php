<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Caso extends Model
{
    use HasFactory;

    protected $table = 'casos';

    protected $fillable = [
        'cliente_id','aluno_id','advogado_id','status','descricao'
    ];

    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }

    public function aluno()
    {
        return $this->belongsTo(Usuario::class, 'aluno_id');
    }

    public function advogado()
    {
        return $this->belongsTo(Usuario::class, 'advogado_id');
    }

    public function documentos()
    {
        return $this->hasMany(Documento::class, 'caso_id');
    }
}
