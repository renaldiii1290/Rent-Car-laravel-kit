@extends('layouts.app') @section('title', 'Data Booking — Admin') @section('content')
    <div class="admin-wrap">
        <div class="admin-nav">
            <h2 style="margin-right:auto">Data Booking</h2>
            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
            <a href="{{ route('admin.cars') }}">Data Mobil</a>
        </div>
        <div class="admin-card">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Penyewa</th>
                        <th>Mobil</th>
                        <th>Tanggal</th>
                        <th>Total</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>@forelse($bookings as $b)
                    <tr>
                        <td>DE-{{ str_pad($b->id, 5, '0', STR_PAD_LEFT) }}</td>
                        <td>{{ $b->name }}<br>{{ $b->phone }}</td>
                        <td>{{ $b->car->name }}</td>
                        <td>{{ $b->start_date->format('d/m/Y') }} – {{ $b->end_date->format('d/m/Y') }}</td>
                        <td>Rp{{ number_format($b->total_price, 0, ',', '.') }}</td>
                        <td>
                            <form method="post" action="{{ route('admin.bookings.status', $b) }}">@csrf
                                @method('PATCH')<select name="status"
                                    onchange="this.form.submit()">@foreach(['Menunggu', 'Dikonfirmasi', 'Ditolak', 'Selesai'] as $s)
                                    <option @selected($b->status === $s)>{{ $s }}</option>@endforeach
                                </select></form>
                        </td>
                        
                </tr>@empty<tr>
                        <td colspan="6">Belum ada pemesanan.</td>
                    </tr>@endforelse
                </tbody>
            </table>
        </div>
</div>@endsection
