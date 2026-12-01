<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('common_university_programs', function (Blueprint $table) {
            $table->id();

            $table->foreignId('common_university_id')
                ->constrained('common_universities')
                ->cascadeOnDelete();

            $table->string('name');
            $table->string('slug');

            $table->string('category')->nullable();
            $table->string('level')->nullable();
            $table->string('mode')->nullable();
            $table->string('duration')->nullable();

            $table->text('eligibility')->nullable();

            $table->decimal('fee', 12, 2)->nullable();

            $table->text('description')->nullable();
            $table->string('url')->nullable();

            $table->boolean('status')->default(true);
            $table->unsignedInteger('sort_order')->default(0);

            $table->timestamps();

            $table->unique([
                'common_university_id',
                'slug',
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('common_university_programs');
    }
};