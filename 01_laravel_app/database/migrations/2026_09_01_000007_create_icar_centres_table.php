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
        Schema::create('icar_centres', function (Blueprint $table) {
            $table->id();
            $table->string('state', 100)->index();
            $table->string('city', 100);
            $table->decimal('pin_x', 6, 2);
            $table->decimal('pin_y', 6, 2);
            $table->string('centre_name', 255);
            $table->string('url', 500)->nullable();
            $table->boolean('has_lead')->default(false);
            $table->json('pis_data');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('icar_centres');
    }
};

