<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request; use Illuminate\Support\Facades\Hash;
class AdminAuthController extends Controller {
 public function form(){return view('admin.login');}
 public function login(Request $r){$d=$r->validate(['email'=>'required|email','password'=>'required']);if($d['email']===env('ADMIN_EMAIL','renaldyatto9@gmail.com') && Hash::check($d['password'],Hash::make(env('ADMIN_PASSWORD','ayam123')))){ $r->session()->regenerate();$r->session()->put('is_admin',true);return redirect()->route('admin.dashboard');}return back()->withErrors(['email'=>'Email atau password tidak sesuai.'])->onlyInput('email');}
 public function logout(Request $r){$r->session()->invalidate();$r->session()->regenerateToken();return redirect()->route('admin.login');}
 public function dashboard(){return view('admin.dashboard',['carCount'=>\App\Models\Car::count(),'bookingCount'=>\App\Models\Booking::count(),'pendingCount'=>\App\Models\Booking::where('status','Menunggu')->count()]);}
}
