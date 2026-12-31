@extends('layouts.app') @section('title', 'Login Admin — Garasi Tepi Sawah') @section('content')
    <section class="section">
        <div class="container" style="max-width:480px">
            <div class="eyebrow muted">AREA ADMIN</div>
            <h2>Masuk ke <em>dashboard.</em></h2>
            <form class="booking-form" method="post" action="{{ route('admin.login.submit') }}">@csrf<label>Email<input
                        type="email" name="email" required value="{{ old('email') }}"></label><label>Password<input
                        type="password" name="password" required></label>@if($errors->any())
                        <p style="color:#b42318">{{ $errors->first() }}</p>@endif<button class="btn btn-primary submit-btn">Login
                    Admin</button><small class="privacy-note">Akun awal dapat diatur melalui file .env.</small>
            </form>
        </div>
</section>@endsection