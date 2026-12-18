<?php

namespace App\Http\Controllers;

use App\Models\Contribuicao;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ContribuicaoController extends Controller
{
    // ==========================================
    // LISTAR MINHAS CONTRIBUIÇÕES
    // ==========================================

    public function index(): View
    {
        $contribuicoes = Contribuicao::where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('contribuicoes.index', compact('contribuicoes'));
    }

    // ==========================================
    // FORMULÁRIO DE NOVA CONTRIBUIÇÃO
    // ==========================================

    public function create(): View
    {
        return view('contribuicoes.create');
    }

    // ==========================================
    // ENVIAR CONTRIBUIÇÃO
    // ==========================================

    public function store(Request $request): RedirectResponse
    {
        $dados = $request->validate([
            'tipo' => ['required', 'in:sugestao,correcao,novo_conteudo'],
            'titulo' => ['required', 'string', 'min:5', 'max:150'],
            'descricao' => ['required', 'string', 'min:10', 'max:5000'],
        ], [
            'tipo.required' => 'Selecione o tipo de contribuição.',
            'tipo.in' => 'Tipo de contribuição inválido.',
            'titulo.required' => 'Informe um título.',
            'titulo.min' => 'O título precisa ter pelo menos 5 caracteres.',
            'titulo.max' => 'O título não pode ultrapassar 150 caracteres.',
            'descricao.required' => 'Escreva uma descrição.',
            'descricao.min' => 'A descrição precisa ter pelo menos 10 caracteres.',
            'descricao.max' => 'A descrição não pode ultrapassar 5000 caracteres.',
        ]);

        Contribuicao::create([
            'user_id' => Auth::id(),
            'tipo' => $dados['tipo'],
            'titulo' => $dados['titulo'],
            'descricao' => $dados['descricao'],
        ]);

        return redirect()
            ->route('contribuicoes.index')
            ->with('success', 'Contribuição enviada com sucesso! Aguarde a análise de um administrador.');
    }
}
