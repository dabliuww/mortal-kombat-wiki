<?php

namespace App\View\Components;

use App\Models\Jogo;
use App\Models\Personagem;
use App\Models\Reino;
use Illuminate\View\Component;
use Illuminate\View\View;

class Comentarios extends Component
{
    public \App\Models\Personagem|\App\Models\Jogo|Reino $item;

    public string $tipo;

    public function __construct(Personagem|Jogo|Reino $item, string $tipo)
    {
        $this->item = $item;
        $this->tipo = $tipo;
    }

    public function render(): View
    {
        return view('components.comentarios');
    }
}
