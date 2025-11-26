<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Documento extends Model
{
    use HasFactory;

    protected $fillable = [
        'caso_id','nome_original','caminho','tipo'
    ];

    public function caso()
    {
        return $this->belongsTo(Caso::class);
    }

    // gerar URL pública
    public function url()
    {
        return $this->caminho ? asset('storage/'.$this->caminho) : null;
    }
}
