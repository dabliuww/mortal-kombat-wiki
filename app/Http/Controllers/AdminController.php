<?php

namespace App\Http\Controllers;

use App\Models\Comentario;
use App\Models\Contribuicao;
use App\Models\Jogo;
use App\Models\Personagem;
use App\Models\Reino;
use App\Models\User;
use Illuminate\Contracts\View\View;

class AdminController extends Controller
{
    // ==========================================
    // PAINEL ADMINISTRATIVO
    // ==========================================

    public function index(): View
    {
        $totalUsuarios = User::count();

        $totalAdministradores = User::where('role', 'admin')->count();

        $totalPersonagens = Personagem::count();

        $totalJogos = Jogo::count();

        $totalReinos = Reino::count();

        $totalComentarios = Comentario::count();

        $totalContribuicoes = Contribuicao::count();

        $contribuicoesPendentes = Contribuicao::where('status', 'pendente')->count();

        $contribuicoesAprovadas = Contribuicao::where('status', 'aprovada')->count();

        $contribuicoesRecusadas = Contribuicao::where('status', 'recusada')->count();

        $contribuicoesRecentes = Contribuicao::with('user')
            ->latest()
            ->take(5)
            ->get();

        $usuariosRecentes = User::latest()
            ->take(5)
            ->get();

        return view('admin.index', compact(
            'totalUsuarios',
            'totalAdministradores',
            'totalPersonagens',
            'totalJogos',
            'totalReinos',
            'totalComentarios',
            'totalContribuicoes',
            'contribuicoesPendentes',
            'contribuicoesAprovadas',
            'contribuicoesRecusadas',
            'contribuicoesRecentes',
            'usuariosRecentes'
        ));
    }
}
