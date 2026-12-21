
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('common_course_details', function (Blueprint $table) {
            $table->id();

            // Course reference
            $table->unsignedBigInteger('common_course_id')->unique();

            // Course overview
            $table->longText('overview')->nullable();
            $table->longText('eligibility')->nullable();
            $table->longText('admission_process')->nullable();

            // Syllabus information
            $table->longText('syllabus_overview')->nullable();
            $table->longText('course_structure')->nullable();

            // Career information
            $table->longText('career_overview')->nullable();
            $table->longText('scope')->nullable();

            // Additional information
            $table->string('average_duration')->nullable();
            $table->string('study_mode')->nullable();
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();

            $table->timestamps();

            $table->index('common_course_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('common_course_details');
    }
};
