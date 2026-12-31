@extends('layouts.app') @section('title', 'Dashboard Admin — tepisawah') @section('content')
    <div class="admin-wrap">
        <div class="admin-nav">
            <h2 style="margin-right:auto">Dashboard -Garasi Tepi Sawah</h2><a href="{{ route('admin.cars') }}">Data Mobil</a><a
                href="{{ route('admin.bookings') }}">Data Booking</a>
            <form method="post" action="{{ route('admin.logout') }}">@csrf<button class="btn-small">Keluar</button></form>
        </div>
        <div class="admin-grid">
            <div class="admin-card"><span class="muted-text">Total Mobil</span>
                <h2>{{ $carCount }}</h2>
            </div>
            <div class="admin-card"><span class="muted-text">Total Booking</span>
                <h2>{{ $bookingCount }}</h2>
            </div>
            <div class="admin-card"><span class="muted-text">Menunggu Konfirmasi</span>
                <h2>{{ $pendingCount }}</h2>
            </div>
        </div>
        <p class="muted-text" style="margin-top:24px">Gunakan menu di atas untuk mengelola data mobil dan permintaan
            penyewaan.</p>
</div>@endsection