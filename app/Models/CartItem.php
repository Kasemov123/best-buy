<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CartItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'cart_id',
        'product_id',
        'inventory_id',
        'quantity',
        'price',
    ];



    /**
     * Get the cart that owns the item
     */
    public function cart()
    {
        return $this->belongsTo(Cart::class);
    }

    /**
     * Get the product that owns the item
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Get the inventory that owns the item
     */
    public function inventory()
    {
        return $this->belongsTo(Inventory::class);
    }

    /**
     * Get the subtotal for the item
     */
    public function getSubtotal()
    {
        return $this->price * $this->quantity;
    }
}