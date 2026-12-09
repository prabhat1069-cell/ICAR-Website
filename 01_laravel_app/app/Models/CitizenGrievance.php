<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CitizenGrievance extends Model
{
    protected $table = 'citizen_grievances';

    protected $fillable = [
        'tracking_id',
        'complainant_name',
        'contact_phone',
        'contact_email',
        'state_region',
        'category',
        'subject',
        'detailed_description',
        'assigned_nodal_officer',
        'status',
        'resolution_notes',
        'resolved_at',
    ];

    protected $casts = [
        'resolved_at' => 'datetime',
    ];
}

