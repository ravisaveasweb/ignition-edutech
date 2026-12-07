
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('scholarship_dataset', function (Blueprint $table) {
            $table->id();

            $table->string('name')->nullable();
            $table->string('education_qualification')->nullable();
            $table->string('gender')->nullable();
            $table->string('community')->nullable();
            $table->string('religion')->nullable();
            $table->string('exservice_men')->nullable();
            $table->string('disability')->nullable();
            $table->string('sports')->nullable();
            $table->string('annual_percentage')->nullable();
            $table->string('income')->nullable();
            $table->string('india')->nullable();

            $table->integer('outcome')->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('scholarship_dataset');
    }
};
