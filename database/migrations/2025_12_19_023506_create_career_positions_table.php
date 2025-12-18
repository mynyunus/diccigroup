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
        Schema::create('career_positions', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->string('title');
            $table->string('department');
            $table->text('description');
            $table->json('responsibilities');
            $table->json('requirements');
            $table->string('image')->nullable();
            $table->integer('order')->default(0);
            $table->boolean('is_active')->default(true);
            
            // Translation columns
            $table->json('title_translations')->nullable();
            $table->json('department_translations')->nullable();
            $table->json('description_translations')->nullable();
            $table->json('responsibilities_translations')->nullable();
            $table->json('requirements_translations')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('career_positions');
    }
};
