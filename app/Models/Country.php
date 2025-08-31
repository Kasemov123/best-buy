<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Country extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
    ];

    /**
     * Get the states for the country
     */
    public function states()
    {
        return $this->hasMany(State::class);
    }

    /**
     * Get the profiles for the country
     */
    public function profiles()
    {
        return $this->hasMany(Profile::class);
    }
}