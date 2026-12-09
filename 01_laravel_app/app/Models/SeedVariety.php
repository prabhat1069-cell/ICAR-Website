<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SeedVariety extends Model
{
    protected $table = 'seed_varieties';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id',
        'code',
        'crop_name_en',
        'crop_name_hi',
        'category',
        'category_hi',
        'variety_name',
        'growing_season',
        'season_hi',
        'yield_potential',
        'average_yield',
        'maturity_days',
        'maturity_category',
        'agro_climatic_zone',
        'recommended_states',
        'notification_number',
        'notification_date',
        'breeder_institute',
        'special_traits',
        'disease_resistance',
        'is_biofortified',
        'protein_content',
        'water_requirement',
        'workflow_status',
    ];

    protected $casts = [
        'is_biofortified' => 'boolean',
        'notification_date' => 'date',
        'maturity_days' => 'integer',
    ];

    public function categoryModel()
    {
        return $this->belongsTo(CropCategory::class, 'category', 'id');
    }
}

