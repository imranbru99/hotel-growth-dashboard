<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HotelGrowthDashboardSupply extends Model
{
    protected $table = 'b0575_supply';

    protected $fillable = ['supplier_name', 'last_cost', 'lead_days', 'preferred', 'tax_number', 'currency_code'];

    protected $casts = ['last_cost' => 'decimal:2', 'preferred' => 'boolean'];
}
