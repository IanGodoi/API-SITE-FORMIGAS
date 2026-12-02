<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sobre_quem_somos', function (Blueprint $table) {

            $table->id();

            $table->text('texto_pt');

            $table->text('texto_en')->nullable();

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sobre_quem_somos');
    }
};
