<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseOrderFarmCrew extends Model
{
    protected $table = 'b0518_crew';

    protected $fillable = ['crew_name', 'shift_name', 'hourly_rate', 'station_name', 'review_on', 'emergency_name'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'review_on' => 'date'];
}
