<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', ' GarasiTepi Sawah — Rental Mobil')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
  <link rel="stylesheet" href="/assets/css/style.css">
    <style>
        .flash {
            padding: 14px 18px;
            background: #eaf6ef;
            color: #17633b;
            border-radius: 10px;
            margin: 15px 0
        }

        .form-control {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #dce1e8;
            border-radius: 8px;
            font: inherit;
            margin: 7px 0 15px
        }

        .booking-form label {
            display: block;
            font-weight: 600
        }

        .admin-wrap {
            max-width: 1100px;
            margin: 50px auto;
            padding: 0 22px
        }

        .admin-nav {
            display: flex;
            gap: 18px;
            align-items: center;
            margin-bottom: 30px;
            flex-wrap: wrap
        }

        .admin-nav a {
            color: #172b4d;
            text-decoration: none
        }

        .admin-table {
            width: 100%;
            border-collapse: collapse;
            background: white
        }

        .admin-table th,
        .admin-table td {
            padding: 13px;
            border-bottom: 1px solid #e7eaf0;
            text-align: left
        }

        .admin-table input,
        .admin-table select {
            max-width: 160px;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 6px
        }

        .admin-card {
            background: white;
            padding: 24px;
            border: 1px solid #e7eaf0;
            border-radius: 14px
        }

        .admin-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 18px
        }

        .admin-grid h2 {
            font-size: 30px;
            margin: 8px 0
        }

        .btn-small {
            padding: 8px 12px;
            border: 0;
            border-radius: 6px;
            background: #172b4d;
            color: white;
            cursor: pointer
        }

        .muted-text {
            color: #697586
        }

        .filter-row input,
        .filter-row select {
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px
        }

        .booking-layout {
            align-items: start
        }

        .booking-form {
            background: white;
            padding: 28px;
            border-radius: 14px;
            box-shadow: 0 10px 40px #13294b12
        }

        .booking-form input,
        .booking-form select,
        .booking-form textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #dce1e8;
            border-radius: 8px;
            margin: 7px 0 15px;
            font: inherit
        }

        .booking-form .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px
        }

        @media(max-width:650px) {
            .booking-form .form-row {
                grid-template-columns: 1fr
            }

            .admin-table {
                font-size: 12px;
                display: block;
                overflow-x: auto
            }
        }
    </style>
</head>

<body>
    <header class="site-header">
        <nav class="nav container"><a class="brand" href="{{ route('home') }}"><span class="brand-mark">D</span>
                <span class="brand-name">Garasi <span>Tepi Sawah.</span></span></a><button class="menu-toggle" id="menuToggle"
                aria-label="Buka navigasi"><span></span><span></span><span></span></button>
            <div class="nav-links" id="navLinks"><a href="{{ route('home') }}#home">Beranda</a><a
                    href="{{ route('cars.index') }}">Pilihan Mobil</a><a
                    href="{{ route('home') }}#benefits">Keunggulan</a><a href="{{ route('home') }}#how">Cara Sewa</a>
            </div><a class="nav-cta" href="{{ route('cars.index') }}">Pesan Sekarang <span>↗</span></a>
        </nav>
    </header>
    @if(session('success'))
        <div class="container">
            <div class="flash">{{ session('success') }}</div>
    </div>@endif
    @yield('content')
    <footer class="footer">
        <div class="container footer-inner"><a class="brand brand-footer" href="{{ route('home') }}"><span
                    class="brand-mark">D</span> <span class="brand-name">Garasi <span>Tepi Sawah.</span></span></a>
            <p>Perjalanan nyaman dimulai dari sini.</p><small>© {{ date('Y') }}  Tepi Sawah Rental. Dibuat untuk
                perjalanan yang lebih baik.</small>
        </div>
    </footer>
   <script src="/assets/js/app.js"></script>
</body>

</html>