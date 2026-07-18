<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = ['order_number', 'customer_id'];

    public function labels(): HasMany
    {
        return $this->hasMany(Label::class);
    }
}
