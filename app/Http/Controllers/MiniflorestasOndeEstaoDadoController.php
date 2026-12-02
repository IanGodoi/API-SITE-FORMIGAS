<?php

namespace App\Http\Controllers;

use App\Models\MiniflorestasOndeEstaoDado;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

use Illuminate\Support\Facades\DB;

use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class MiniflorestasOndeEstaoDadoController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | GRUPOS DISPONÍVEIS
    |--------------------------------------------------------------------------
    */

    private const GRUPOS = [

        'sao_paulo',

        'grande_sp_interior',

    ];

    /*
    |--------------------------------------------------------------------------
    | LISTAR DADOS
    |--------------------------------------------------------------------------
    */

    public function index(): JsonResponse
    {
        $dados = MiniflorestasOndeEstaoDado::orderBy('grupo')
            ->orderBy('ordem')
            ->orderBy('id')
            ->get();

        return response()->json($dados);
    }

    /*
    |--------------------------------------------------------------------------
    | BUSCAR REGISTRO
    |--------------------------------------------------------------------------
    */

    public function show(
        MiniflorestasOndeEstaoDado $dado
    ): JsonResponse
    {
        return response()->json($dado);
    }

    /*
    |--------------------------------------------------------------------------
    | CADASTRAR REGISTRO
    |--------------------------------------------------------------------------
    */

    public function store(
        Request $request
    ): JsonResponse
    {
        $dados = $this->validar($request);

        $registro = DB::transaction(function () use ($dados) {

            $proximaOrdem = (

                    MiniflorestasOndeEstaoDado::where(
                        'grupo',
                        $dados['grupo']
                    )->max('ordem') ?? 0

                ) + 1;

            return MiniflorestasOndeEstaoDado::create([

                ...$dados,

                'ordem' => $proximaOrdem,

            ]);

        });

        return response()->json([

            'message' => 'Registro cadastrado com sucesso.',

            'data' => $registro,

        ], 201);
    }

    /*
    |--------------------------------------------------------------------------
    | ATUALIZAR REGISTRO
    |--------------------------------------------------------------------------
    */

    public function update(
        Request $request,
        MiniflorestasOndeEstaoDado $dado
    ): JsonResponse
    {
        $dados = $this->validar($request);

        DB::transaction(function () use ($dados, $dado) {

            $grupoAnterior = $dado->grupo;

            $novoGrupo = $dados['grupo'];

            /*
             * Caso o registro seja transferido
             * para outra coluna.
             */

            if ($grupoAnterior !== $novoGrupo) {

                $dados['ordem'] = (

                        MiniflorestasOndeEstaoDado::where(
                            'grupo',
                            $novoGrupo
                        )->max('ordem') ?? 0

                    ) + 1;

            }

            $dado->update($dados);

            /*
             * Reorganiza o grupo de origem
             * caso tenha ocorrido transferência.
             */

            if ($grupoAnterior !== $novoGrupo) {

                $this->reorganizarGrupo($grupoAnterior);

            }

        });

        return response()->json([

            'message' => 'Registro atualizado com sucesso.',

            'data' => $dado->fresh(),

        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | EXCLUIR REGISTRO
    |--------------------------------------------------------------------------
    */

    public function destroy(
        MiniflorestasOndeEstaoDado $dado
    ): JsonResponse
    {
        DB::transaction(function () use ($dado) {

            $grupo = $dado->grupo;

            $dado->delete();

            $this->reorganizarGrupo($grupo);

        });

        return response()->json([

            'message' => 'Registro excluído com sucesso.',

        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | REORDENAR REGISTROS
    |--------------------------------------------------------------------------
    */

    public function ordenar(
        Request $request
    ): JsonResponse
    {
        $dados = $request->validate([

            'grupo' => [

                'required',

                Rule::in(self::GRUPOS),

            ],

            'itens' => [

                'required',

                'array',

                'min:1',

            ],

            'itens.*.id' => [

                'required',

                'integer',

                'distinct',

                Rule::exists(
                    'miniflorestas_onde_estao_dados',
                    'id'
                )->where(
                    'grupo',
                    $request->input('grupo')
                ),

            ],

            'itens.*.ordem' => [

                'required',

                'integer',

                'distinct',

                'min:1',

            ],

        ]);

        DB::transaction(function () use ($dados) {

            $grupo = $dados['grupo'];

            $total = MiniflorestasOndeEstaoDado::where(
                'grupo',
                $grupo
            )->count();

            /*
             * Verifica se todos os registros
             * do grupo foram enviados.
             */

            if (count($dados['itens']) !== $total) {

                throw ValidationException::withMessages([

                    'itens' => [

                        'Informe todos os registros do grupo.',

                    ],

                ]);

            }

            /*
             * Verifica se a ordem é sequencial.
             */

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

                        'A ordem dos registros deve ser sequencial.',

                    ],

                ]);

            }

            /*
             * Atualiza a ordem dos registros.
             */

            foreach ($dados['itens'] as $item) {

                MiniflorestasOndeEstaoDado::where(
                    'grupo',
                    $grupo
                )
                    ->where('id', $item['id'])
                    ->update([

                        'ordem' => $item['ordem'],

                    ]);

            }

        });

        return response()->json([

            'message' => 'Ordem atualizada com sucesso.',

            'data' => MiniflorestasOndeEstaoDado::orderBy('grupo')
                ->orderBy('ordem')
                ->orderBy('id')
                ->get(),

        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | CALCULAR TOTAIS
    |--------------------------------------------------------------------------
    */

    public function totais(): JsonResponse
    {
        $totais = MiniflorestasOndeEstaoDado::selectRaw(
            'grupo, SUM(quantidade) as total'
        )
            ->groupBy('grupo')
            ->pluck('total', 'grupo');

        $saoPaulo = (int) (
            $totais['sao_paulo'] ?? 0
        );

        $interior = (int) (
            $totais['grande_sp_interior'] ?? 0
        );

        return response()->json([

            'total' => $saoPaulo + $interior,

            'sao_paulo' => $saoPaulo,

            'grande_sp_interior' => $interior,

        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | REORGANIZAR GRUPO
    |--------------------------------------------------------------------------
    */

    private function reorganizarGrupo(
        string $grupo
    ): void
    {
        $registros = MiniflorestasOndeEstaoDado::where(
            'grupo',
            $grupo
        )
            ->orderBy('ordem')
            ->orderBy('id')
            ->get();

        foreach ($registros as $index => $registro) {

            $registro->update([

                'ordem' => $index + 1,

            ]);

        }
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

            'grupo' => [

                'required',

                Rule::in(self::GRUPOS),

            ],

            'quantidade' => [

                'required',

                'integer',

                'min:0',

                'max:4294967295',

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
