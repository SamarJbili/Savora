<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Restaurant extends Model
{
    //
    protected $fillable = [
    'name', 'city', 'location', 'address', 'cuisine', 'price_range', 'status',
    'description', 'phone', 'email', 'hours', 'image', 'rating', 'reviews_count',
];

protected $casts = ['hours' => 'array'];

public function tables()
{
    return $this->hasMany(Table::class);
}

public function meals()
{
    return $this->hasMany(Meal::class);
}

public function reservations()
{
    return $this->hasMany(Reservation::class);
}

public function imageUrl()
{
    if (! $this->image) {
        return asset('images/placeholder.svg');
    }
    if (str_starts_with($this->image, 'http')) {
        return $this->image;
    }
    return asset('storage/' . $this->image);
}
}
