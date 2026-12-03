<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseOrderFarmCash extends Model
{
    protected $table = 'b0518_cash';

    protected $fillable = ['money_title', 'issued_on', 'due_on', 'net_amount', 'chase_on', 'late_fee'];

    protected $casts = ['issued_on' => 'date', 'due_on' => 'date', 'net_amount' => 'decimal:2', 'chase_on' => 'date', 'late_fee' => 'decimal:2'];
}
