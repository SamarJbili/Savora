<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    //
    protected $fillable = [
    'code', 'user_id', 'restaurant_id', 'table_id',
    'date', 'time', 'guests', 'status', 'notes',
];

public function user()
{
    return $this->belongsTo(User::class);
}

public function restaurant()
{
    return $this->belongsTo(Restaurant::class);
}

public function table()
{
    return $this->belongsTo(Table::class);
}

public function items()
{
    return $this->hasMany(ReservationItem::class);
}
}
