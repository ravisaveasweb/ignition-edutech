<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('common_university_reviews', function (Blueprint $table) {
            $table->id();

            $table->foreignId('common_university_id')
                ->constrained('common_universities')
                ->cascadeOnDelete();

            $table->string('student_name');
            $table->string('program')->nullable();

            $table->text('review');

            $table->decimal('rating', 2, 1)->default(5.0);

            $table->string('student_image')->nullable();

            $table->boolean('status')->default(true);
            $table->unsignedInteger('sort_order')->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('common_university_reviews');
    }
};