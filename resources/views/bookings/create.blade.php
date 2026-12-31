@extends('layouts.app') @section('title', 'Booking Mobil — Garasi Tepi Sawah') @section('content')
    <section class="section booking-section">
        <div class="container booking-layout">
            <div>
                <div class="eyebrow muted">FORM PEMESANAN</div>
                <h2>Pesan mobil <em>pilihanmu.</em></h2>
                <p class="form-intro">Lengkapi data berikut. Admin akan menghubungi Anda untuk konfirmasi ketersediaan dan
                    pembayaran.</p>
                <div class="booking-car"><img
                        src="{{ filter_var($car->image, FILTER_VALIDATE_URL) ? $car->image : asset('storage/' . $car->image) }}"
                        alt="{{ $car->name }}">
                    <div><b>{{ $car->name }}</b><small>{{ $car->transmission }} · {{ $car->seats }}
                            kursi</small><strong>Rp{{ number_format($car->price_per_day, 0, ',', '.') }} / hari</strong></div>
                </div>
            </div>
            <form class="booking-form" action="{{ route('bookings.store', $car) }}" method="post">@csrf<div class="form-row">
                    <label>Nama lengkap<input name="name" required maxlength="100" value="{{ old('name') }}"
                            placeholder="Nama sesuai identitas">@error('name')<small>{{ $message }}</small>@enderror</label><label>Nomor
                        WhatsApp<input name="phone" required type="tel" maxlength="25" value="{{ old('phone') }}"
                            placeholder="08xxxxxxxxxx">@error('phone')<small>{{ $message }}</small>@enderror</label></div>
                <label>Email (opsional)<input name="email" type="email" value="{{ old('email') }}"
                        placeholder="nama@email.com"></label>
                <div class="form-row"><label>Tanggal mulai<input type="date" name="start_date" required
                            min="{{ date('Y-m-d') }}" value="{{ old('start_date') }}"></label><label>Tanggal selesai<input
                            type="date" name="end_date" required min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                            value="{{ old('end_date') }}"></label></div><label>Lokasi pengambilan<select name="location"
                        required>
                        <option value="">Pilih lokasi</option>
                        @foreach(['Yogyakarta', 'Temanggung', 'Semarang', 'Magelang'] as $loc)
                        <option @selected(old('location') === $loc)>{{ $loc }}</option>@endforeach
                    </select></label><label>Catatan<textarea name="notes" rows="3"
                        placeholder="Tulis kebutuhan khusus (opsional)">{{ old('notes') }}</textarea></label><button
                    class="btn btn-primary submit-btn" type="submit">Kirim Permintaan Booking ↗</button><small
                    class="privacy-note">Dengan mengirim formulir, Anda menyetujui untuk dihubungi terkait
                    pemesanan.</small>
            </form>
        </div>
</section>@endsection