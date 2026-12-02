<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create(
            'miniflorestas_onde_estao_dados',
            function (Blueprint $table) {

                $table->id();

                $table->enum('grupo', [

                    'sao_paulo',

                    'grande_sp_interior',

                ]);

                $table->unsignedInteger('quantidade');

                $table->string('texto_pt', 200);

                $table->string('texto_en', 200)
                    ->nullable();

                $table->unsignedInteger('ordem');

                $table->index(['grupo', 'ordem']);

                $table->timestamps();

            }
        );
    }

    public function down(): void
    {
        Schema::dropIfExists(
            'miniflorestas_onde_estao_dados'
        );
    }
};
