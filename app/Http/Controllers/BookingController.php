<?php
namespace App\Http\Controllers;
use App\Models\Booking; use App\Models\Car; use Illuminate\Http\Request; use Carbon\Carbon;
class BookingController extends Controller {
 public function store(Request $r,Car $car){$d=$r->validate(['name'=>'required|string|max:100','phone'=>'required|string|max:25','email'=>'nullable|email|max:150','start_date'=>'required|date|after_or_equal:today','end_date'=>'required|date|after:start_date','location'=>'required|string|max:100','notes'=>'nullable|string|max:1000']);$days=Carbon::parse($d['start_date'])->diffInDays(Carbon::parse($d['end_date']));$d['car_id']=$car->id;$d['total_price']=$days*$car->price_per_day;$d['status']='Menunggu';$booking=Booking::create($d);return redirect()->route('booking.success',$booking)->with('success','Permintaan booking berhasil dikirim.');}
 public function success(Booking $booking){$booking->load('car');return view('bookings.success',compact('booking'));}
 public function adminIndex(){return view('admin.bookings',['bookings'=>Booking::with('car')->latest()->get()]);}
 public function updateStatus(Request $r,Booking $booking){$d=$r->validate(['status'=>'required|in:Menunggu,Dikonfirmasi,Ditolak,Selesai']);$booking->update($d);return back()->with('success','Status booking diperbarui.');}
}
