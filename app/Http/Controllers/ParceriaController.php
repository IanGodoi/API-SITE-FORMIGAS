<?php

namespace App\Http\Controllers;

use App\Models\Parceria;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\UploadedFile;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

use Illuminate\Validation\ValidationException;

use RuntimeException;
use Throwable;

class ParceriaController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | LISTAR PARCERIAS
    |--------------------------------------------------------------------------
    */

    public function index(): JsonResponse
    {
        $parcerias = Parceria::orderBy('ordem')
            ->orderBy('id')
            ->get();

        return response()->json($parcerias);
    }


    /*
    |--------------------------------------------------------------------------
    | BUSCAR PARCERIA
    |--------------------------------------------------------------------------
    */

    public function show(
        Parceria $parceria
    ): JsonResponse
    {
        return response()->json($parceria);
    }


    /*
    |--------------------------------------------------------------------------
    | CADASTRAR PARCERIA
    |--------------------------------------------------------------------------
    */

    public function store(
        Request $request
    ): JsonResponse
    {
        $dados = $this->validar($request, true);

        unset($dados['imagem']);

        /*
         * Salvar o logotipo.
         */

        $imagem = $this->salvarImagem(
            $request->file('imagem')
        );

        try {

            $parceria = DB::transaction(function () use ($dados, $imagem) {

                $proximaOrdem = (
                        Parceria::max('ordem') ?? 0
                    ) + 1;

                return Parceria::create([

                    ...$dados,

                    'imagem' => $imagem,

                    'ordem' => $proximaOrdem,

                ]);

            });

        } catch (Throwable $e) {

            /*
             * Remove a imagem caso o cadastro
             * no banco de dados falhe.
             */

            $this->excluirImagem($imagem);

            throw $e;

        }

        return response()->json([

            'message' => 'Parceria cadastrada com sucesso.',

            'data' => $parceria,

        ], 201);
    }


    /*
    |--------------------------------------------------------------------------
    | ATUALIZAR PARCERIA
    |--------------------------------------------------------------------------
    */

    public function update(
        Request $request,
        Parceria $parceria
    ): JsonResponse
    {
        $dados = $this->validar($request, false);

        unset($dados['imagem']);

        $imagemAnterior = $parceria->imagem;

        $novaImagem = null;

        /*
         * Substituir a imagem somente quando
         * um novo arquivo for enviado.
         */

        if ($request->hasFile('imagem')) {

            $novaImagem = $this->salvarImagem(
                $request->file('imagem')
            );

            $dados['imagem'] = $novaImagem;

        }

        try {

            DB::transaction(function () use ($parceria, $dados) {

                $parceria->update($dados);

            });

        } catch (Throwable $e) {

            if ($novaImagem !== null) {

                $this->excluirImagem($novaImagem);

            }

            throw $e;

        }

        /*
         * Remove a imagem anterior somente
         * após atualizar o banco com sucesso.
         */

        if ($novaImagem !== null) {

            $this->excluirImagem($imagemAnterior);

        }

        return response()->json([

            'message' => 'Parceria atualizada com sucesso.',

            'data' => $parceria->fresh(),

        ]);
    }


    /*
    |--------------------------------------------------------------------------
    | EXCLUIR PARCERIA
    |--------------------------------------------------------------------------
    */

    public function destroy(
        Parceria $parceria
    ): JsonResponse
    {
        $imagem = $parceria->imagem;

        DB::transaction(function () use ($parceria) {

            $parceria->delete();

            /*
             * Reorganizar os registros restantes.
             */

            $parcerias = Parceria::orderBy('ordem')
                ->orderBy('id')
                ->get();

            foreach ($parcerias as $index => $item) {

                $item->update([

                    'ordem' => $index + 1,

                ]);

            }

        });

        /*
         * Excluir o arquivo físico após
         * a remoção do registro.
         */

        $this->excluirImagem($imagem);

        return response()->json([

            'message' => 'Parceria excluída com sucesso.',

        ]);
    }


    /*
    |--------------------------------------------------------------------------
    | REORDENAR PARCERIAS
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
                'exists:parcerias,id',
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

            $idsBanco = Parceria::pluck('id')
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
                        'Informe todas as parcerias cadastradas.',
                    ],

                ]);

            }

            /*
             * Verificar se a ordem é sequencial.
             */

            $ordens = array_map(

                'intval',

                array_column($dados['itens'], 'ordem')

            );

            sort($ordens);

            if ($ordens !== range(1, count($idsBanco))) {

                throw ValidationException::withMessages([

                    'itens' => [
                        'A ordem das parcerias deve ser sequencial.',
                    ],

                ]);

            }

            foreach ($dados['itens'] as $item) {

                Parceria::where('id', $item['id'])
                    ->update([

                        'ordem' => $item['ordem'],

                    ]);

            }

        });

        return response()->json([

            'message' => 'Ordem atualizada com sucesso.',

            'data' => Parceria::orderBy('ordem')
                ->orderBy('id')
                ->get(),

        ]);
    }


    /*
    |--------------------------------------------------------------------------
    | SALVAR IMAGEM
    |--------------------------------------------------------------------------
    */

    private function salvarImagem(
        UploadedFile $arquivo
    ): string
    {
        $caminho = $arquivo->store(

            'parcerias',

            'public'

        );

        if ($caminho === false) {

            throw new RuntimeException(
                'Não foi possível armazenar o logotipo.'
            );

        }

        return '/storage/' . $caminho;
    }


    /*
    |--------------------------------------------------------------------------
    | EXCLUIR IMAGEM
    |--------------------------------------------------------------------------
    */

    private function excluirImagem(
        ?string $imagem
    ): void
    {
        if (!$imagem) {

            return;

        }

        /*
         * Garante que somente arquivos da
         * pasta de parcerias sejam excluídos.
         */

        if (!str_starts_with(
            $imagem,
            '/storage/parcerias/'
        )) {

            return;

        }

        /*
         * Preserva imagens utilizadas por
         * outros registros.
         */

        if (Parceria::where('imagem', $imagem)->exists()) {

            return;

        }

        $caminho = substr(

            $imagem,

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

            'nome' => [
                'required',
                'string',
                'max:200',
            ],

            'imagem' => [

                $novo ? 'required' : 'nullable',

                'image',

                'mimes:jpg,jpeg,png,webp',

                'max:5120',

            ],

        ]);
    }
}
