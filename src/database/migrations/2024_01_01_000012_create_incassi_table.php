<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('incassi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('appointment_id')->nullable()->constrained('appointments')->onDelete('set null');
            $table->string('descrizione', 255);
            $table->decimal('importo', 10, 2);
            $table->date('data');
            $table->enum('metodo_pagamento', ['contanti', 'carta', 'bonifico', 'altro'])->default('contanti');
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('incassi');
    }
};
