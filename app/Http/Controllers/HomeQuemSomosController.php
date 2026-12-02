<?php

namespace App\Http\Controllers;

use App\Models\HomeQuemSomos;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class HomeQuemSomosController extends Controller
{
    /**
     * Retorna o conteúdo da seção Quem Somos.
     */
    public function show(): JsonResponse
    {
        $conteudo = HomeQuemSomos::findOrFail(1);

        return response()->json($conteudo);
    }

    /**
     * Atualiza o conteúdo da seção Quem Somos.
     */
    public function update(Request $request): JsonResponse
    {
        $dados = $request->validate(
            [
                'texto_pt' => [
                    'required',
                    'string',
                    'max:400',
                ],

                'texto_en' => [
                    'nullable',
                    'string',
                    'max:400',
                ],
            ],
            [
                'texto_pt.required' => 'O texto em português é obrigatório.',

                'texto_pt.max' => 'O texto em português deve ter no máximo 400 caracteres.',

                'texto_en.max' => 'O texto em inglês deve ter no máximo 400 caracteres.',
            ]
        );

        $conteudo = HomeQuemSomos::findOrFail(1);

        $conteudo->update($dados);

        return response()->json([
            'message' => 'Conteúdo atualizado com sucesso.',
            'data' => $conteudo->fresh(),
        ]);
    }
}
