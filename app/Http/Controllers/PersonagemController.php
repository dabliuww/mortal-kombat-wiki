<?php

namespace App\Http\Controllers;

use App\Models\Personagem;

class PersonagemController extends Controller
{
    public function show(Personagem $personagem)
    {
        $ehFavorito = auth()->check()
            && $personagem->favorites()
                ->where('user_id', auth()->id())
                ->exists();

        return view('personagem-dinamico', compact(
            'personagem',
            'ehFavorito'
        ));
    }
}