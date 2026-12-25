<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    use HasFactory;

    protected $fillable = ['number', 'customer_name', 'status'];

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Order total in cents.
     */
    public function totalCents(): int
    {
        return (int) $this->items->sum(
            fn (OrderItem $item) => $item->unit_price_cents * $item->quantity
        );
    }

    public function formattedTotal(): string
    {
        return '$'.number_format($this->totalCents() / 100, 2);
    }
}
