@extends('layouts.app') @section('title', 'Garasi Tepi Sawah — Rental Mobil Premium') @section('content')
    <main>
        <section class="hero" id="home">
            <div class="hero-glow"></div>
            <div class="container hero-grid">
                <div class="hero-copy">
                    <div class="eyebrow"><span class="eyebrow-dot"></span> RENTAL MOBIL UNTUK PERJALANANMU</div>
                    <h1>Pilihan kendaraan Travel<br>untuk perjalanan<br><em>yang lebih nyaman.</em></h1>
                    <p class="hero-desc">yang sesuai dengan kebutuhan Anda. Pilihan terawat, proses
                        pemesanan sederhana, dan informasi harga yang jelas.</p>
                    <div class="hero-actions"><a class="btn btn-primary" href="{{ route('cars.index') }}">Jelajahi Mobil
                            <span>↗</span></a><a class="text-link" href="#how"><span class="play">▶</span> Cara menyewa</a>
                    </div>
                    <div class="hero-proof">
                        <div class="avatar-stack"><i>R</i><i>A</i><i>D</i><i>+</i></div>
                        <div><strong>Perjalanan lebih mudah</strong><small>Layanan Travel terpercaya</small></div>
                        <div class="proof-divider"></div>
                        <div class="rating"><b>★★★★★</b><small>Mobil terawat</small></div>
                    </div>
                </div>
                <div class="hero-visual">
                    <div class="hero-image-wrap"><img
                            src="https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?auto=format&fit=crop&w=1300&q=85"
                            alt="Mobil premium"></div>
                    <div class="floating-card card-top"><span class="float-icon">✦</span>
                        <div><b>Perjalanan nyaman</b><small>Mobil terawat & bersih</small></div>
                    </div>
                    <div class="floating-card card-bottom">
                        <div class="mini-car">🚘</div>
                        <div><b>Sudah Include Driver</b><small>Per hari, tanpa ribet</small></div>
                    </div>
                    <div class="hero-index">01 <span>/ 04</span></div>
                </div>
            </div>
        </section>
        <section class="section cars-section" id="cars">
            <div class="container">
                <div class="section-heading">
                    <div>
                        <div class="eyebrow muted">PILIHAN TERBAIK UNTUKMU</div>
                        <h2>Temukan mobil <em>favoritmu.</em></h2>
                    </div><a href="{{ route('cars.index') }}" class="view-all">Lihat semua mobil <span>↗</span></a>
                </div>
                <div class="car-grid">@forelse($featuredCars as $car)
                    <article class="car-card">
                        <div class="car-photo"><span class="car-tag">{{ $car->tag }}</span><img
                                src="{{ filter_var($car->image, FILTER_VALIDATE_URL) ? $car->image : asset('storage/' . $car->image) }}"
                                alt="{{ $car->name }}"></div>
                        <div class="car-info">
                            <div class="car-title-row">
                                <h3>{{ $car->name }}</h3><span class="car-rating">★
                                    {{ number_format($car->rating, 1) }}</span>
                            </div>
                            <div class="car-meta"><span>⚙ {{ $car->transmission }}</span><span>♙ {{ $car->seats }}
                                    Kursi</span><span>❄ AC</span></div>
                            <div class="car-price-row">
                                <div><strong>Rp{{ number_format($car->price_per_day, 0, ',', '.') }}</strong><small>/
                                        hari</small></div><a class="round-arrow" href="{{ route('cars.book', $car) }}">↗</a>
                            </div>
                        </div>
                </article>@empty<p>Belum ada mobil tersedia.</p>@endforelse
                </div>
            </div>
        </section>
        <section class="benefits-section" id="benefits">
            <div class="container benefits-grid">
                <div class="benefits-copy">
                    <div class="eyebrow">LAYANAN TERBAIK</div>
                    <h2>Rental mobil yang<br>mengutamakan <em>kenyamanan.</em></h2>
                    <p>Kami ingin setiap perjalanan terasa lebih mudah sejak pertama kali kamu memesan.</p><a href="#how"
                        class="btn btn-light">Kenali layanan kami <span>↗</span></a>
                </div>
                <div class="benefit-list">
                    <div class="benefit-item"><span class="benefit-icon">✧</span>
                        <div>
                            <h3>Mobil selalu prima</h3>
                            <p>Setiap kendaraan diperiksa dan dibersihkan sebelum digunakan.</p>
                        </div><b>01</b>
                    </div>
                    <div class="benefit-item"><span class="benefit-icon">₨</span>
                        <div>
                            <h3>Harga transparan</h3>
                            <p>Informasi biaya jelas sejak awal, tanpa biaya tersembunyi.</p>
                        </div><b>02</b>
                    </div>
                    <div class="benefit-item"><span class="benefit-icon">◷</span>
                        <div>
                            <h3>Booking praktis</h3>
                            <p>Pesan mobil kapan saja melalui proses yang sederhana.</p>
                        </div><b>03</b>
                    </div>
                    <div class="benefit-item"><span class="benefit-icon">♡</span>
                        <div>
                            <h3>Layanan bersahabat</h3>
                            <p>Tim kami siap membantu kebutuhan perjalananmu.</p>
                        </div><b>04</b>
                    </div>
                </div>
            </div>
        </section>
        <section class="section how-section" id="how">
            <div class="container">
                <div class="center-heading">
                    <div class="eyebrow muted">MUDAH DALAM 3 LANGKAH</div>
                    <h2>Mulai perjalananmu <em>di sini.</em></h2>
                    <p>Tidak perlu proses yang rumit. Pilih, pesan, lalu berangkat.</p>
                </div>
                <div class="steps-grid">
                    <div class="step"><span>01</span>
                        <div class="step-icon">⌕</div>
                        <h3>Pilih mobil</h3>
                        <p>Temukan kendaraan yang sesuai dengan kebutuhan dan perjalananmu.</p>
                    </div>
                    <div class="step"><span>02</span>
                        <div class="step-icon">▤</div>
                        <h3>Isi data booking</h3>
                        <p>Tentukan tanggal sewa dan lengkapi informasi pemesanan.</p>
                    </div>
                    <div class="step"><span>03</span>
                        <div class="step-icon">↗</div>
                        <h3>Konfirmasi & jalan</h3>
                        <p>Tim kami akan menghubungi untuk konfirmasi pesananmu.</p>
                    </div>
                </div>
            </div>
        </section>
        <section class="final-cta">
            <div class="container cta-inner">
                <div>
                    <div class="eyebrow">SIAP UNTUK PETUALANGAN BERIKUTNYA?</div>
                    <h2>Rencanakan perjalanan.<br><em>Kami siapkan kendaraannya.</em></h2>
                </div><a href="{{ route('cars.index') }}" class="btn btn-primary">Pilih mobil sekarang <span>↗</span></a>
            </div>
        </section>
</main>@endsection