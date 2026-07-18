<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Label extends Model
{
    protected $fillable = ['order_id', 'weight', 'height', 'total_volume'];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}
