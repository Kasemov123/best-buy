<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'phone',
        'address',
        'city',
        'postal_code',
        'state_id',
        'country_id',
        'avatar',
    ];

    /**
     * Get the user that owns the profile
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the state that owns the profile
     */
    public function state()
    {
        return $this->belongsTo(State::class);
    }

    /**
     * Get the country that owns the profile
     */
    public function country()
    {
        return $this->belongsTo(Country::class);
    }
}