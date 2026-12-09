<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CropCategory extends Model
{
    protected $table = 'crop_categories';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id',
        'name_en',
        'name_hi',
        'description',
    ];

    public function varieties()
    {
        return $this->hasMany(SeedVariety::class, 'category', 'id');
    }
}

