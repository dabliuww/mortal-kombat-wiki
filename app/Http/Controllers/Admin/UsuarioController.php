<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contribuicao;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class UsuarioController extends Controller
{
    // LISTAR USUÁRIOS

    public function index(Request $request): View
    {
        $busca = trim((string) $request->query('busca', ''));
        $role = $request->query('role', 'todos');

        $query = User::query();

        if ($busca !== '') {
            $query->where(function ($q) use ($busca) {
                $q->where('name', 'like', "%{$busca}%")
                    ->orWhere('email', 'like', "%{$busca}%");
            });
        }

        if (in_array($role, ['admin', 'user'], true)) {
            $query->where('role', $role);
        } else {
            $role = 'todos';
        }

        $usuarios = $query
            ->withCount(['favorites', 'comentarios'])
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $total = User::count();

        $administradores = User::where('role', 'admin')->count();

        $membros = User::where('role', 'user')->count();

        return view('admin.usuarios.index', compact(
            'usuarios',
            'busca',
            'role',
            'total',
            'administradores',
            'membros'
        ));
    }

    // VISUALIZAR USUÁRIO

    public function show(int $id): View
    {
        $usuario = User::withCount([
            'favorites',
            'comentarios',
        ])->findOrFail($id);

        $totalContribuicoes = Contribuicao::where(
            'user_id',
            $usuario->id
        )->count();

        return view('admin.usuarios.show', compact(
            'usuario',
            'totalContribuicoes'
        ));
    }

    // ALTERAR PERMISSÕES

    public function update(Request $request, int $id): RedirectResponse
    {
        $dados = $request->validate([
            'role' => ['required', 'in:admin,user'],
        ], [
            'role.required' => 'Selecione um tipo de conta.',
            'role.in' => 'Tipo de conta inválido.',
        ]);

        if ($id === Auth::id()) {
            return back()->with(
                'error',
                'Você não pode alterar suas próprias permissões.'
            );
        }

        return DB::transaction(function () use ($id, $dados) {

            $administradores = User::where('role', 'admin')
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            $usuario = User::lockForUpdate()->findOrFail($id);

            if (
                $usuario->isAdmin() &&
                $dados['role'] === 'user' &&
                $administradores->count() <= 1
            ) {
                return back()->with(
                    'error',
                    'O sistema precisa ter pelo menos um administrador.'
                );
            }

            $usuario->role = $dados['role'];
            $usuario->save();

            return redirect()
                ->route('admin.usuarios.show', $usuario->id)
                ->with(
                    'success',
                    'Permissões atualizadas com sucesso!'
                );
        });
    }

    // EXCLUIR USUÁRIO

    public function destroy(int $id): RedirectResponse
    {
        if ($id === Auth::id()) {
            return back()->with(
                'error',
                'Você não pode excluir sua própria conta.'
            );
        }

        return DB::transaction(function () use ($id) {

            $administradores = User::where('role', 'admin')
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            $usuario = User::lockForUpdate()->findOrFail($id);

            if (
                $usuario->isAdmin() &&
                $administradores->count() <= 1
            ) {
                return back()->with(
                    'error',
                    'Não é possível excluir o último administrador.'
                );
            }

            $usuario->delete();

            return redirect()
                ->route('admin.usuarios.index')
                ->with(
                    'success',
                    'Usuário excluído com sucesso!'
                );
        });
    }
}
