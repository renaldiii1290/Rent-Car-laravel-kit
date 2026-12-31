@extends('layouts.app') @section('title', 'Daftar Mobil —Garasi Tepi Sawah') @section('content')
    <section class="section cars-section listing">
        <div class="container">
            <div class="eyebrow muted"> GARASI TEPI SAWAH</div>
            <h2>Pilihan mobil <em>untukmu.</em></h2>
            <form class="filter-row" method="get">
                <input name="q" value="{{ request('q') }}" type="search" placeholder="Cari nama mobil...">
                <select name="transmission">
                    <option value="">Semua transmisi</option>
                    <option value="Manual" @selected(request('transmission') === 'Manual')>Manual</option>
                    <option value="Automatic" @selected(request('transmission') === 'Automatic')>Automatic</option>
                </select>
                <button class="btn btn-dark" type="submit">Cari</button>
            </form>
            <div class="car-grid">@forelse($cars as $car)
                <article class="car-card">
                    <div class="car-photo">
                        <span class="car-tag">{{ $car->tag }}</span>
                        <img src="{{ filter_var($car->image, FILTER_VALIDATE_URL) ? $car->image : asset('storage/' . $car->image) }}"
                            alt="{{ $car->name }}">
                    </div>
                    <div class="car-info">
                        <div class="car-title-row">
                            <h3>{{ $car->name }}</h3>
                            <span class="car-rating">★ {{ number_format($car->rating, 1) }}</span>
                        </div>
                        <div class="car-meta">
                            <span>⚙ {{ $car->transmission }}</span>
                            <span>♙ {{ $car->seats }} Kursi</span>
                            <span>❄ AC</span>
                        </div>
                        <div class="car-price-row">
                            <div><strong>Rp{{ number_format($car->price_per_day, 0, ',', '.') }}</strong><small>/
                                    hari</small>
                            </div><a class="round-arrow" href="{{ route('cars.book', $car) }}">↗</a>
                        </div>
                    </div>
            </article>@empty<p>Mobil tidak ditemukan.</p>@endforelse
            </div>
        </div>
</section>@endsection