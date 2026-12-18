<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Contribuicao extends Model
{
    protected $table = 'contribuicoes';

    protected $fillable = [
        'user_id',
        'tipo',
        'titulo',
        'descricao',
    ];

    protected $casts = [
        'revisado_em' => 'datetime',
    ];

    // Usuário que enviou a contribuição
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Administrador responsável pela análise
    public function revisor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'revisado_por');
    }
}
