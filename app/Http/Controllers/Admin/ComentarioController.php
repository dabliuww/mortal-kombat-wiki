<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comentario;
use App\Models\Jogo;
use App\Models\Personagem;
use App\Models\Reino;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ComentarioController extends Controller
{
    public function index(Request $request): View
    {
        $dados = $request->validate([
            'busca' => ['nullable', 'string', 'max:150'],
            'tipo' => ['nullable', 'in:todos,personagem,jogo,reino'],
        ]);

        $busca = trim($dados['busca'] ?? '');
        $tipo = $dados['tipo'] ?? 'todos';

        $tipos = [
            'personagem' => (new Personagem)->getMorphClass(),
            'jogo' => (new Jogo)->getMorphClass(),
            'reino' => (new Reino)->getMorphClass(),
        ];

        $query = Comentario::with(['user', 'comentavel']);

        if ($busca !== '') {
            $query->where(function ($q) use ($busca) {
                $q->where('conteudo', 'like', "%{$busca}%")
                    ->orWhereHas('user', function ($user) use ($busca) {
                        $user->where('name', 'like', "%{$busca}%")
                            ->orWhere('email', 'like', "%{$busca}%");
                    });
            });
        }

        if (isset($tipos[$tipo])) {
            $query->where('comentavel_type', $tipos[$tipo]);
        }

        $comentarios = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $total = Comentario::count();

        $totalPersonagens = Comentario::where(
            'comentavel_type',
            $tipos['personagem']
        )->count();

        $totalOutros = $total - $totalPersonagens;

        return view('admin.comentarios.index', compact(
            'comentarios',
            'busca',
            'tipo',
            'total',
            'totalPersonagens',
            'totalOutros'
        ));
    }

    public function destroy(int $id): RedirectResponse
    {
        $comentario = Comentario::findOrFail($id);

        $comentario->delete();

        return redirect()
            ->route('admin.comentarios.index')
            ->with('success', 'Comentário removido com sucesso!');
    }
}
