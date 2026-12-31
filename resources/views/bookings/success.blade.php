
@extends('layouts.app')

@section('title', 'Booking Terkirim —  Tepi Sawah')

@section('content')
<section class="section">
    <div class="container" style="max-width:720px;text-align:center">

        <div class="eyebrow muted">PEMESANAN DITERIMA</div>

        <h2>Terima kasih, <em>{{ $booking->name }}.</em></h2>

        <p>
            Permintaan booking Anda berhasil disimpan.
            Silakan konfirmasi pemesanan melalui WhatsApp admin.
        </p>

        <div class="admin-card" style="text-align:left;margin:28px 0">

            <p><b>Kode Booking:</b>
                DE-{{ str_pad($booking->id, 5, '0', STR_PAD_LEFT) }}
            </p>

            <p><b>Nama:</b> {{ $booking->name }}</p>

            <p><b>Nomor HP:</b> {{ $booking->phone }}</p>

            <p><b>Mobil:</b> {{ $booking->car->name }}</p>

            <p><b>Tanggal:</b>
                {{ $booking->start_date->format('d/m/Y') }}
                – {{ $booking->end_date->format('d/m/Y') }}
            </p>

            <p><b>Lokasi:</b> {{ $booking->location }}</p>

            <p><b>Total estimasi:</b>
                Rp{{ number_format($booking->total_price, 0, ',', '.') }}
            </p>

            <p><b>Status:</b> {{ $booking->status }}</p>

        </div>

        @php
            $pesan = "Halo Admin  Garasi Tepi Sawah, saya ingin mengonfirmasi pemesanan mobil.

Kode Booking: DE-" . str_pad($booking->id, 5, '0', STR_PAD_LEFT) . "
Nama: " . $booking->name . "
Nomor HP: " . $booking->phone . "
Mobil: " . $booking->car->name . "
Tanggal Mulai: " . $booking->start_date->format('d/m/Y') . "
Tanggal Selesai: " . $booking->end_date->format('d/m/Y') . "
Lokasi: " . $booking->location . "
Total Estimasi: Rp" . number_format($booking->total_price, 0, ',', '.') . "

Mohon konfirmasi pemesanan saya. Terima kasih.";

            $whatsapp = "https://wa.me/628215373825?text=" . urlencode($pesan);
        @endphp

        <a class="btn btn-primary"
           href="{{ $whatsapp }}"
           target="_blank"
           rel="noopener noreferrer"
           style="background:#25D366;border-color:#25D366;margin-right:8px">
            Konfirmasi via WhatsApp
        </a>

        <a class="btn btn-primary" href="{{ route('home') }}">
            Kembali ke Beranda
        </a>

    </div>
</section>
@endsection
