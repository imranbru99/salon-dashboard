<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalonDashboardRecord extends Model
{
    protected $table = 'b0686_record';

    protected $fillable = ['service_name', 'stylist_name', 'retail_added', 'reference_code', 'location_name', 'quantity_count'];

    protected $casts = ['retail_added' => 'boolean'];
}
