<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseOrderFarmRecord extends Model
{
    protected $table = 'b0518_record';

    protected $fillable = ['po_number', 'vendor_name', 'line_count', 'logged_on', 'location_name', 'window_end'];

    protected $casts = ['logged_on' => 'date', 'window_end' => 'datetime'];
}
