
@extends('layouts.app')

@section('title', 'Data Mobil — Admin')

@section('content')
<div class="admin-wrap">

    <div class="admin-nav">
        <h2 style="margin-right:auto">Kelola Data Mobil</h2>
        <a href="{{ route('admin.dashboard') }}">Dashboard</a>
        <a href="{{ route('admin.bookings') }}">Data Booking</a>
    </div>

    @push('scripts')
    <script>
        document.getElementById('new-car-image')?.addEventListener('change', function () {
            const preview = document.getElementById('new-car-image-preview');
            const file = this.files[0];

            if (!file) {
                preview.style.display = 'none';
                preview.removeAttribute('src');
                return;
            }

            preview.src = URL.createObjectURL(file);
            preview.style.display = 'block';
        });
    </script>
    @endpush

    {{-- FORM TAMBAH MOBIL --}}
    <div class="admin-card" style="margin-bottom:24px">
        <h3>Tambah Mobil</h3>

        <form method="POST"
              action="{{ route('admin.cars.store') }}"
              enctype="multipart/form-data"
              class="booking-form"
              style="box-shadow:none;padding:0">

            @csrf

            <div class="form-row">
                <label>Nama Mobil
                    <input name="name" required>
                </label>

                <label>Label / Tag
                    <input name="tag">
                </label>
            </div>

            <div class="form-row">
                <label>Harga per Hari
                    <input type="number" name="price_per_day" min="1" required>
                </label>

                <label>Rating
                    <input type="number" name="rating" min="0" max="5"
                           step="0.1" value="4.8">
                </label>
            </div>

            <div class="form-row">
                <label>Transmisi
                    <select name="transmission">
                        <option value="Manual">Manual</option>
                        <option value="Automatic">Automatic</option>
                    </select>
                </label>

                <label>Jumlah Kursi
                    <input type="number" name="seats" min="1" max="20" required>
                </label>
            </div>

            <label>Foto Mobil
                <input type="file" name="image" id="new-car-image"
                       accept="image/jpeg,image/png,image/webp" required>
            </label>

            <img id="new-car-image-preview"
                 alt="Pratinjau foto mobil"
                 style="display:none;width:240px;height:150px;object-fit:cover;border-radius:8px;margin-bottom:12px">

            <small class="muted-text">Format JPG, PNG, WEBP. Maksimal 5 MB.</small>

            <button type="submit" class="btn btn-primary">
                Simpan Mobil
            </button>
        </form>
    </div>

    {{-- DAFTAR MOBIL --}}
    <div class="admin-card">
        <h3>Daftar Mobil</h3>

        <table class="admin-table">
            <thead>
                <tr>
                    <th>Foto</th>
                    <th>Nama</th>
                    <th>Harga/Hari</th>
                    <th>Transmisi</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($cars as $car)
                    <tr>
                        <td>
                            <img
                                src="{{ filter_var($car->image, FILTER_VALIDATE_URL) ? $car->image : asset('storage/' . $car->image) }}"
                                alt="{{ $car->name }}"
                                style="width:100px;height:65px;object-fit:cover;border-radius:8px">
                        </td>

                        <td>{{ $car->name }}</td>

                        <td>Rp{{ number_format($car->price_per_day, 0, ',', '.') }}</td>

                        <td>{{ $car->transmission }}</td>

                        <td>{{ $car->is_available ? 'Aktif' : 'Nonaktif' }}</td>

                        <td>
                            <button type="button" class="btn-small"
                                onclick="document.getElementById('edit-{{ $car->id }}').style.display='block'">
                                Edit
                            </button>

                            <form method="POST"
                                  action="{{ route('admin.cars.destroy', $car) }}"
                                  onsubmit="return confirm('Hapus/nonaktifkan mobil ini?')"
                                  style="margin-top:6px">
                                @csrf
                                @method('DELETE')
                                <button class="btn-small">Hapus</button>
                            </form>
                        </td>
                    </tr>

                    {{-- FORM EDIT MOBIL --}}
                    <tr>
                        <td colspan="6">
                            <div id="edit-{{ $car->id }}"
                                 class="admin-card"
                                 style="display:none;margin:10px 0">

                                <h4>Edit {{ $car->name }}</h4>

                                <form method="POST"
                                      action="{{ route('admin.cars.update', $car) }}"
                                      enctype="multipart/form-data"
                                      class="booking-form"
                                      style="box-shadow:none;padding:0">

                                    @csrf
                                    @method('PUT')

                                    <label>Nama Mobil
                                        <input name="name" value="{{ $car->name }}" required>
                                    </label>

                                    <label>Label / Tag
                                        <input name="tag" value="{{ $car->tag }}">
                                    </label>

                                    <label>Harga per Hari
                                        <input type="number" name="price_per_day"
                                               value="{{ $car->price_per_day }}" min="1" required>
                                    </label>

                                    <label>Rating
                                        <input type="number" name="rating"
                                               value="{{ $car->rating }}" min="0" max="5" step="0.1">
                                    </label>

                                    <label>Transmisi
                                        <select name="transmission">
                                            <option value="Manual" @selected($car->transmission == 'Manual')>Manual</option>
                                            <option value="Automatic" @selected($car->transmission == 'Automatic')>Automatic</option>
                                        </select>
                                    </label>

                                    <label>Jumlah Kursi
                                        <input type="number" name="seats"
                                               value="{{ $car->seats }}" min="1" max="20" required>
                                    </label>

                                    <label>Foto Saat Ini</label>

                                    <img
                                        src="{{ filter_var($car->image, FILTER_VALIDATE_URL) ? $car->image : asset('storage/' . $car->image) }}"
                                        alt="{{ $car->name }}"
                                        style="width:160px;height:100px;object-fit:cover;border-radius:8px">

                                    <label>Ganti Foto Mobil (Opsional)
                                        <input type="file" name="image"
                                               accept="image/jpeg,image/png,image/webp">
                                    </label>

                                    <button type="submit" class="btn btn-primary">
                                        Simpan Perubahan
                                    </button>

                                    <button type="button" class="btn-small"
                                        onclick="document.getElementById('edit-{{ $car->id }}').style.display='none'">
                                        Batal
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="6">Belum ada data mobil.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <p class="muted-text">
            Mobil yang sudah memiliki booking akan dinonaktifkan,
            bukan dihapus permanen.
        </p>
    </div>
</div>
@endsection
