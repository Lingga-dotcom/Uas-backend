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
        Schema::create('animal_classes', function (Blueprint $table) {
            $table->id();
            // Foreign Key ke Subfilum
            $table->foreignId('subfilum_id')->constrained('subfilums')->onDelete('cascade');
            $table->string('name'); // Contoh: Mamalia
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('animal_classes');
    }
};
