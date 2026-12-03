<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HotelGrowthDashboardCrew extends Model
{
    protected $table = 'b0575_crew';

    protected $fillable = ['crew_name', 'hourly_rate', 'station_name', 'skill_name', 'review_on', 'crew_note'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'review_on' => 'date'];
}
