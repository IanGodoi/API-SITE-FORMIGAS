<?php

namespace App\Http\Controllers;

use App\Models\HomeImpacto;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class HomeImpactoController extends Controller
{
    /**
     * Lista todos os indicadores de impacto.
     */
    public function index(): JsonResponse
    {
        $impactos = HomeImpacto::query()
            ->orderBy('ordem')
            ->get();

        return response()->json($impactos);
    }

    /**
     * Retorna um indicador específico.
     */
    public function show(
        HomeImpacto $impacto
    ): JsonResponse
    {
        return response()->json($impacto);
    }

    /**
     * Atualiza um indicador de impacto.
     */
    public function update(
        Request $request,
        HomeImpacto $impacto
    ): JsonResponse
    {
        $dados = $request->validate(
            [
                'valor' => [
                    'required',
                    'numeric',
                    'decimal:0,2',
                    'min:0',
                    'max:9999999999.99',
                ],

                'prefixo' => [
                    'nullable',
                    'string',
                    'max:5',
                ],

                'sufixo_pt' => [
                    'nullable',
                    'string',
                    'max:10',
                ],

                'sufixo_en' => [
                    'nullable',
                    'string',
                    'max:10',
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
                    'max:100',
                ],

                'texto_en' => [
                    'nullable',
                    'string',
                    'max:100',
                ],
            ],
            [
                'valor.required' =>
                    'O valor é obrigatório.',

                'valor.numeric' =>
                    'Informe um valor numérico válido.',

                'valor.decimal' =>
                    'O valor deve ter no máximo duas casas decimais.',

                'valor.min' =>
                    'O valor não pode ser negativo.',

                'valor.max' =>
                    'O valor informado é muito grande.',

                'prefixo.max' =>
                    'O prefixo deve ter no máximo 5 caracteres.',

                'sufixo_pt.max' =>
                    'O sufixo deve ter no máximo 10 caracteres.',

                'sufixo_en.max' =>
                    'O sufixo deve ter no máximo 10 caracteres.',

                'casas_decimais.required' =>
                    'Informe a quantidade de casas decimais.',

                'casas_decimais.min' =>
                    'O mínimo é zero casas decimais.',

                'casas_decimais.max' =>
                    'O máximo é duas casas decimais.',

                'texto_pt.required' =>
                    'O texto em português é obrigatório.',

                'texto_pt.max' =>
                    'O texto em português deve ter no máximo 100 caracteres.',

                'texto_en.max' =>
                    'O texto em inglês deve ter no máximo 100 caracteres.',
            ]
        );

        $impacto->update($dados);

        return response()->json([
            'message' => 'Indicador atualizado com sucesso.',
            'data' => $impacto->fresh(),
        ]);
    }
}
