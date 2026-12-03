<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalonDashboardParty extends Model
{
    protected $table = 'b0686_party';

    protected $fillable = ['account_name', 'contact_name', 'owner_name', 'window_start', 'window_end', 'source_name'];

    protected $casts = ['window_start' => 'datetime', 'window_end' => 'datetime'];
}
