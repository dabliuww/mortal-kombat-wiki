<?php

namespace App\Http\Controllers;

use App\Models\Jogo;
use App\Models\Personagem;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class FavoriteController extends Controller
{
    // Exibir favoritos
    public function index(): View
    {
        $favorites = auth()->user()
            ->favorites()
            ->with('favoritable')
            ->latest()
            ->get();

        $personagens = $favorites
            ->where('favoritable_type', Personagem::class)
            ->pluck('favoritable');

        $jogos = $favorites
            ->where('favoritable_type', Jogo::class)
            ->pluck('favoritable');

        return view('profile.favorites', compact(
            'personagens',
            'jogos'
        ));
    }

    // Adicionar favorito
    public function store(string $type, int $id): RedirectResponse
    {
        $model = $this->getModel($type);

        if (! $model) {
            abort(404);
        }

        $item = $model::findOrFail($id);

        auth()->user()->favorites()->firstOrCreate([
            'favoritable_type' => $model,
            'favoritable_id' => $item->id,
        ]);

        return back()->with('success', 'Adicionado aos favoritos!');
    }

    // Remover favorito
    public function destroy(string $type, int $id): RedirectResponse
    {
        $model = $this->getModel($type);

        if (! $model) {
            abort(404);
        }

        auth()->user()->favorites()
            ->where('favoritable_type', $model)
            ->where('favoritable_id', $id)
            ->delete();

        return back()->with('success', 'Removido dos favoritos!');
    }

    // Modelos permitidos
    private function getModel(string $type): ?string
    {
        return match ($type) {
            'personagem' => Personagem::class,
            'jogo' => Jogo::class,
            default => null,
        };
    }
}
