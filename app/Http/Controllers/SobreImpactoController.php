<?php

namespace App\Http\Controllers;

use App\Models\SobreImpacto;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

use Illuminate\Support\Facades\DB;

use Illuminate\Validation\ValidationException;

class SobreImpactoController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | LISTAR IMPACTOS
    |--------------------------------------------------------------------------
    */

    public function index(): JsonResponse
    {
        $impactos = SobreImpacto::orderBy('ordem')
            ->orderBy('id')
            ->get();

        return response()->json($impactos);
    }

    /*
    |--------------------------------------------------------------------------
    | BUSCAR IMPACTO
    |--------------------------------------------------------------------------
    */

    public function show(
        SobreImpacto $impacto
    ): JsonResponse
    {
        return response()->json($impacto);
    }

    /*
    |--------------------------------------------------------------------------
    | CADASTRAR IMPACTO
    |--------------------------------------------------------------------------
    */

    public function store(
        Request $request
    ): JsonResponse
    {
        $dados = $this->validar($request);

        $impacto = DB::transaction(function () use ($dados) {

            $proximaOrdem = (
                    SobreImpacto::max('ordem') ?? 0
                ) + 1;

            return SobreImpacto::create([

                ...$dados,

                'ordem' => $proximaOrdem,

            ]);

        });

        return response()->json([

            'message' => 'Impacto cadastrado com sucesso.',

            'data' => $impacto,

        ], 201);
    }

    /*
    |--------------------------------------------------------------------------
    | ATUALIZAR IMPACTO
    |--------------------------------------------------------------------------
    */

    public function update(
        Request $request,
        SobreImpacto $impacto
    ): JsonResponse
    {
        $dados = $this->validar($request);

        $impacto->update($dados);

        return response()->json([

            'message' => 'Impacto atualizado com sucesso.',

            'data' => $impacto->fresh(),

        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | EXCLUIR IMPACTO
    |--------------------------------------------------------------------------
    */

    public function destroy(
        SobreImpacto $impacto
    ): JsonResponse
    {
        DB::transaction(function () use ($impacto) {

            $impacto->delete();

            $impactos = SobreImpacto::orderBy('ordem')
                ->orderBy('id')
                ->get();

            foreach ($impactos as $index => $item) {

                $item->update([

                    'ordem' => $index + 1,

                ]);

            }

        });

        return response()->json([

            'message' => 'Impacto excluído com sucesso.',

        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | REORDENAR IMPACTOS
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

                'exists:sobre_impactos,id',

            ],

            'itens.*.ordem' => [

                'required',

                'integer',

                'distinct',

                'min:1',

            ],

        ]);

        DB::transaction(function () use ($dados) {

            $total = SobreImpacto::count();

            if (count($dados['itens']) !== $total) {

                throw ValidationException::withMessages([

                    'itens' => [
                        'Informe todos os indicadores de impacto.',
                    ],

                ]);

            }

            $ordens = array_map(

                'intval',

                array_column(
                    $dados['itens'],
                    'ordem'
                )

            );

            sort($ordens);

            if ($ordens !== range(1, $total)) {

                throw ValidationException::withMessages([

                    'itens' => [
                        'A ordem dos indicadores deve ser sequencial.',
                    ],

                ]);

            }

            foreach ($dados['itens'] as $item) {

                SobreImpacto::where('id', $item['id'])
                    ->update([

                        'ordem' => $item['ordem'],

                    ]);

            }

        });

        return response()->json([

            'message' => 'Ordem atualizada com sucesso.',

            'data' => SobreImpacto::orderBy('ordem')->get(),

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
        return $request->validate([

            'valor' => [

                'required',

                'numeric',

                'min:0',

                'max:9999999999.99',

                'decimal:0,2',

            ],

            'prefixo' => [

                'nullable',

                'string',

                'max:5',

            ],

            'sufixo_pt' => [

                'nullable',

                'string',

                'max:20',

            ],

            'sufixo_en' => [

                'nullable',

                'string',

                'max:20',

            ],

            'casas_decimais' => [

                'required',

                'integer',

                'min:0',

                'max:2',

            ],

            'texto_pt' => [

                'required',

                'string',

                'max:200',

            ],

            'texto_en' => [

                'nullable',

                'string',

                'max:200',

            ],

        ]);
    }
}
