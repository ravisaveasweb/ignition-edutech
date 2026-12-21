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
        Schema::table('common_course_contents', function (Blueprint $table) {

            if (!Schema::hasColumn('common_course_contents', 'common_course_id')) {
                $table->unsignedBigInteger('common_course_id')->nullable()->index();
            }

            if (!Schema::hasColumn('common_course_contents', 'content_type')) {
                $table->string('content_type')->nullable();
            }

            if (!Schema::hasColumn('common_course_contents', 'title')) {
                $table->string('title')->nullable();
            }

            if (!Schema::hasColumn('common_course_contents', 'subtitle')) {
                $table->string('subtitle')->nullable();
            }

            if (!Schema::hasColumn('common_course_contents', 'description')) {
                $table->longText('description')->nullable();
            }

            if (!Schema::hasColumn('common_course_contents', 'content_data')) {
                $table->json('content_data')->nullable();
            }

            if (!Schema::hasColumn('common_course_contents', 'image')) {
                $table->string('image')->nullable();
            }

            if (!Schema::hasColumn('common_course_contents', 'icon')) {
                $table->string('icon')->nullable();
            }

            if (!Schema::hasColumn('common_course_contents', 'status')) {
                $table->boolean('status')->default(true);
            }

            if (!Schema::hasColumn('common_course_contents', 'sort_order')) {
                $table->unsignedInteger('sort_order')->default(0);
            }

        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('common_course_contents', function (Blueprint $table) {
            //
        });
    }
};
