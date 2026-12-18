<?php

namespace App\Http\Controllers;

use App\Models\Comentario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ComentarioController extends Controller
{
    // ==========================================
    // LISTAR COMENTÁRIOS DO USUÁRIO
    // ==========================================

    public function index()
    {
        $comentarios = Comentario::with('comentavel')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('comentarios.index', compact('comentarios'));
    }

    // ==========================================
    // PUBLICAR COMENTÁRIO
    // ==========================================

    public function store(Request $request, string $tipo, int $id)
    {
        $dados = $request->validate([
            'conteudo' => ['required', 'string', 'min:2', 'max:2000'],
        ], [
            'conteudo.required' => 'Escreva um comentário antes de enviar.',
            'conteudo.min' => 'O comentário precisa ter pelo menos 2 caracteres.',
            'conteudo.max' => 'O comentário não pode ultrapassar 2000 caracteres.',
        ]);

        $model = $this->getModel($tipo);

        if (!$model) {
            abort(404);
        }

        $item = $model::findOrFail($id);

        $item->comentarios()->create([
            'user_id' => Auth::id(),
            'conteudo' => $dados['conteudo'],
        ]);

        return back()->with('success', 'Comentário publicado com sucesso!');
    }

    // ==========================================
    // EDITAR COMENTÁRIO
    // ==========================================

    public function update(Request $request, int $id)
    {
        $comentario = Comentario::findOrFail($id);

        if (
            $comentario->user_id !== Auth::id()
            && !Auth::user()->isAdmin()
        ) {
            abort(403);
        }

        $dados = $request->validate([
            'conteudo' => ['required', 'string', 'min:2', 'max:2000'],
        ]);

        $comentario->update([
            'conteudo' => $dados['conteudo'],
        ]);

        return back()->with('success', 'Comentário atualizado com sucesso!');
    }

    // ==========================================
    // EXCLUIR COMENTÁRIO
    // ==========================================

    public function destroy(int $id)
    {
        $comentario = Comentario::findOrFail($id);

        if (
            $comentario->user_id !== Auth::id()
            && !Auth::user()->isAdmin()
        ) {
            abort(403);
        }

        $comentario->delete();

        return back()->with('success', 'Comentário excluído com sucesso!');
    }

    // ==========================================
    // IDENTIFICAR TIPO DE CONTEÚDO
    // ==========================================

    private function getModel(string $tipo): ?string
    {
        return match ($tipo) {
            'personagem' => \App\Models\Personagem::class,
            'jogo' => \App\Models\Jogo::class,
            'reino' => \App\Models\Reino::class,
            default => null,
        };
    }
}
