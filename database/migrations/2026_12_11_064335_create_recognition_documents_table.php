
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('recognition_documents', function (Blueprint $table) {
            $table->id();

            // Recognition relationship
            $table->foreignId('university_recognition_id')
                ->constrained('university_recognitions')
                ->cascadeOnDelete();

            // Document information
            $table->string('title');
            $table->string('document_type')->nullable();
            $table->string('file_path')->nullable();
            $table->string('document_url')->nullable();

            // Document validity
            $table->date('issued_at')->nullable();
            $table->date('expires_at')->nullable();

            // Additional information
            $table->text('description')->nullable();

            // Status and sorting
            $table->boolean('status')->default(true);
            $table->unsignedInteger('sort_order')->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('recognition_documents');
    }
};
