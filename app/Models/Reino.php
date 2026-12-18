<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Reino extends Model
{
    protected $table = 'reinos';

    protected $fillable = [
        'nome',
        'nome_original',
        'descricao',
        'numero'
    ];

    public function comentarios(): MorphMany
    {
        return $this->morphMany(Comentario::class, 'comentavel');
    }
}
