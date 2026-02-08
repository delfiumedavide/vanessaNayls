<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained('clients')->onDelete('cascade');
            $table->date('data');
            $table->time('ora_inizio');
            $table->time('ora_fine');
            $table->string('servizio', 200);
            $table->decimal('prezzo', 8, 2)->default(0);
            $table->enum('stato', ['confermato', 'completato', 'annullato'])->default('confermato');
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};
