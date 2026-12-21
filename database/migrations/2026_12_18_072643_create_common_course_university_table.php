
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('common_course_university', function (Blueprint $table) {
            $table->id();

            // Course reference
            $table->unsignedBigInteger('common_course_id');

            // Independent university information
            $table->string('university_name');
            $table->string('slug')->nullable();

            // University details
            $table->string('location')->nullable();
            $table->string('state')->nullable();
            $table->string('university_type')->nullable();
            $table->string('recognition')->nullable();

            // Course availability and information
            $table->string('study_mode')->nullable();
            $table->string('duration')->nullable();
            $table->text('eligibility')->nullable();
            $table->text('description')->nullable();
            $table->string('logo')->nullable();
            $table->string('website_url')->nullable();

            // Additional information
            $table->boolean('status')->default(true);
            $table->unsignedInteger('sort_order')->default(0);

            $table->timestamps();

            // No relationship or foreign key to common_universities
            $table->index('common_course_id');
            $table->index('university_name');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('common_course_university');
    }
};
