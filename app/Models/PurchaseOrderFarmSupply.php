<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseOrderFarmSupply extends Model
{
    protected $table = 'b0518_supply';

    protected $fillable = ['supplier_name', 'sku_code', 'last_cost', 'preferred', 'contact_name', 'warehouse_name'];

    protected $casts = ['last_cost' => 'decimal:2', 'preferred' => 'boolean'];
}
