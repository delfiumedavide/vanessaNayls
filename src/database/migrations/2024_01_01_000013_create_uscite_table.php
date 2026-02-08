<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('uscite', function (Blueprint $table) {
            $table->id();
            $table->string('descrizione', 255);
            $table->decimal('importo', 10, 2);
            $table->date('data');
            $table->enum('categoria', ['materiali', 'attrezzature', 'affitto', 'utenze', 'altro'])->default('altro');
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('uscite');
    }
};
