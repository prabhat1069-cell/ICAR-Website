<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditTrailLog extends Model
{
    protected $table = 'audit_trail_logs';

    protected $fillable = [
        'event_timestamp',
        'user_id',
        'user_role',
        'action_type',
        'target_entity',
        'ip_address',
        'status',
        'details_json',
    ];
}

