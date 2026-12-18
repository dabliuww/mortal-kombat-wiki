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
        'numero',
    ];

    /** @return MorphMany<Comentario, $this> */
    public function comentarios(): MorphMany
    {
        return $this->morphMany(Comentario::class, 'comentavel');
    }
}
