<?php

use Illuminate\Support\Facades\Route;
use App\Models\Personagem;
use App\Models\Jogo;
use App\Models\Reino;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\ComentarioController;
use App\Http\Controllers\ContribuicaoController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Admin\ContribuicaoController as AdminContribuicaoController;
use App\Http\Controllers\Admin\UsuarioController as AdminUsuarioController;

// ==========================================
// PÁGINA INICIAL
// ==========================================

Route::get('/', function () {
    return view('welcome');
})->name('home');

// ==========================================
// PERSONAGENS
// ==========================================

Route::get('/personagens', function () {
    $personagens = Personagem::orderBy('id')->get();

    return view('personagens', compact('personagens'));
});

// ==========================================
// JOGOS
// ==========================================

Route::get('/jogos', function () {
    $jogos = Jogo::orderBy('ano')->get();

    return view('jogos', compact('jogos'));
});

// ==========================================
// HISTÓRIA
// ==========================================

Route::get('/historia', function () {
    $reinos = Reino::orderBy('numero')->get();

    return view('historia', compact('reinos'));
});

// ==========================================
// PÁGINAS INDIVIDUAIS DOS PERSONAGENS
// ==========================================

Route::get('/personagens/scorpion', function () {
    $personagem = Personagem::where('nome', 'Scorpion')->firstOrFail();
    return app(\App\Http\Controllers\PersonagemController::class)->show($personagem);
});

Route::get('/personagens/sub-zero', function () {
    $personagem = Personagem::where('nome', 'Sub-Zero')->firstOrFail();
    return app(\App\Http\Controllers\PersonagemController::class)->show($personagem);
});

Route::get('/personagens/liu-kang', function () {
    $personagem = Personagem::where('nome', 'Liu Kang')->firstOrFail();
    return app(\App\Http\Controllers\PersonagemController::class)->show($personagem);
});

Route::get('/personagens/raiden', function () {
    $personagem = Personagem::where('nome', 'Raiden')->firstOrFail();
    return app(\App\Http\Controllers\PersonagemController::class)->show($personagem);
});

Route::get('/personagens/johnny-cage', function () {
    $personagem = Personagem::where('nome', 'Johnny Cage')->firstOrFail();
    return app(\App\Http\Controllers\PersonagemController::class)->show($personagem);
});

Route::get('/personagens/kitana', function () {
    $personagem = Personagem::where('nome', 'Kitana')->firstOrFail();
    return app(\App\Http\Controllers\PersonagemController::class)->show($personagem);
});

Route::get('/personagens/mileena', function () {
    $personagem = Personagem::where('nome', 'Mileena')->firstOrFail();
    return app(\App\Http\Controllers\PersonagemController::class)->show($personagem);
});

Route::get('/personagens/kunglao', function () {
    $personagem = Personagem::where('nome', 'Kung Lao')->firstOrFail();
    return app(\App\Http\Controllers\PersonagemController::class)->show($personagem);
});

Route::get('/personagens/kung-lao', function () {
    return redirect('/personagens/kunglao');
});

Route::get('/personagens/rain', function () {
    $personagem = Personagem::where('nome', 'Rain')->firstOrFail();
    return app(\App\Http\Controllers\PersonagemController::class)->show($personagem);
});

Route::get('/personagens/noob-saibot', function () {
    $personagem = Personagem::where('nome', 'Noob Saibot')->firstOrFail();
    return app(\App\Http\Controllers\PersonagemController::class)->show($personagem);
});

Route::get('/personagens/reptile', function () {
    $personagem = Personagem::where('nome', 'Reptile')->firstOrFail();
    return app(\App\Http\Controllers\PersonagemController::class)->show($personagem);
});

Route::get('/personagens/ermac', function () {
    $personagem = Personagem::where('nome', 'Ermac')->firstOrFail();
    return app(\App\Http\Controllers\PersonagemController::class)->show($personagem);
});

// ==========================================
// ÁREA DO USUÁRIO
// ==========================================

