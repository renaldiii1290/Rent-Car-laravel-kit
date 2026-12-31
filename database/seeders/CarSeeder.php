<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Car;
class CarSeeder extends Seeder
{
    public function run(): void
    {
        Car::where('slug', 'hi ace')->update(['slug' => 'hi-ace']);

        $cars = [
            ['slug' => 'toyota-avanza', 'name' => 'Toyota Avanza', 'tag' => 'Pilihan keluarga', 'price_per_day' => 350000, 'rating' => 4.9, 'transmission' => 'Manual', 'seats' => 7, 'image' => 'https://images.unsplash.com/photo-1621007947382-bb3c3994e3fb?auto=format&fit=crop&w=1000&q=80'],
            ['slug' => 'hi-ace', 'name' => 'Hi-Ace', 'tag' => 'Favorit', 'price_per_day' => 450000, 'rating' => 4.8, 'transmission' => 'Automatic', 'seats' => 5, 'image' => 'https://images.unsplash.com/photo-1606152421802-db97b9c7a11b?auto=format&fit=crop&w=1000&q=80'],
            ['slug' => 'mitsubishi-pajero', 'name' => 'Mitsubishi Pajero Sport', 'tag' => 'Premium', 'price_per_day' => 850000, 'rating' => 5.0, 'transmission' => 'Automatic', 'seats' => 7, 'image' => 'https://images.unsplash.com/photo-1519641471654-76ce0107ad1b?auto=format&fit=crop&w=1000&q=80'],
            ['slug' => 'toyota-innova', 'name' => 'Toyota Innova Zenix', 'tag' => 'Nyaman & lega', 'price_per_day' => 700000, 'rating' => 4.9, 'transmission' => 'Automatic', 'seats' => 7, 'image' => 'https://images.unsplash.com/photo-1617469767053-d3b523a0b982?auto=format&fit=crop&w=1000&q=80'],
            ['slug' => 'suzuki-xl7', 'name' => 'Suzuki XL7', 'tag' => 'Hemat & tangguh', 'price_per_day' => 400000, 'rating' => 4.7, 'transmission' => 'Manual', 'seats' => 7, 'image' => 'https://images.unsplash.com/photo-1533473359331-0135ef1b58bf?auto=format&fit=crop&w=1000&q=80'],
            ['slug' => 'toyota-fortuner', 'name' => 'Toyota Fortuner', 'tag' => 'Luxury', 'price_per_day' => 900000, 'rating' => 4.9, 'transmission' => 'Automatic', 'seats' => 7, 'image' => 'https://images.unsplash.com/photo-1519245659620-e859806a8d3b?auto=format&fit=crop&w=1000&q=80']
        ];
        foreach ($cars as $car) {
            Car::updateOrCreate(['slug' => $car['slug']], $car + ['is_available' => true]);
        }
    }
}
