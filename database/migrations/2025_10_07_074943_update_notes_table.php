<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('eleve_id')
                  ->constrained('eleves')
                  ->onDelete('cascade');
            $table->decimal('trimestre1', 4, 2)->nullable(); // note entre 0 et 20
            $table->decimal('trimestre2', 4, 2)->nullable();
            $table->decimal('trimestre3', 4, 2)->nullable();
            $table->boolean('redouble');
            $table->string('annee'); // true = redouble, false = pas redouble
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('notes', function (Blueprint $table) {
            
        });
    }
};
