<?php

namespace App\Models;

use App\Policies\OrderPolicy;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

#[UsePolicy(OrderPolicy::class)]
class Order extends Model
{
    protected $fillable = [
        'user_id',
        'customer_name',
        'order_items',
        'order_status',
        'total_amount'
    ];

    protected $casts = [
        'order_items' => 'array',
        'total_amount' => 'float'
    ];

    protected function createdAt(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => Carbon::parse($value)->format('d-m-Y H:i:s'),
        );
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
