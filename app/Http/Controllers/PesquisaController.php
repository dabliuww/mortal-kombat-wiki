<?php

namespace App\Http\Controllers;

use App\Models\Jogo;
use App\Models\Personagem;
use App\Models\Reino;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class PesquisaController extends Controller
{
    private function normalizar(?string $texto): string
    {
        return preg_replace(
            '/[^a-z0-9]+/',
            '',
            strtolower(Str::ascii($texto ?? ''))
        );
    }

    /**
     * @template TModel of \Illuminate\Database\Eloquent\Model
     *
     * @param  Builder<TModel>  $query
     * @param  list<string>  $campos
     * @return \Illuminate\Database\Eloquent\Collection<int, TModel>
     */
    private function filtrar(
        Builder $query,
        array $campos,
        string $termo,
        int $limite
    ): \Illuminate\Database\Eloquent\Collection {
        /** @var \Illuminate\Database\Eloquent\Collection<int, TModel> $itens */
        $itens = $query->get()
            ->filter(function ($item) use ($campos, $termo) {

                foreach ($campos as $campo) {
                    if (str_contains(
                        $this->normalizar((string) $item->$campo),
                        $termo
                    )) {
                        return true;
                    }
                }

                return false;
            })
            ->take($limite)
            ->values();

        return $itens;
    }

    /**
     * @return array<string, Collection<int, covariant array{nome: string, tipo: string, descricao: string|null, imagem: string|null, url: string}>>
     */
    private function buscar(string $busca, int $limite): array
    {
        $termo = $this->normalizar($busca);

        if (strlen($termo) < 2) {
            return [
                'personagens' => collect(),
                'jogos' => collect(),
                'reinos' => collect(),
            ];
        }

        $personagens = $this->filtrar(
            Personagem::orderBy('nome'),
            [
                'nome',
                'nome_completo',
                'titulo',
                'reino',
                'afiliacao',
                'afinidade',
            ],
            $termo,
            $limite
        )->map(fn ($item) => [
            'nome' => $item->nome,
            'tipo' => 'Personagem',
            'descricao' => $item->nome_completo ?? $item->reino,
            'imagem' => $item->iconeUrl(),
            'url' => $item->perfilUrl(),
        ]);

        $jogos = $this->filtrar(
            Jogo::orderByDesc('ano'),
            ['nome'],
            $termo,
            $limite
        )->map(fn ($item) => [
            'nome' => $item->nome,
            'tipo' => 'Jogo',
            'descricao' => (string) $item->ano,
            'imagem' => $item->imagem
                ? asset($item->imagem)
                : null,
            'url' => url('/jogos').'#jogo-'.$item->id,
        ]);

        $reinos = $this->filtrar(
            Reino::orderBy('nome'),
            ['nome', 'nome_original'],
            $termo,
            $limite
        )->map(fn ($item) => [
            'nome' => $item->nome,
            'tipo' => 'Reino',
            'descricao' => $item->nome_original,
            'imagem' => null,
            'url' => url('/historia').'#reino-'.$item->id,
        ]);

        return compact('personagens', 'jogos', 'reinos');
    }

    private function termo(Request $request): string
    {
        $dados = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
        ]);

        return trim($dados['q'] ?? '');
    }

    public function index(Request $request): View
    {
        $busca = $this->termo($request);
        $resultados = $this->buscar($busca, 50);

        $total = collect($resultados)
            ->sum(fn ($grupo) => $grupo->count());

        return view('pesquisa.index', compact(
            'busca',
            'resultados',
            'total'
        ));
    }

    public function sugestoes(Request $request): JsonResponse
    {
        $resultados = $this->buscar(
            $this->termo($request),
            5
        );

        return response()->json(
            collect($resultados)->collapse()->values()
        );
    }
}
