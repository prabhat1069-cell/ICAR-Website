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
        Schema::create('official_documents', function (Blueprint $table) {
            $table->id();
            $table->string('doc_reference_no', 100)->unique();
            $table->string('title_en', 500);
            $table->string('title_hi', 500)->nullable();
            $table->string('category', 100)->index();
            $table->string('issuing_authority', 255);
            $table->date('publication_date');
            $table->string('file_format', 10)->default('PDF');
            $table->bigInteger('file_size_bytes')->default(1048576);
            $table->string('sha256_checksum', 64);
            $table->string('storage_path', 500);
            $table->boolean('is_archived')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('official_documents');
    }
};

