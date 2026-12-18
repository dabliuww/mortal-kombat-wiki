<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Jogo;
use App\Models\Personagem;
use App\Models\Reino;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ConteudoController extends Controller
{
    /** @return array{model: class-string<Personagem|Jogo|Reino>, titulo: string, singular: string, campos: array<string, array{string, string, bool}>} */
    private function configuracao(string $tipo): array
    {
        return match ($tipo) {
            'personagens' => [
                'model' => Personagem::class,
                'titulo' => 'Personagens',
                'singular' => 'Personagem',
                'campos' => [
                    'nome' => ['Nome', 'text', true],
                    'nome_completo' => ['Nome completo', 'text', false],
                    'titulo' => ['Título ou apelido', 'text', false],
                    'informacoes_extras' => ['Informações extras (Rótulo: Valor)', 'textarea', false],
                    'imagem' => ['Caminho ou URL da imagem', 'text', false],
                    'reino' => ['Reino', 'text', false],
                    'afiliacao' => ['Afiliação', 'text', false],
                    'origem' => ['Origem', 'text', false],
                    'historia' => ['História', 'textarea', false],
                    'biografia' => ['Biografia resumida', 'textarea', false],
                    'habilidades' => ['Habilidades e poderes', 'textarea', false],
                    'afinidade' => ['Afinidade', 'text', false],
                    'rival' => ['Principal rival', 'text', false],
                    'aparicoes' => ['Aparições nos jogos', 'textarea', false],
                    'cor' => ['Cor temática', 'color', true],
                ],
            ],

            'jogos' => [
                'model' => Jogo::class,
                'titulo' => 'Jogos',
                'singular' => 'Jogo',
                'campos' => [
                    'nome' => ['Nome', 'text', true],
                    'ano' => ['Ano de lançamento', 'number', true],
                    'descricao' => ['Descrição', 'textarea', true],
                    'imagem' => ['Caminho ou URL da capa', 'text', true],
                ],
            ],

            'reinos' => [
                'model' => Reino::class,
                'titulo' => 'Reinos',
                'singular' => 'Reino',
                'campos' => [
                    'nome' => ['Nome', 'text', true],
                    'nome_original' => ['Nome original', 'text', false],
                    'descricao' => ['Descrição', 'textarea', true],
                    'numero' => ['Número de exibição', 'number', true],
                ],
            ],

            default => abort(404),
        };
    }

    /** @return list<string> */
    private function personagensOriginais(): array
    {
        return [
            'Scorpion',
            'Sub-Zero',
            'Liu Kang',
            'Raiden',
            'Johnny Cage',
            'Kitana',
            'Mileena',
            'Kung Lao',
            'Rain',
            'Noob Saibot',
            'Reptile',
            'Ermac',
        ];
    }

    /**
     * @param  array{model: class-string<Personagem|Jogo|Reino>, titulo: string, singular: string, campos: array<string, array{string, string, bool}>}  $config
     * @return array<string, mixed>
     */
    private function validar(
        Request $request,
        array $config,
        ?int $id = null
    ): array {
        $regras = [];

        foreach ($config['campos'] as $campo => $info) {

            $regra = [$info[2] ? 'required' : 'nullable'];

            if ($info[1] === 'number') {
                $regra[] = 'integer';

                if ($campo === 'ano') {
                    $regra[] = 'min:1970';
                    $regra[] = 'max:2100';
                } else {
                    $regra[] = 'min:1';
                    $regra[] = 'max:9999';
                }
            } else {
                $regra[] = 'string';
                $regra[] = $info[1] === 'textarea'
                    ? 'max:30000'
                    : 'max:255';
            }

            if ($campo === 'cor') {
                $regra[] = 'regex:/^#[0-9a-fA-F]{6}$/';
            }

            if ($campo === 'nome') {
                $unique = Rule::unique(
                    (new $config['model'])->getTable(),
                    'nome'
                );

                if ($id !== null) {
                    $unique->ignore($id);
                }

                $regra[] = $unique;
            }

            if ($campo === 'imagem') {
                $regra[] = function ($attribute, $value, $fail) {
                    if (
                        ! preg_match(
                            '~^(https?://|/(?!/)|imagens/|storage/)~i',
                            $value
                        )
                    ) {
                        $fail('Informe um caminho local ou uma URL HTTP/HTTPS válida.');
                    }
                };
            }

            $regras[$campo] = $regra;
        }

        return $request->validate($regras);
    }

    public function index(Request $request, string $tipo): View
    {
        $config = $this->configuracao($tipo);

        $request->validate([
            'busca' => ['nullable', 'string', 'max:150'],
        ]);

        $busca = trim($request->input('busca', ''));

        $query = $config['model']::query();

        if ($busca !== '') {
            $query->where('nome', 'like', "%{$busca}%");
        }

        $itens = $query
            ->orderBy('id')
            ->paginate(12)
            ->withQueryString();

        $total = $config['model']::count();

        $originais = $this->personagensOriginais();

        return view('admin.conteudo.index', compact(
            'config',
            'tipo',
            'itens',
            'busca',
            'total',
            'originais'
        ));
    }

    public function create(string $tipo): View
    {
        $config = $this->configuracao($tipo);

        $item = new $config['model'];

        $editando = false;
        $protegido = false;

        return view('admin.conteudo.form', compact(
            'config',
            'tipo',
            'item',
            'editando',
            'protegido'
        ));
    }

    private function destinoRetorno(
        Request $request,
        string $tipo,
        Personagem|Jogo|Reino $item
    ): string {
        if ($item instanceof Personagem) {

            if ($request->input('retorno') === 'perfil') {
                return $item->perfilUrl();
            }

            if ($request->input('retorno') === 'catalogo') {
                return url('/personagens')
                    .'?selecionado='.$item->id;
            }
        }

        return route('admin.conteudo.index', $tipo);
    }

    public function store(Request $request, string $tipo): RedirectResponse
    {
        $config = $this->configuracao($tipo);

        $dados = $this->validar($request, $config);

        $item = $config['model']::create($dados);

        return redirect($this->destinoRetorno($request, $tipo, $item))
            ->with('success', 'Conteúdo cadastrado com sucesso!');
    }

    public function edit(string $tipo, int $id): View
    {
        $config = $this->configuracao($tipo);

        $item = $config['model']::findOrFail($id);

        $editando = true;

        $protegido = $tipo === 'personagens'
            && in_array($item->nome, $this->personagensOriginais(), true);

        return view('admin.conteudo.form', compact(
            'config',
            'tipo',
            'item',
            'editando',
            'protegido'
        ));
    }

    public function update(Request $request, string $tipo, int $id): RedirectResponse
    {
        $config = $this->configuracao($tipo);

        $item = $config['model']::findOrFail($id);

        $dados = $this->validar($request, $config, $id);

        if (
            $tipo === 'personagens'
            && in_array($item->nome, $this->personagensOriginais(), true)
            && $dados['nome'] !== $item->nome
        ) {
            return back()
                ->withInput()
                ->with('error', 'Este nome está vinculado a uma página personalizada.');
        }

        $item->update($dados);

        return redirect($this->destinoRetorno($request, $tipo, $item))
            ->with('success', 'Conteúdo atualizado com sucesso!');
    }

    public function destroy(string $tipo, int $id): RedirectResponse
    {
        $config = $this->configuracao($tipo);

        $item = $config['model']::findOrFail($id);

        if (
            $tipo === 'personagens'
            && in_array($item->nome, $this->personagensOriginais(), true)
        ) {
            return back()->with(
                'error',
                'Este personagem possui uma página personalizada e está temporariamente protegido.'
            );
        }

        DB::transaction(function () use ($item) {

            $item->comentarios()->delete();

            if ($item instanceof Personagem || $item instanceof Jogo) {
                $item->favorites()->delete();
            }

            $item->delete();
        });

        return redirect()
            ->route('admin.conteudo.index', $tipo)
            ->with('success', 'Conteúdo excluído com sucesso!');
    }
}
