<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('common_course_details', 'educational_qualification')) {
            Schema::table('common_course_details', function (Blueprint $table) {
                $table->text('educational_qualification')->nullable();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('common_course_details', 'educational_qualification')) {
            Schema::table('common_course_details', function (Blueprint $table) {
                $table->dropColumn('educational_qualification');
            });
        }
    }
};