Route::middleware(['auth'])->group(function () {

    // ======================================
    // PAINEL DO USUÁRIO
    // ======================================

    Route::view('/dashboard', 'dashboard')
        ->name('dashboard');

    // ======================================
    // PERFIL
    // ======================================

    Route::get('/perfil', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::put('/perfil', [ProfileController::class, 'update'])
        ->name('profile.update');

    // ======================================
    // FAVORITOS
    // ======================================

    Route::get('/favoritos', [FavoriteController::class, 'index'])
        ->name('favorites.index');

    Route::post('/favoritos/{type}/{id}', [FavoriteController::class, 'store'])
        ->name('favorites.store');

    Route::delete('/favoritos/{type}/{id}', [FavoriteController::class, 'destroy'])
        ->name('favorites.destroy');

    // ======================================
    // COMENTÁRIOS
    // ======================================

    Route::get('/meus-comentarios', [ComentarioController::class, 'index'])
        ->name('comentarios.index');

    Route::post('/comentarios/{tipo}/{id}', [ComentarioController::class, 'store'])
        ->name('comentarios.store');

    Route::put('/comentarios/{id}', [ComentarioController::class, 'update'])
        ->name('comentarios.update');

    Route::delete('/comentarios/{id}', [ComentarioController::class, 'destroy'])
        ->name('comentarios.destroy');

    // ======================================
    // CONTRIBUIÇÕES
    // ======================================

    Route::get('/minhas-contribuicoes', [ContribuicaoController::class, 'index'])
        ->name('contribuicoes.index');

    Route::get('/contribuicoes/nova', [ContribuicaoController::class, 'create'])
        ->name('contribuicoes.create');

    Route::post('/contribuicoes', [ContribuicaoController::class, 'store'])
        ->name('contribuicoes.store');
});

// ==========================================
// ÁREA ADMINISTRATIVA
// ==========================================

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // ==================================
        // PAINEL ADMINISTRATIVO
        // ==================================

        Route::get('/', [AdminController::class, 'index'])
            ->name('index');

        // ==================================
        // GERENCIAMENTO DE CONTRIBUIÇÕES
        // ==================================

        Route::get('/contribuicoes', [AdminContribuicaoController::class, 'index'])
            ->name('contribuicoes.index');

        Route::get('/contribuicoes/{id}', [AdminContribuicaoController::class, 'show'])
            ->whereNumber('id')
            ->name('contribuicoes.show');

        Route::put('/contribuicoes/{id}', [AdminContribuicaoController::class, 'update'])
            ->whereNumber('id')
            ->name('contribuicoes.update');

        // ==================================
        // GERENCIAMENTO DE USUÁRIOS
        // ==================================

        Route::get('/usuarios', [AdminUsuarioController::class, 'index'])
            ->name('usuarios.index');

        Route::get('/usuarios/{id}', [AdminUsuarioController::class, 'show'])
            ->whereNumber('id')
            ->name('usuarios.show');

        Route::put('/usuarios/{id}', [AdminUsuarioController::class, 'update'])
            ->whereNumber('id')
            ->name('usuarios.update');

        Route::delete('/usuarios/{id}', [AdminUsuarioController::class, 'destroy'])
            ->whereNumber('id')
            ->name('usuarios.destroy');

    });


/*
|--------------------------------------------------------------------------
| MODERACAO ADMINISTRATIVA DE COMENTARIOS
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/comentarios', [\App\Http\Controllers\Admin\ComentarioController::class, 'index'])
            ->name('comentarios.index');

        Route::delete('/comentarios/{id}', [\App\Http\Controllers\Admin\ComentarioController::class, 'destroy'])
            ->whereNumber('id')
            ->name('comentarios.destroy');

    });


/*
|--------------------------------------------------------------------------
| GERENCIAMENTO DE CONTEUDO DA WIKI
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'admin'])
    ->prefix('admin/conteudo')
    ->name('admin.conteudo.')
    ->group(function () {

        Route::get('/{tipo}', [\App\Http\Controllers\Admin\ConteudoController::class, 'index'])
            ->whereIn('tipo', ['personagens', 'jogos', 'reinos'])
            ->name('index');

        Route::get('/{tipo}/novo', [\App\Http\Controllers\Admin\ConteudoController::class, 'create'])
            ->whereIn('tipo', ['personagens', 'jogos', 'reinos'])
            ->name('create');

        Route::post('/{tipo}', [\App\Http\Controllers\Admin\ConteudoController::class, 'store'])
            ->whereIn('tipo', ['personagens', 'jogos', 'reinos'])
            ->name('store');

        Route::get('/{tipo}/{id}/editar', [\App\Http\Controllers\Admin\ConteudoController::class, 'edit'])
            ->whereIn('tipo', ['personagens', 'jogos', 'reinos'])
            ->whereNumber('id')
            ->name('edit');

        Route::put('/{tipo}/{id}', [\App\Http\Controllers\Admin\ConteudoController::class, 'update'])
            ->whereIn('tipo', ['personagens', 'jogos', 'reinos'])
            ->whereNumber('id')
            ->name('update');

        Route::delete('/{tipo}/{id}', [\App\Http\Controllers\Admin\ConteudoController::class, 'destroy'])
            ->whereIn('tipo', ['personagens', 'jogos', 'reinos'])
            ->whereNumber('id')
            ->name('destroy');

    });


// ==========================================
// PERFIS DINAMICOS DE PERSONAGENS
// ==========================================

Route::get(
    '/personagens/perfil/{personagem}',
    [\App\Http\Controllers\PersonagemController::class, 'show']
)
    ->whereNumber('personagem')
    ->name('personagens.show');


Route::get('/pesquisa', [
    \App\Http\Controllers\PesquisaController::class,
    'index'
])->middleware('throttle:60,1')->name('pesquisa.index');

Route::get('/pesquisa/sugestoes', [
    \App\Http\Controllers\PesquisaController::class,
    'sugestoes'
])->middleware('throttle:120,1')->name('pesquisa.sugestoes');
