<?php

namespace Tests\Feature;

use App\Models\Car;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_admin_can_upload_a_car_image(): void
    {
        Storage::fake('public');

        $response = $this->withSession(['is_admin' => true])->post('/admin/mobil', [
            'name' => 'Toyota Test',
            'tag' => 'Upload test',
            'price_per_day' => 400000,
            'rating' => 4.8,
            'transmission' => 'Automatic',
            'seats' => 7,
            'image' => UploadedFile::fake()->createWithContent(
                'avanza.png',
                base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=')
            )->mimeType('image/png'),
        ]);

        $response->assertSessionHas('success');

        $car = \App\Models\Car::where('name', 'Toyota Test')->firstOrFail();
        Storage::disk('public')->assertExists($car->image);
    }

    public function test_booking_page_uses_public_url_for_uploaded_car_image(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('cars/test-car.jpg', 'test image');

        $car = Car::create([
            'name' => 'Toyota Test',
            'slug' => 'toyota-test',
            'price_per_day' => 400000,
            'rating' => 4.8,
            'transmission' => 'Automatic',
            'seats' => 7,
            'image' => 'cars/test-car.jpg',
            'is_available' => true,
        ]);

        $this->get(route('cars.book', $car))
            ->assertOk()
            ->assertSee('src="' . asset('storage/' . $car->image) . '"', false);
    }
}
