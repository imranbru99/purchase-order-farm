<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseOrderFarmParty extends Model
{
    protected $table = 'b0518_party';

    protected $fillable = ['account_name', 'contact_name', 'credit_ok', 'tax_amount', 'external_ref', 'condition_note'];

    protected $casts = ['credit_ok' => 'boolean', 'tax_amount' => 'decimal:2'];
}
