<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReservationItem extends Model
{
    //
    protected $fillable = ['reservation_id', 'meal_id', 'quantity', 'unit_price'];

public function reservation()
{
    return $this->belongsTo(Reservation::class);
}

public function meal()
{
    return $this->belongsTo(Meal::class);
}
}
