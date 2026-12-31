<?php
namespace App\Http\Controllers;
use App\Models\Car;
class HomeController extends Controller
{
    public function index()
    {
        $featuredCars = Car::where('is_available', true)->latest()->take(3)->get();
        return view('home', compact('featuredCars'));
    }
}
