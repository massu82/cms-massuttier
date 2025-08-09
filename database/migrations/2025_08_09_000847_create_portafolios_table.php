<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('portafolios', function (Blueprint $table) {
            $table->id();
            $table->string('titulo');
            $table->string('slug')->unique();
            $table->foreignId('cliente_id')->constrained()->cascadeOnDelete();
            $table->foreignId('servicio_id')->constrained()->cascadeOnDelete();
            $table->string('extracto', 160);
            $table->longText('descripcion'); // acepta HTML (sanear al renderizar)
            $table->string('cover_path')->nullable();
            $table->string('url_demo')->nullable();
            $table->date('fecha_proyecto')->nullable();
            $table->boolean('destacado')->default(false);
            $table->string('meta_title')->nullable();
            $table->string('meta_description', 160)->nullable();
            $table->timestamps();
            $table->index(['cliente_id', 'servicio_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('portafolios');
    }
};
