<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'session_id',
        'coupon_id',
    ];

    /**
     * Get the user that owns the cart
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the coupon for the cart
     */
    public function coupon()
    {
        return $this->belongsTo(Coupon::class);
    }

    /**
     * Get the items for the cart
     */
    public function items()
    {
        return $this->hasMany(CartItem::class);
    }

    /**
     * Get the subtotal for the cart
     */
    public function getSubtotal()
    {
        return $this->items->sum(function ($item) {
            return $item->price * $item->quantity;
        });
    }

    /**
     * Get the discount for the cart
     */
    public function getDiscount()
    {
        if (!$this->coupon) {
            return 0;
        }

        $subtotal = $this->getSubtotal();

        if ($this->coupon->type === 'percentage') {
            return $subtotal * ($this->coupon->value / 100);
        }

        return min($this->coupon->value, $subtotal);
    }

    /**
     * Get the total for the cart
     */
    public function getTotal()
    {
        return $this->getSubtotal() - $this->getDiscount();
    }
}