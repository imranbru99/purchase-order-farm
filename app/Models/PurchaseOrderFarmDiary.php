<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseOrderFarmDiary extends Model
{
    protected $table = 'b0518_diary';

    protected $fillable = ['entry_title', 'happened_at', 'follow_up_on', 'entry_body', 'attachment_ref', 'cost_impact'];

    protected $casts = ['happened_at' => 'datetime', 'follow_up_on' => 'date', 'cost_impact' => 'decimal:2'];
}
