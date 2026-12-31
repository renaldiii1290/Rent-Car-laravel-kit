<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Booking extends Model {
 protected $fillable=['car_id','name','phone','email','start_date','end_date','location','notes','total_price','status'];
 protected $casts=['start_date'=>'date','end_date'=>'date','total_price'=>'integer'];
 public function car(){return $this->belongsTo(Car::class);}
}
