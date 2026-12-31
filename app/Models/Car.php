<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Car extends Model
{
    protected $fillable = ['name', 'slug', 'tag', 'price_per_day', 'rating', 'transmission', 'seats', 'image', 'is_available'];
    protected $casts = ['price_per_day' => 'integer', 'is_available' => 'boolean'];
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}
