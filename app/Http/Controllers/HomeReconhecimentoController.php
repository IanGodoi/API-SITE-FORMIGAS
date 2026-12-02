<?php

namespace App\Http\Controllers;

use App\Models\HomeReconhecimento;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class HomeReconhecimentoController extends Controller
{
    /**
     * Lista todos os reconhecimentos.
     */
    public function index(): JsonResponse
    {
        $reconhecimentos = HomeReconhecimento::query()
            ->orderBy('ordem')
            ->orderBy('id')
            ->get();

        return response()->json($reconhecimentos);
    }

    /**
     * Retorna um reconhecimento específico.
     */
    public function show(
        HomeReconhecimento $reconhecimento
    ): JsonResponse
    {
        return response()->json($reconhecimento);
    }

    /**
     * Cadastra um reconhecimento.
     */
    public function store(Request $request): JsonResponse
    {
        $dados = $this->validar($request);

        if (!isset($dados['ordem'])) {
            $dados['ordem'] =
                HomeReconhecimento::max('ordem') + 1;
        }

        $reconhecimento = HomeReconhecimento::create($dados);

        return response()->json([
            'message' => 'Reconhecimento cadastrado com sucesso.',
            'data' => $reconhecimento,
        ], 201);
    }

    /**
     * Atualiza um reconhecimento.
     */
    public function update(
        Request $request,
        HomeReconhecimento $reconhecimento
    ): JsonResponse
    {
        $dados = $this->validar($request);

        $reconhecimento->update($dados);

        return response()->json([
            'message' => 'Reconhecimento atualizado com sucesso.',
            'data' => $reconhecimento->fresh(),
        ]);
    }

    /**
     * Exclui um reconhecimento.
     */
    public function destroy(
        HomeReconhecimento $reconhecimento
    ): JsonResponse
    {
        $reconhecimento->delete();

        return response()->json([
            'message' => 'Reconhecimento excluído com sucesso.',
        ]);
    }

    /**
     * Atualiza a ordem dos reconhecimentos.
     */
    public function ordenar(Request $request): JsonResponse
    {
        $dados = $request->validate([
            'ids' => [
                'required',
                'array',
                'min:1',
            ],

            'ids.*' => [
                'required',
                'integer',
                'distinct',
                'exists:home_reconhecimentos,id',
            ],
        ]);

        \Illuminate\Support\Facades\DB::transaction(
            function () use ($dados) {

                $ids = $dados['ids'];

                $todosIds = HomeReconhecimento::query()
                    ->lockForUpdate()
                    ->pluck('id')
                    ->all();

                if (
                    count($ids) !== count($todosIds) ||
                    array_diff($todosIds, $ids)
                ) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'ids' => 'Envie todos os reconhecimentos para realizar a ordenação.',
                    ]);
                }

                foreach ($ids as $index => $id) {
                    HomeReconhecimento::where('id', $id)
                        ->update([
                            'ordem' => $index + 1,
                        ]);
                }
            }
        );

        return response()->json([
            'message' => 'Ordem atualizada com sucesso.',
        ]);
    }

    /**
     * Validação dos dados.
     */
    private function validar(Request $request): array
    {
        return $request->validate(
            [
                'ano' => [
                    'required',
                    'integer',
                    'min:1900',
                    'max:2100',
                ],

                'texto_pt' => [
                    'required',
                    'string',
                    'max:120',
                ],

                'texto_en' => [
                    'nullable',
                    'string',
                    'max:120',
                ],

                'ordem' => [
                    'sometimes',
                    'integer',
                    'min:1',
                ],
            ],
            [
                'ano.required' => 'O ano é obrigatório.',
                'ano.integer' => 'Informe um ano válido.',
                'ano.min' => 'Informe um ano válido.',
                'ano.max' => 'Informe um ano válido.',

                'texto_pt.required' => 'O texto em português é obrigatório.',

                'texto_pt.max' => 'O texto em português deve ter no máximo 120 caracteres.',

                'texto_en.max' => 'O texto em inglês deve ter no máximo 120 caracteres.',
            ]
        );
    }
}
