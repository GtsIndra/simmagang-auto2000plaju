<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'check_in_time',
        'check_out_time',
        'late_limit',
        'max_check_in',
        'max_check_out',
        'work_days',
        'attendance_status',
        'announcement',
        'gps_validation_enabled',
        'photo_validation_enabled',
        'office_latitude',
        'office_longitude',
        'attendance_radius',
    ];

    protected $casts = [
        'gps_validation_enabled' => 'boolean',
        'photo_validation_enabled' => 'boolean',
    ];
}
