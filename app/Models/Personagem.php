<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Personagem extends Model
{
    protected $table = 'personagens';

    protected $fillable = [
        'nome',
        'nome_completo',
        'imagem',
        'reino',
        'afiliacao',
        'origem',
        'historia',
        'habilidades',
        'biografia',
        'titulo',
        'informacoes_extras',
        'afinidade',
        'rival',
        'aparicoes',
        'cor',
        'golpes',
        'finalizacoes',
    ];

    /** @return MorphMany<Favorite, $this> */
    public function favorites(): MorphMany
    {
        return $this->morphMany(
            Favorite::class,
            'favoritable'
        );
    }

    /** @return MorphMany<Comentario, $this> */
    public function comentarios(): MorphMany
    {
        return $this->morphMany(
            Comentario::class,
            'comentavel'
        );
    }

    public function paginaPersonalizada(): ?string
    {
        return match ($this->nome) {
            'Scorpion' => 'scorpion',
            'Sub-Zero' => 'sub-zero',
            'Liu Kang' => 'liu-kang',
            'Raiden' => 'raiden',
            'Johnny Cage' => 'johnny-cage',
            'Kitana' => 'kitana',
            'Mileena' => 'mileena',
            'Kung Lao' => 'kunglao',
            'Rain' => 'rain',
            'Noob Saibot' => 'noob-saibot',
            'Reptile' => 'reptile',
            'Ermac' => 'ermac',
            default => null,
        };
    }

    public function perfilUrl(): string
    {
        $pagina = $this->paginaPersonalizada();

        if ($pagina !== null) {
            return url('/personagens/'.$pagina);
        }

        return route('personagens.show', [
            'personagem' => $this->id,
        ]);
    }

    public function imagemUrl(): ?string
    {
        if (! $this->imagem) {
            return null;
        }

        return asset($this->imagem);
    }

    public function iconeUrl(): ?string
    {
        if (! $this->imagem) {
            return null;
        }

        if ($this->paginaPersonalizada() !== null) {
            return asset(
                str_replace('.png', '-icon.png', $this->imagem)
            );
        }

        return $this->imagemUrl();
    }
}
