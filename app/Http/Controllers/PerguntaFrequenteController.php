<?php

namespace App\Http\Controllers;

use App\Models\PerguntaFrequente;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PerguntaFrequenteController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | LISTAR PERGUNTAS FREQUENTES
    |--------------------------------------------------------------------------
    */

    public function index(): JsonResponse
    {
        $perguntas = PerguntaFrequente::orderBy('ordem')
            ->orderBy('id')
            ->get();

        return response()->json($perguntas);
    }


    /*
    |--------------------------------------------------------------------------
    | BUSCAR PERGUNTA
    |--------------------------------------------------------------------------
    */

    public function show(
        PerguntaFrequente $pergunta
    ): JsonResponse
    {
        return response()->json($pergunta);
    }


    /*
    |--------------------------------------------------------------------------
    | CADASTRAR PERGUNTA
    |--------------------------------------------------------------------------
    */

    public function store(
        Request $request
    ): JsonResponse
    {
        $dados = $this->validar($request);

        $pergunta = DB::transaction(function () use ($dados) {

            $proximaOrdem = (
                    PerguntaFrequente::max('ordem') ?? 0
                ) + 1;

            return PerguntaFrequente::create([

                ...$dados,

                'ordem' => $proximaOrdem,

            ]);

        });

        return response()->json([

            'message' => 'Pergunta cadastrada com sucesso.',

            'data' => $pergunta,

        ], 201);
    }


    /*
    |--------------------------------------------------------------------------
    | ATUALIZAR PERGUNTA
    |--------------------------------------------------------------------------
    */

    public function update(
        Request $request,
        PerguntaFrequente $pergunta
    ): JsonResponse
    {
        $dados = $this->validar($request);

        $pergunta->update($dados);

        return response()->json([

            'message' => 'Pergunta atualizada com sucesso.',

            'data' => $pergunta->fresh(),

        ]);
    }


    /*
    |--------------------------------------------------------------------------
    | EXCLUIR PERGUNTA
    |--------------------------------------------------------------------------
    */

    public function destroy(
        PerguntaFrequente $pergunta
    ): JsonResponse
    {
        DB::transaction(function () use ($pergunta) {

            $pergunta->delete();

            /*
             * Reorganizar os registros restantes.
             */

            $perguntas = PerguntaFrequente::orderBy('ordem')
                ->orderBy('id')
                ->get();

            foreach ($perguntas as $index => $item) {

                $item->update([

                    'ordem' => $index + 1,

                ]);

            }

        });

        return response()->json([

            'message' => 'Pergunta excluída com sucesso.',

        ]);
    }


    /*
    |--------------------------------------------------------------------------
    | REORDENAR PERGUNTAS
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
                'exists:perguntas_frequentes,id',
            ],

            'itens.*.ordem' => [
                'required',
                'integer',
                'distinct',
                'min:1',
            ],

        ]);

        DB::transaction(function () use ($dados) {

            /*
             * Verificar se todos os registros
             * foram enviados.
             */

            $idsBanco = PerguntaFrequente::pluck('id')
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
                        'Informe todas as perguntas cadastradas.',
                    ],

                ]);

            }


            /*
             * Validar a sequência da ordenação.
             */

            $ordens = array_map(

                'intval',

                array_column($dados['itens'], 'ordem')

            );

            sort($ordens);

            if ($ordens !== range(1, count($idsBanco))) {

                throw ValidationException::withMessages([

                    'itens' => [
                        'A ordem das perguntas deve ser sequencial.',
                    ],

                ]);

            }


            /*
             * Atualizar a ordem dos registros.
             */

            foreach ($dados['itens'] as $item) {

                PerguntaFrequente::where('id', $item['id'])
                    ->update([

                        'ordem' => $item['ordem'],

                    ]);

            }

        });

        return response()->json([

            'message' => 'Ordem atualizada com sucesso.',

            'data' => PerguntaFrequente::orderBy('ordem')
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
        return $request->validate([

            'pergunta_pt' => [
                'required',
                'string',
                'max:500',
            ],

            'pergunta_en' => [
                'nullable',
                'string',
                'max:500',
            ],

            'resposta_pt' => [
                'required',
                'string',
                'max:10000',
            ],

            'resposta_en' => [
                'nullable',
                'string',
                'max:10000',
            ],

        ]);
    }
}
