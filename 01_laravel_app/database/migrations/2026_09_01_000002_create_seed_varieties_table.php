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
        Schema::create('seed_varieties', function (Blueprint $table) {
            $table->string('id', 50)->primary();
            $table->string('code', 100);
            $table->string('crop_name_en', 100)->default('Maize / Corn (मक्का)');
            $table->string('crop_name_hi', 150)->default('मक्का');
            $table->string('category', 50)->index();
            $table->string('category_hi', 150)->nullable();
            $table->string('variety_name', 100);
            $table->string('growing_season', 100);
            $table->string('season_hi', 150)->nullable();
            $table->string('yield_potential', 50);
            $table->string('average_yield', 50);
            $table->integer('maturity_days');
            $table->string('maturity_category', 50);
            $table->text('agro_climatic_zone');
            $table->text('recommended_states');
            $table->string('notification_number', 100);
            $table->date('notification_date');
            $table->string('breeder_institute', 255);
            $table->text('special_traits');
            $table->text('disease_resistance')->nullable();
            $table->boolean('is_biofortified')->default(false);
            $table->string('protein_content', 255)->nullable();
            $table->string('water_requirement', 100)->nullable();
            $table->string('workflow_status', 50)->default('PUBLISHED')->index();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('seed_varieties');
    }
};

