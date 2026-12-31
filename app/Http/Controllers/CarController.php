<?php
namespace App\Http\Controllers;

use App\Models\Car;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class CarController extends Controller
{
    public function index(Request $request)
    {
        $cars = Car::where('is_available', true)
            ->when($request->q, fn($q, $v) => $q->where('name', 'like', '%' . $v . '%'))
            ->when($request->transmission, fn($q, $v) => $q->where('transmission', $v))
            ->orderBy('name')
            ->get();

        return view('cars.index', compact('cars'));
    }

    public function show(Car $car)
    {
        abort_unless($car->is_available, 404);

        return view('bookings.create', compact('car'));
    }

    public function adminIndex()
    {
        return view('admin.cars', [
            'cars' => Car::latest()->get()
        ]);
    }

    public function store(Request $r)
    {
        $data = $r->validate([
            'name' => 'required|max:120',
            'tag' => 'nullable|max:80',
            'price_per_day' => 'required|integer|min:1',
            'rating' => 'nullable|numeric|min:0|max:5',
            'transmission' => 'required|in:Manual,Automatic',
            'seats' => 'required|integer|min:1|max:20',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120'
        ]);

        $data['slug'] = Str::slug($data['name']) . '-' . Str::random(5);
        $data['is_available'] = true;
        $data['image'] = $r->file('image')->store('cars', 'public');

        Car::create($data);

        return back()->with('success', 'Mobil berhasil ditambahkan.');
    }

    public function update(Request $r, Car $car)
    {
        $data = $r->validate([
            'name' => 'required|max:120',
            'tag' => 'nullable|max:80',
            'price_per_day' => 'required|integer|min:1',
            'rating' => 'nullable|numeric|min:0|max:5',
            'transmission' => 'required|in:Manual,Automatic',
            'seats' => 'required|integer|min:1|max:20',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120'
        ]);

        $data['slug'] = Str::slug($data['name']) . '-' . $car->id;

        if ($r->hasFile('image')) {
            if ($car->image && !filter_var($car->image, FILTER_VALIDATE_URL)) {
                Storage::disk('public')->delete($car->image);
            }

            $data['image'] = $r->file('image')->store('cars', 'public');
        } else {
            unset($data['image']);
        }

        $car->update($data);

        return back()->with('success', 'Data mobil diperbarui.');
    }

    public function destroy(Car $car)
    {
        if ($car->bookings()->exists()) {
            $car->update(['is_available' => false]);
        } else {
            if ($car->image && !filter_var($car->image, FILTER_VALIDATE_URL)) {
                Storage::disk('public')->delete($car->image);
            }

            $car->delete();
        }

        return back()->with('success', 'Mobil berhasil dihapus/dinonaktifkan.');
    }
}
