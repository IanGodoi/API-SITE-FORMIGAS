<?php

namespace App\Http\Controllers;

use App\Models\Imprensa;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\UploadedFile;
use RuntimeException;
use Throwable;

class ImprensaController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | LISTAR MATÉRIAS
    |--------------------------------------------------------------------------
    */

    public function index(): JsonResponse
    {
        $materias = Imprensa::orderBy('ordem')
            ->orderBy('id')
            ->get();

        return response()->json($materias);
    }

    /*
    |--------------------------------------------------------------------------
    | BUSCAR MATÉRIA
    |--------------------------------------------------------------------------
    */

    public function show(
        Imprensa $materia
    ): JsonResponse
    {
        return response()->json($materia);
    }

    /*
    |--------------------------------------------------------------------------
    | CADASTRAR MATÉRIA
    |--------------------------------------------------------------------------
    */

    public function store(
        Request $request
    ): JsonResponse
    {
        $dados = $this->validar($request, true);

        unset($dados['logo']);

        /*
         * Armazena a imagem enviada.
         */

        $logo = $this->salvarLogo(
            $request->file('logo')
        );

        try {

            $materia = DB::transaction(function () use ($dados, $logo) {

                $proximaOrdem = (
                        Imprensa::max('ordem') ?? 0
                    ) + 1;

                return Imprensa::create([

                    ...$dados,

                    'logo' => $logo,

                    'ordem' => $proximaOrdem,

                ]);

            });

        } catch (Throwable $e) {

            /*
             * Remove a imagem caso o cadastro
             * no banco não seja concluído.
             */

            $this->excluirLogo($logo);

            throw $e;

        }

        return response()->json([

            'message' => 'Matéria cadastrada com sucesso.',

            'data' => $materia,

        ], 201);
    }

    /*
    |--------------------------------------------------------------------------
    | ATUALIZAR MATÉRIA
    |--------------------------------------------------------------------------
    */

    public function update(
        Request $request,
        Imprensa $materia
    ): JsonResponse
    {
        $dados = $this->validar($request, false);

        unset($dados['logo']);

        $logoAnterior = $materia->logo;

        $novoLogo = null;

        /*
         * Somente substitui a imagem se
         * um novo arquivo for enviado.
         */

        if ($request->hasFile('logo')) {

            $novoLogo = $this->salvarLogo(
                $request->file('logo')
            );

            $dados['logo'] = $novoLogo;

        }

        try {

            DB::transaction(function () use ($materia, $dados) {

                $materia->update($dados);

            });

        } catch (Throwable $e) {

            if ($novoLogo !== null) {

                $this->excluirLogo($novoLogo);

            }

            throw $e;

        }

        /*
         * Exclui a imagem anterior somente
         * após a atualização do banco.
         */

        if ($novoLogo !== null) {

            $this->excluirLogo($logoAnterior);

        }

        return response()->json([

            'message' => 'Matéria atualizada com sucesso.',

            'data' => $materia->fresh(),

        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | EXCLUIR MATÉRIA
    |--------------------------------------------------------------------------
    */

    public function destroy(
        Imprensa $materia
    ): JsonResponse
    {
        $logo = $materia->logo;

        DB::transaction(function () use ($materia) {

            $materia->delete();

            $materias = Imprensa::orderBy('ordem')
                ->orderBy('id')
                ->get();

            foreach ($materias as $index => $item) {

                $item->update([

                    'ordem' => $index + 1,

                ]);

            }

        });

        /*
         * Exclui a imagem após remover
         * o registro do banco.
         */

        $this->excluirLogo($logo);

        return response()->json([

            'message' => 'Matéria excluída com sucesso.',

        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | REORDENAR MATÉRIAS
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
                'exists:imprensa,id',
            ],

            'itens.*.ordem' => [
                'required',
                'integer',
                'distinct',
                'min:1',
            ],

        ]);

        DB::transaction(function () use ($dados) {

            $idsBanco = Imprensa::pluck('id')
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
                        'Informe todas as matérias cadastradas.',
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
                        'A ordem das matérias deve ser sequencial.',
                    ],

                ]);

            }

            foreach ($dados['itens'] as $item) {

                Imprensa::where('id', $item['id'])
                    ->update([

                        'ordem' => $item['ordem'],

                    ]);

            }

        });

        return response()->json([

            'message' => 'Ordem atualizada com sucesso.',

            'data' => Imprensa::orderBy('ordem')
                ->orderBy('id')
                ->get(),

        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | SALVAR IMAGEM
    |--------------------------------------------------------------------------
    */

    private function salvarLogo(
        UploadedFile $arquivo
    ): string
    {
        $caminho = $arquivo->store(
            'imprensa',
            'public'
        );

        if ($caminho === false) {

            throw new RuntimeException(
                'Não foi possível armazenar a imagem.'
            );

        }

        return '/storage/' . $caminho;
    }

    /*
    |--------------------------------------------------------------------------
    | EXCLUIR IMAGEM
    |--------------------------------------------------------------------------
    */

    private function excluirLogo(
        ?string $logo
    ): void
    {
        if (!$logo) {

            return;

        }

        /*
         * Protege as imagens originais do Next.js
         * e arquivos que não pertencem à imprensa.
         */

        if (!str_starts_with(
            $logo,
            '/storage/imprensa/'
        )) {

            return;

        }

        /*
         * Verifica se outra matéria ainda
         * utiliza a mesma imagem.
         */

        if (Imprensa::where('logo', $logo)->exists()) {

            return;

        }

        $caminho = substr(
            $logo,
            strlen('/storage/')
        );

        try {

            if (!Storage::disk('public')->delete($caminho)) {

                report(new RuntimeException(
                    'Não foi possível excluir a imagem: ' . $caminho
                ));

            }

        } catch (Throwable $e) {

            report($e);

        }
    }

    /*
    |--------------------------------------------------------------------------
    | VALIDAR DADOS
    |--------------------------------------------------------------------------
    */

    private function validar(
        Request $request,
        bool $novo
    ): array
    {
        return $request->validate([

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

            'alt_pt' => [
                'required',
                'string',
                'max:200',
            ],

            'alt_en' => [
                'nullable',
                'string',
                'max:200',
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

            'logo' => [

                $novo ? 'required' : 'nullable',

                'image',

                'mimes:jpg,jpeg,png,webp',

                'max:5120',

            ],

        ]);
    }
}
