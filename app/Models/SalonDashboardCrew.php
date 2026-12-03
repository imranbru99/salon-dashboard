<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalonDashboardCrew extends Model
{
    protected $table = 'b0686_crew';

    protected $fillable = ['role_title', 'hourly_rate', 'hours_week', 'active_crew', 'emergency_name', 'language_name'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'active_crew' => 'boolean'];
}
