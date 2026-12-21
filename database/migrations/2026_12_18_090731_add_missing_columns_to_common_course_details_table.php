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
        Schema::table('common_course_details', function (Blueprint $table) {

            if (!Schema::hasColumn('common_course_details', 'common_course_id')) {
                $table->unsignedBigInteger('common_course_id')->nullable()->unique();
            }

            if (!Schema::hasColumn('common_course_details', 'overview')) {
                $table->longText('overview')->nullable();
            }

            if (!Schema::hasColumn('common_course_details', 'eligibility')) {
                $table->longText('eligibility')->nullable();
            }

            if (!Schema::hasColumn('common_course_details', 'admission_process')) {
                $table->longText('admission_process')->nullable();
            }

            if (!Schema::hasColumn('common_course_details', 'syllabus_overview')) {
                $table->longText('syllabus_overview')->nullable();
            }

            if (!Schema::hasColumn('common_course_details', 'course_structure')) {
                $table->longText('course_structure')->nullable();
            }

            if (!Schema::hasColumn('common_course_details', 'career_overview')) {
                $table->longText('career_overview')->nullable();
            }

            if (!Schema::hasColumn('common_course_details', 'scope')) {
                $table->longText('scope')->nullable();
            }

            if (!Schema::hasColumn('common_course_details', 'average_duration')) {
                $table->string('average_duration')->nullable();
            }

            if (!Schema::hasColumn('common_course_details', 'study_mode')) {
                $table->string('study_mode')->nullable();
            }

            if (!Schema::hasColumn('common_course_details', 'meta_title')) {
                $table->string('meta_title')->nullable();
            }

            if (!Schema::hasColumn('common_course_details', 'meta_description')) {
                $table->text('meta_description')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('common_course_details', function (Blueprint $table) {
            //
        });
    }
};
