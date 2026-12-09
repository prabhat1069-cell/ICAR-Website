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
        Schema::create('audit_trail_logs', function (Blueprint $table) {
            $table->id();
            $table->string('event_timestamp', 50);
            $table->string('user_id', 100)->index();
            $table->string('user_role', 50);
            $table->string('action_type', 100)->index();
            $table->string('target_entity', 100);
            $table->string('ip_address', 50);
            $table->string('status', 30);
            $table->text('details_json')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('audit_trail_logs');
    }
};

