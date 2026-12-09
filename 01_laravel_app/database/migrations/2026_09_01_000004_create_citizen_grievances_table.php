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
        Schema::create('citizen_grievances', function (Blueprint $table) {
            $table->id();
            $table->string('tracking_id', 50)->unique();
            $table->string('complainant_name', 255);
            $table->string('contact_phone', 20)->nullable();
            $table->string('contact_email', 255)->nullable();
            $table->string('state_region', 100);
            $table->string('category', 150);
            $table->string('subject', 255);
            $table->text('detailed_description');
            $table->string('assigned_nodal_officer', 255)->nullable();
            $table->string('status', 50)->default('REGISTERED')->index();
            $table->text('resolution_notes')->nullable();
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('citizen_grievances');
    }
};

