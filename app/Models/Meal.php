<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Meal extends Model
{
    //
    protected $fillable = [
    'restaurant_id', 'category_id', 'name', 'description',
    'price', 'image', 'is_popular', 'is_available',
];

public function restaurant()
{
    return $this->belongsTo(Restaurant::class);
}

public function category()
{
    return $this->belongsTo(Category::class);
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
