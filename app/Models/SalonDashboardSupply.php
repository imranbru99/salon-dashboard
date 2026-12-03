<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalonDashboardSupply extends Model
{
    protected $table = 'b0686_supply';

    protected $fillable = ['item_name', 'pack_qty', 'contact_name', 'contract_until', 'quality_ok', 'currency_code'];

    protected $casts = ['contract_until' => 'date', 'quality_ok' => 'boolean'];
}
