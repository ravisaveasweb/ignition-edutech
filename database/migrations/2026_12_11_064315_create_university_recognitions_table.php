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
    Schema::create('university_recognitions', function (Blueprint $table) {
        $table->id();

        $table->foreignId('recognition_university_id')
            ->constrained('recognition_universities')
            ->cascadeOnDelete();

        $table->foreignId('recognition_authority_id')
            ->nullable()
            ->constrained('recognition_authorities')
            ->nullOnDelete();

        $table->string('title');
        $table->text('description')->nullable();
        $table->string('academic_session')->nullable();
        $table->string('reference_number')->nullable();
        $table->date('valid_from')->nullable();
        $table->date('valid_until')->nullable();
        $table->string('verification_status')->default('verified');
        $table->string('verification_url')->nullable();
        $table->boolean('status')->default(true);
        $table->unsignedInteger('sort_order')->default(0);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('university_recognitions');
    }
};
