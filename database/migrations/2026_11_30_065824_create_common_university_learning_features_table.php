<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('common_university_learning_features', function (Blueprint $table) {
            $table->id();

            $table->foreignId('common_university_id')
                ->constrained('common_universities')
                ->cascadeOnDelete();

            $table->string('number')->nullable();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('icon')->nullable();

            $table->boolean('status')->default(true);
            $table->unsignedInteger('sort_order')->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('common_university_learning_features');
    }
};