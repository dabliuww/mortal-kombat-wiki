<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contribuicao;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ContribuicaoController extends Controller
{
    // ==========================================
    // LISTAR CONTRIBUIÇÕES
    // ==========================================

    public function index(Request $request): View
    {
        $status = $request->query('status', 'todas');

        $query = Contribuicao::with(['user', 'revisor']);

        if (in_array($status, ['pendente', 'aprovada', 'recusada'], true)) {
            $query->where('status', $status);
        } else {
            $status = 'todas';
        }

        $contribuicoes = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $total = Contribuicao::count();

        $pendentes = Contribuicao::where('status', 'pendente')->count();

        $aprovadas = Contribuicao::where('status', 'aprovada')->count();

        $recusadas = Contribuicao::where('status', 'recusada')->count();

        return view('admin.contribuicoes.index', compact(
            'contribuicoes',
            'status',
            'total',
            'pendentes',
            'aprovadas',
            'recusadas'
        ));
    }

    // ==========================================
    // VISUALIZAR CONTRIBUIÇÃO
    // ==========================================

    public function show(int $id): View
    {
        $contribuicao = Contribuicao::with(['user', 'revisor'])
            ->findOrFail($id);

        return view('admin.contribuicoes.show', compact('contribuicao'));
    }

    // ==========================================
    // ANALISAR CONTRIBUIÇÃO
    // ==========================================

    public function update(Request $request, int $id): RedirectResponse
    {
        $dados = $request->validate([
            'status' => ['required', 'in:aprovada,recusada'],
            'resposta_admin' => [
                'nullable',
                'required_if:status,recusada',
                'string',
                'max:2000',
            ],
        ], [
            'status.required' => 'Selecione uma decisão.',
            'status.in' => 'Decisão inválida.',
            'resposta_admin.required_if' => 'Informe o motivo da recusa.',
            'resposta_admin.max' => 'A resposta não pode ultrapassar 2.000 caracteres.',
        ]);

        $contribuicao = Contribuicao::findOrFail($id);

        $atualizadas = Contribuicao::where('id', $contribuicao->id)
            ->where('status', 'pendente')
            ->update([
                'status' => $dados['status'],
                'resposta_admin' => $dados['resposta_admin'] ?? null,
                'revisado_por' => Auth::id(),
                'revisado_em' => now(),
            ]);

        if ($atualizadas === 0) {
            return redirect()
                ->route('admin.contribuicoes.show', $id)
                ->with('error', 'Esta contribuição já foi analisada.');
        }

        $mensagem = $dados['status'] === 'aprovada'
            ? 'Contribuição aprovada com sucesso!'
            : 'Contribuição recusada com sucesso!';

        return redirect()
            ->route('admin.contribuicoes.index')
            ->with('success', $mensagem);
    }
}
