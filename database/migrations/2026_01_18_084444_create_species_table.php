<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('species', function (Blueprint $table) {
            $table->id();
            // Foreign Key ke AnimalClass
            $table->foreignId('animal_class_id')->constrained('animal_classes')->onDelete('cascade');
            $table->string('name'); // Contoh: Panthera leo
            $table->string('common_name')->nullable(); // Contoh: Singa
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('species');
    }
};
