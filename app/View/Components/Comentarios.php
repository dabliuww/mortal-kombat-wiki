<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class Comentarios extends Component
{
    public $item;
    public $tipo;

    public function __construct($item, string $tipo)
    {
        $this->item = $item;
        $this->tipo = $tipo;
    }

    public function render(): View
    {
        return view('components.comentarios');
    }
}
