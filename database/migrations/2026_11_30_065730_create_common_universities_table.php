<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('common_universities', function (Blueprint $table) {
            $table->id();

            $table->string('name');
            $table->string('slug')->unique();

            $table->string('logo')->nullable();
            $table->string('about_image')->nullable();

            $table->string('education_type')->nullable();
            $table->text('short_description')->nullable();

            $table->unsignedSmallInteger('established_year')->nullable();
            $table->string('location')->nullable();
            $table->string('mode')->nullable();

            $table->string('program_count')->nullable();

            $table->string('about_title')->nullable();
            $table->text('about_intro')->nullable();
            $table->longText('about_content')->nullable();

            $table->string('why_title')->nullable();
            $table->text('why_intro')->nullable();

            $table->longText('guide_content')->nullable();

            $table->string('seo_title')->nullable();
            $table->text('seo_description')->nullable();

            $table->boolean('status')->default(true);
            $table->unsignedInteger('sort_order')->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('common_universities');
    }
};