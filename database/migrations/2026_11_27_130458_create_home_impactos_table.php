<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('home_impactos', function (Blueprint $table) {

            $table->id();

            $table->decimal('valor', 12, 2);

            $table->string('prefixo', 5)->nullable();

            $table->string('sufixo_pt', 10)->nullable();

            $table->string('sufixo_en', 10)->nullable();

            $table->unsignedTinyInteger('casas_decimais')
                ->default(0);

            $table->string('texto_pt', 100);

            $table->string('texto_en', 100)->nullable();

            $table->unsignedInteger('ordem')->unique();

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('home_impactos');
    }
};
