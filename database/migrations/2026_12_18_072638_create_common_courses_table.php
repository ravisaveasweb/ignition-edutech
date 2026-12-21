
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('common_courses', function (Blueprint $table) {
            $table->id();

            // Basic course information
            $table->string('name');
            $table->string('short_name', 100)->nullable();
            $table->string('full_form')->nullable();
            $table->string('slug')->unique();

            // Course classification
            $table->string('category')->nullable();
            $table->string('level')->nullable();
            $table->string('duration')->nullable();
            $table->string('mode')->nullable();

            // Course content
            $table->text('description')->nullable();
            $table->longText('overview')->nullable();
            $table->string('image')->nullable();

            // Additional information
            $table->json('tags')->nullable();
            $table->boolean('is_popular')->default(false);
            $table->boolean('status')->default(true);
            $table->unsignedInteger('sort_order')->default(0);

            $table->timestamps();

            $table->index(['category', 'status']);
            $table->index(['level', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('common_courses');
    }
};
