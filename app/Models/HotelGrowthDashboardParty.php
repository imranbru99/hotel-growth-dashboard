<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HotelGrowthDashboardParty extends Model
{
    protected $table = 'b0575_party';

    protected $fillable = ['guest_name', 'folio_no', 'nights', 'priority_band', 'quantity_count', 'approved_flag'];

    protected $casts = ['approved_flag' => 'boolean'];
}
