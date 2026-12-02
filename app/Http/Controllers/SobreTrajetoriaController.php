<?php

namespace App\Http\Controllers;

use App\Models\SobreTrajetoria;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SobreTrajetoriaController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | LISTAR EVENTOS
    |--------------------------------------------------------------------------
    */

    public function index(): JsonResponse
    {
        $eventos = SobreTrajetoria::orderBy('ordem')
            ->orderBy('id')
            ->get();

        return response()->json($eventos);
    }

    /*
    |--------------------------------------------------------------------------
    | BUSCAR EVENTO
    |--------------------------------------------------------------------------
    */

    public function show(
        SobreTrajetoria $evento
    ): JsonResponse
    {
        return response()->json($evento);
    }

    /*
    |--------------------------------------------------------------------------
    | CADASTRAR EVENTO
    |--------------------------------------------------------------------------
    */

    public function store(
        Request $request
    ): JsonResponse
    {
        $dados = $this->validar($request);

        $evento = DB::transaction(function () use ($dados) {

            $proximaOrdem = (
                    SobreTrajetoria::max('ordem') ?? 0
                ) + 1;

            return SobreTrajetoria::create([

                'ano' => $dados['ano'],

                'texto_pt' => $dados['texto_pt'],

                'texto_en' => $dados['texto_en'] ?? null,

                'ordem' => $proximaOrdem,

            ]);

        });

        return response()->json([

            'message' => 'Evento cadastrado com sucesso.',

            'data' => $evento,

        ], 201);
    }

    /*
    |--------------------------------------------------------------------------
    | ATUALIZAR EVENTO
    |--------------------------------------------------------------------------
    */

    public function update(
        Request $request,
        SobreTrajetoria $evento
    ): JsonResponse
    {
        $dados = $this->validar($request);

        $evento->update($dados);

        return response()->json([

            'message' => 'Evento atualizado com sucesso.',

            'data' => $evento->fresh(),

        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | EXCLUIR EVENTO
    |--------------------------------------------------------------------------
    */

    public function destroy(
        SobreTrajetoria $evento
    ): JsonResponse
    {
        DB::transaction(function () use ($evento) {

            $evento->delete();

            $eventos = SobreTrajetoria::orderBy('ordem')
                ->orderBy('id')
                ->get();

            foreach ($eventos as $index => $item) {

                $item->update([
                    'ordem' => $index + 1,
                ]);

            }

        });

        return response()->json([

            'message' => 'Evento excluído com sucesso.',

        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | REORDENAR EVENTOS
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
                'exists:sobre_trajetoria,id',
            ],

            'itens.*.ordem' => [
                'required',
                'integer',
                'distinct',
                'min:1',
            ],

        ]);

        DB::transaction(function () use ($dados) {

            $total = SobreTrajetoria::count();

            if (count($dados['itens']) !== $total) {

                throw ValidationException::withMessages([

                    'itens' => [
                        'Informe todos os eventos da trajetória.',
                    ],

                ]);

            }

            $ordens = array_map(
                'intval',
                array_column($dados['itens'], 'ordem')
            );

            sort($ordens);

            if ($ordens !== range(1, $total)) {

                throw ValidationException::withMessages([

                    'itens' => [
                        'A ordem dos eventos deve ser sequencial.',
                    ],

                ]);

            }

            foreach ($dados['itens'] as $item) {

                SobreTrajetoria::where('id', $item['id'])
                    ->update([

                        'ordem' => $item['ordem'],

                    ]);

            }

        });

        return response()->json([

            'message' => 'Ordem atualizada com sucesso.',

            'data' => SobreTrajetoria::orderBy('ordem')->get(),

        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | VALIDAÇÃO DOS CAMPOS
    |--------------------------------------------------------------------------
    */

    private function validar(Request $request): array
    {
        return $request->validate([

            'ano' => [
                'required',
                'integer',
                'min:1900',
                'max:2100',
            ],

            'texto_pt' => [
                'required',
                'string',
                'max:1500',
            ],

            'texto_en' => [
                'nullable',
                'string',
                'max:1500',
            ],

        ]);
    }
}
