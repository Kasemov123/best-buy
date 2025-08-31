<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_number',
        'user_id',
        'status',
        'subtotal',
        'tax',
        'shipping',
        'discount',
        'total',
        'payment_method_id',
        'payment_status',
        'shipping_method_id',
        'billing_name',
        'billing_email',
        'billing_phone',
        'billing_address',
        'billing_zipcode',
        'billing_state_id',
        'billing_country_id',
        'shipping_name',
        'shipping_email',
        'shipping_phone',
        'shipping_address',
        'shipping_zipcode',
        'shipping_state_id',
        'shipping_country_id',
        'notes',
        'coupon_id',
    ];

    /**
     * Get the user that owns the order
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the coupon for the order
     */
    public function coupon()
    {
        return $this->belongsTo(Coupon::class);
    }

    /**
     * Get the shipping method for the order
     */
    public function shippingMethod()
    {
        return $this->belongsTo(ShippingMethod::class);
    }

    /**
     * Get the payment method for the order
     */
    public function paymentMethod()
    {
        return $this->belongsTo(PaymentMethod::class);
    }

    /**
     * Get the billing state for the order
     */
    public function billingState()
    {
        return $this->belongsTo(State::class, 'billing_state_id');
    }

    /**
     * Get the billing country for the order
     */
    public function billingCountry()
    {
        return $this->belongsTo(Country::class, 'billing_country_id');
    }

    /**
     * Get the shipping state for the order
     */
    public function shippingState()
    {
        return $this->belongsTo(State::class, 'shipping_state_id');
    }

    /**
     * Get the shipping country for the order
     */
    public function shippingCountry()
    {
        return $this->belongsTo(Country::class, 'shipping_country_id');
    }

    /**
     * Get the items for the order
     */
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }


}