<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    protected $table = 'announcements';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id',
        'text_en',
        'text_hi',
        'category',
        'status',
        'created_date',
    ];

    protected $casts = [
        'created_date' => 'date',
    ];
}

