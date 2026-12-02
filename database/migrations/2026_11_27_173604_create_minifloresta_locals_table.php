<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('miniflorestas_locais', function (Blueprint $table) {

            $table->id();

            $table->string('nome', 200);

            $table->string('nome_mapa', 200)
                ->nullable();

            $table->decimal('latitude', 11, 8)
                ->nullable();

            $table->decimal('longitude', 11, 8)
                ->nullable();

            $table->integer('offset_x')
                ->default(0);

            $table->integer('offset_y')
                ->default(0);

            $table->boolean('exibir_no_mapa')
                ->default(false);

            $table->unsignedInteger('ordem')
                ->index();

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('miniflorestas_locais');
    }
};
