
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('common_course_university', function (Blueprint $table) {

            $table->unsignedBigInteger('common_course_id')->nullable()->index();
            $table->string('university_name')->nullable();
            $table->string('slug')->nullable();
            $table->string('location')->nullable();
            $table->string('state')->nullable();
            $table->string('university_type')->nullable();
            $table->string('recognition')->nullable();
            $table->string('study_mode')->nullable();
            $table->string('duration')->nullable();
            $table->text('eligibility')->nullable();
            $table->longText('description')->nullable();
            $table->string('logo')->nullable();
            $table->string('website_url')->nullable();
            $table->boolean('status')->default(true);
            $table->unsignedInteger('sort_order')->default(0);

        });
    }

    public function down(): void
    {
        Schema::table('common_course_university', function (Blueprint $table) {
            $table->dropIndex(['common_course_id']);
            $table->dropColumn([
                'common_course_id',
                'university_name',
                'slug',
                'location',
                'state',
                'university_type',
                'recognition',
                'study_mode',
                'duration',
                'eligibility',
                'description',
                'logo',
                'website_url',
                'status',
                'sort_order',
            ]);
        });
    }
};
