<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HotelGrowthDashboardRecord extends Model
{
    protected $table = 'b0575_record';

    protected $fillable = ['folio_no', 'room_code', 'checked_in', 'priority_band', 'tax_amount', 'sequence_no'];

    protected $casts = ['checked_in' => 'boolean', 'tax_amount' => 'decimal:2'];
}
