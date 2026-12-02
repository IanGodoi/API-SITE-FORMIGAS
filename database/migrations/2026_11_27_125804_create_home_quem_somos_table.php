<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('home_quem_somos', function (Blueprint $table) {
            $table->id();

            $table->string('texto_pt', 400);
            $table->string('texto_en', 400)->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('home_quem_somos');
    }
};
