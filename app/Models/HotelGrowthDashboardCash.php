<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HotelGrowthDashboardCash extends Model
{
    protected $table = 'b0575_cash';

    protected $fillable = ['money_title', 'due_on', 'paid_amount', 'method_name', 'reference_code', 'approved_flag'];

    protected $casts = ['due_on' => 'date', 'paid_amount' => 'decimal:2', 'approved_flag' => 'boolean'];
}
