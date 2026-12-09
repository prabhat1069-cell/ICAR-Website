<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IcarCentre extends Model
{
    protected $table = 'icar_centres';

    protected $fillable = [
        'state',
        'city',
        'pin_x',
        'pin_y',
        'centre_name',
        'url',
        'has_lead',
        'pis_data',
    ];

    protected $casts = [
        'has_lead' => 'boolean',
        'pis_data' => 'array',
        'pin_x' => 'float',
        'pin_y' => 'float',
    ];
}

