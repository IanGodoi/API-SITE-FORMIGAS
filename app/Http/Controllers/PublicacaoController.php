<?php

namespace App\Http\Controllers;

use App\Models\Publicacao;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PublicacaoController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | LISTAR PUBLICAÇÕES
    |--------------------------------------------------------------------------
    */

    public function index(): JsonResponse
    {
        $publicacoes = Publicacao::orderBy('ordem')
            ->orderBy('id')
            ->get();

        return response()->json($publicacoes);
    }

    /*
    |--------------------------------------------------------------------------
    | BUSCAR PUBLICAÇÃO
    |--------------------------------------------------------------------------
    */

    public function show(
        Publicacao $publicacao
    ): JsonResponse
    {
        return response()->json($publicacao);
    }

    /*
    |--------------------------------------------------------------------------
    | CADASTRAR PUBLICAÇÃO
    |--------------------------------------------------------------------------
    */

    public function store(
        Request $request
    ): JsonResponse
    {
        $dados = $this->validar($request);

        $publicacao = DB::transaction(function () use ($dados) {

            $proximaOrdem = (
                    Publicacao::max('ordem') ?? 0
                ) + 1;

            return Publicacao::create([

                ...$dados,

                'ordem' => $proximaOrdem,

            ]);

        });

        return response()->json([

            'message' => 'Publicação cadastrada com sucesso.',

            'data' => $publicacao,

        ], 201);
    }

    /*
    |--------------------------------------------------------------------------
    | ATUALIZAR PUBLICAÇÃO
    |--------------------------------------------------------------------------
    */

    public function update(
        Request $request,
        Publicacao $publicacao
    ): JsonResponse
    {
        $dados = $this->validar($request);

        $publicacao->update($dados);

        return response()->json([

            'message' => 'Publicação atualizada com sucesso.',

            'data' => $publicacao->fresh(),

        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | EXCLUIR PUBLICAÇÃO
    |--------------------------------------------------------------------------
    */

    public function destroy(
        Publicacao $publicacao
    ): JsonResponse
    {
        DB::transaction(function () use ($publicacao) {

            $publicacao->delete();

            $publicacoes = Publicacao::orderBy('ordem')
                ->orderBy('id')
                ->get();

            foreach ($publicacoes as $index => $item) {

                $item->update([

                    'ordem' => $index + 1,

                ]);

            }

        });

        return response()->json([

            'message' => 'Publicação excluída com sucesso.',

        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | REORDENAR PUBLICAÇÕES
    |--------------------------------------------------------------------------
    */

    public function ordenar(
        Request $request
    ): JsonResponse
    {
        $dados = $request->validate([

            'itens' => [
                'required',
                'array',
                'min:1',
            ],

            'itens.*.id' => [
                'required',
                'integer',
                'distinct',
                'exists:publicacoes,id',
            ],

            'itens.*.ordem' => [
                'required',
                'integer',
                'distinct',
                'min:1',
            ],

        ]);

        DB::transaction(function () use ($dados) {

            $idsBanco = Publicacao::pluck('id')
                ->map(fn ($id) => (int) $id)
                ->all();

            $idsEnviados = array_map(
                'intval',
                array_column($dados['itens'], 'id')
            );

            sort($idsBanco);

            sort($idsEnviados);

            if ($idsBanco !== $idsEnviados) {

                throw ValidationException::withMessages([

                    'itens' => [
                        'Informe todas as publicações cadastradas.',
                    ],

                ]);

            }

            $ordens = array_map(
                'intval',
                array_column($dados['itens'], 'ordem')
            );

            sort($ordens);

            if ($ordens !== range(1, count($idsBanco))) {

                throw ValidationException::withMessages([

                    'itens' => [
                        'A ordem das publicações deve ser sequencial.',
                    ],

                ]);

            }

            foreach ($dados['itens'] as $item) {

                Publicacao::where('id', $item['id'])
                    ->update([

                        'ordem' => $item['ordem'],

                    ]);

            }

        });

        return response()->json([

            'message' => 'Ordem atualizada com sucesso.',

            'data' => Publicacao::orderBy('ordem')
                ->orderBy('id')
                ->get(),

        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | VALIDAR DADOS
    |--------------------------------------------------------------------------
    */

    private function validar(
        Request $request
    ): array
    {
        $dados = $request->validate([

            'titulo_pt' => [
                'required',
                'string',
                'max:300',
            ],

            'titulo_en' => [
                'nullable',
                'string',
                'max:300',
            ],

            'descricao_pt' => [
                'required',
                'string',
                'max:2000',
            ],

            'descricao_en' => [
                'nullable',
                'string',
                'max:2000',
            ],

            'href_pt' => [
                'nullable',
                'url:http,https',
                'max:2048',
            ],

            'href_en' => [
                'nullable',
                'url:http,https',
                'max:2048',
            ],

            'disponivel' => [
                'required',
                'boolean',
            ],

        ]);

        $dados['disponivel'] =
            $request->boolean('disponivel');

        return $dados;
    }
}
