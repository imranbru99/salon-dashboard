<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalonDashboardCash extends Model
{
    protected $table = 'b0686_cash';

    protected $fillable = ['payer_name', 'due_on', 'tax_amount', 'paid_amount', 'reference_code', 'receipt_sent'];

    protected $casts = ['due_on' => 'date', 'tax_amount' => 'decimal:2', 'paid_amount' => 'decimal:2', 'receipt_sent' => 'boolean'];
}
