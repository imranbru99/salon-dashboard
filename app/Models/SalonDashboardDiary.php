<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalonDashboardDiary extends Model
{
    protected $table = 'b0686_diary';

    protected $fillable = ['location_name', 'follow_up_on', 'severity', 'cost_impact', 'public_flag', 'happened_on'];

    protected $casts = ['follow_up_on' => 'date', 'cost_impact' => 'decimal:2', 'public_flag' => 'boolean', 'happened_on' => 'date'];
}
