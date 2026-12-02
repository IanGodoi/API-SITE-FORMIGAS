<?php

namespace App\Http\Controllers;

use App\Models\MiniflorestaLocal;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class MiniflorestaLocalController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | LISTAR MINIFLORESTAS
    |--------------------------------------------------------------------------
    */

    public function index(): JsonResponse
    {
        $locais = MiniflorestaLocal::orderBy('ordem')
            ->orderBy('id')
            ->get();

        return response()->json($locais);
    }

    /*
    |--------------------------------------------------------------------------
    | PONTOS DO MAPA
    |--------------------------------------------------------------------------
    */

    public function mapa(): JsonResponse
    {
        $pontos = MiniflorestaLocal::where('exibir_no_mapa', true)
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->orderBy('ordem')
            ->orderBy('id')
            ->get()
            ->map(function ($local) {

                return [
                    'id' => $local->id,

                    'nome' => $local->nome_mapa
                        ?? $local->nome,

                    'latitude' => $local->latitude,

                    'longitude' => $local->longitude,

                    'offsetX' => $local->offset_x,

                    'offsetY' => $local->offset_y,
                ];

            });

        return response()->json($pontos);
    }

    /*
    |--------------------------------------------------------------------------
    | BUSCAR MINIFLORESTA
    |--------------------------------------------------------------------------
    */

    public function show(
        MiniflorestaLocal $local
    ): JsonResponse
    {
        return response()->json($local);
    }

    /*
    |--------------------------------------------------------------------------
    | CADASTRAR MINIFLORESTA
    |--------------------------------------------------------------------------
    */

    public function store(
        Request $request
    ): JsonResponse
    {
        $dados = $this->validar($request);

        $local = DB::transaction(function () use ($dados) {

            $proximaOrdem = (
                    MiniflorestaLocal::max('ordem') ?? 0
                ) + 1;

            $local = MiniflorestaLocal::create([

                ...$dados,

                'offset_x' => 0,

                'offset_y' => 0,

                'ordem' => $proximaOrdem,

            ]);

            /*
             * Calcula automaticamente os offsets.
             */

            if ($local->exibir_no_mapa) {

                $this->distribuirPontos(
                    $local->latitude,
                    $local->longitude
                );

            }

            return $local->fresh();

        });

        return response()->json([

            'message' => 'Minifloresta cadastrada com sucesso.',

            'data' => $local,

        ], 201);
    }

    /*
    |--------------------------------------------------------------------------
    | ATUALIZAR MINIFLORESTA
    |--------------------------------------------------------------------------
    */

    public function update(
        Request $request,
        MiniflorestaLocal $local
    ): JsonResponse
    {
        $dados = $this->validar($request);

        DB::transaction(function () use ($dados, $local) {

            $latitudeAnterior = $local->latitude;

            $longitudeAnterior = $local->longitude;

            $exibiaNoMapa = $local->exibir_no_mapa;

            /*
             * Verifica se a posição ou a
             * visibilidade foi alterada.
             */

            $mudouLocalizacao =

                $latitudeAnterior !== $dados['latitude'] ||

                $longitudeAnterior !== $dados['longitude'] ||

                $exibiaNoMapa !== $dados['exibir_no_mapa'];

            if ($mudouLocalizacao) {

                $dados['offset_x'] = 0;

                $dados['offset_y'] = 0;

            }

            $local->update($dados);

            if ($mudouLocalizacao) {

                /*
                 * Reorganiza os pontos que ficaram
                 * na coordenada anterior.
                 */

                if ($exibiaNoMapa) {

                    $this->distribuirPontos(
                        $latitudeAnterior,
                        $longitudeAnterior
                    );

                }

                /*
                 * Distribui os pontos da nova
                 * coordenada.
                 */

                if ($local->exibir_no_mapa) {

                    $this->distribuirPontos(
                        $local->latitude,
                        $local->longitude
                    );

                }

            }

        });

        return response()->json([

            'message' => 'Minifloresta atualizada com sucesso.',

            'data' => $local->fresh(),

        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | EXCLUIR MINIFLORESTA
    |--------------------------------------------------------------------------
    */

    public function destroy(
        MiniflorestaLocal $local
    ): JsonResponse
    {
        DB::transaction(function () use ($local) {

            $latitude = $local->latitude;

            $longitude = $local->longitude;

            $exibiaNoMapa = $local->exibir_no_mapa;

            $local->delete();

            /*
             * Reorganiza a numeração da lista.
             */

            $this->reorganizarLista();

            /*
             * Recalcula os offsets dos pontos
             * que permaneceram na coordenada.
             */

            if ($exibiaNoMapa) {

                $this->distribuirPontos(
                    $latitude,
                    $longitude
                );

            }

        });

        return response()->json([

            'message' => 'Minifloresta excluída com sucesso.',

        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | REORDENAR LISTA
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
                'exists:miniflorestas_locais,id',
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
             * Verifica se todos os registros
             * foram enviados.
             */

            $idsBanco = MiniflorestaLocal::pluck('id')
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
                        'Informe todos os locais cadastrados.',
                    ],

                ]);

            }

            /*
             * Verifica se a ordem é sequencial.
             */

            $ordens = array_map(
                'intval',
                array_column($dados['itens'], 'ordem')
            );

            sort($ordens);

            if ($ordens !== range(1, count($idsBanco))) {

                throw ValidationException::withMessages([

                    'itens' => [
                        'A ordem dos locais deve ser sequencial.',
                    ],

                ]);

            }

            foreach ($dados['itens'] as $item) {

                MiniflorestaLocal::where('id', $item['id'])
                    ->update([

                        'ordem' => $item['ordem'],

                    ]);

            }

        });

        return response()->json([

            'message' => 'Ordem atualizada com sucesso.',

            'data' => MiniflorestaLocal::orderBy('ordem')
                ->orderBy('id')
                ->get(),

        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | TOTAIS
    |--------------------------------------------------------------------------
    */

    public function totais(): JsonResponse
    {
        $total = MiniflorestaLocal::count();

        $noMapa = MiniflorestaLocal::where(
            'exibir_no_mapa',
            true
        )
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->count();

        return response()->json([

            'total' => $total,

            'no_mapa' => $noMapa,

            'somente_lista' => $total - $noMapa,

        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | DISTRIBUIR PONTOS AUTOMATICAMENTE
    |--------------------------------------------------------------------------
    */

    private function distribuirPontos(
        ?float $latitude,
        ?float $longitude
    ): void
    {
        if ($latitude === null || $longitude === null) {

            return;

        }

        /*
         * Busca os pontos que compartilham
         * a mesma coordenada geográfica.
         */

        $locais = MiniflorestaLocal::where(
            'exibir_no_mapa',
            true
        )
            ->where('latitude', $latitude)
            ->where('longitude', $longitude)
            ->orderBy('id')
            ->get();

        $quantidade = $locais->count();

        /*
         * Nenhum ponto encontrado.
         */

        if ($quantidade === 0) {

            return;

        }

        /*
         * Apenas um ponto:
         * permanece na posição original.
         */

        if ($quantidade === 1) {

            $locais->first()->update([

                'offset_x' => 0,

                'offset_y' => 0,

            ]);

            return;

        }

        /*
         * Distância entre os centros dos pontos.
         *
         * Mesmo valor utilizado no seeder.
         */

        $distanciaMinima = 18;

        /*
         * Calcula o raio de distribuição.
         */

        $raio = max(

            12,

            $distanciaMinima /
            (2 * sin(pi() / $quantidade))

        );

        /*
         * Distribui os pontos em uma circunferência.
         */

        foreach ($locais as $index => $local) {

            $angulo =

                (2 * pi() * $index) /

                $quantidade;

            $offsetX = (int) round(
                $raio * cos($angulo)
            );

            $offsetY = (int) round(
                $raio * sin($angulo)
            );

            $local->update([

                'offset_x' => $offsetX,

                'offset_y' => $offsetY,

            ]);

        }
    }

    /*
    |--------------------------------------------------------------------------
    | REORGANIZAR LISTA
    |--------------------------------------------------------------------------
    */

    private function reorganizarLista(): void
    {
        $locais = MiniflorestaLocal::orderBy('ordem')
            ->orderBy('id')
            ->get();

        foreach ($locais as $index => $local) {

            $local->update([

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
        $dados = $request->validate([

            'nome' => [

                'required',

                'string',

                'max:200',

            ],

            'nome_mapa' => [

                'nullable',

                'string',

                'max:200',

            ],

            'exibir_no_mapa' => [

                'required',

                'boolean',

            ],

            'latitude' => [

                'nullable',

                Rule::requiredIf(
                    fn () => $request->boolean('exibir_no_mapa')
                ),

                'required_with:longitude',

                'numeric',

                'between:-90,90',

            ],

            'longitude' => [

                'nullable',

                Rule::requiredIf(
                    fn () => $request->boolean('exibir_no_mapa')
                ),

                'required_with:latitude',

                'numeric',

                'between:-180,180',

            ],

        ]);

        /*
         * Normaliza as coordenadas para
         * oito casas decimais.
         */

        $dados['latitude'] =

            isset($dados['latitude'])

                ? round((float) $dados['latitude'], 8)

                : null;

        $dados['longitude'] =

            isset($dados['longitude'])

                ? round((float) $dados['longitude'], 8)

                : null;

        $dados['nome_mapa'] =
            $dados['nome_mapa'] ?? null;

        $dados['exibir_no_mapa'] =
            $request->boolean('exibir_no_mapa');

        return $dados;
    }
}
