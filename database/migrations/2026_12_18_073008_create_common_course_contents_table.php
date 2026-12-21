
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('common_course_contents', function (Blueprint $table) {
            $table->id();

            // Course reference
            $table->unsignedBigInteger('common_course_id');

            // Content section
            $table->string('content_type', 100);
            $table->string('title')->nullable();
            $table->string('subtitle')->nullable();
            $table->longText('description')->nullable();

            // Flexible content storage
            $table->json('content_data')->nullable();

            // Optional image or icon
            $table->string('image')->nullable();
            $table->string('icon')->nullable();

            // Display settings
            $table->boolean('status')->default(true);
            $table->unsignedInteger('sort_order')->default(0);

            $table->timestamps();

            $table->index('common_course_id');
            $table->index(['content_type', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('common_course_contents');
    }
};
