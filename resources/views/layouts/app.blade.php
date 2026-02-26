<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>@yield('title')</title>

<link rel="stylesheet" href="{{ asset('css/app.css') }}">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

</head>

<body>

<div class="sidebar">

    <img src="{{ asset('images/logo.png') }}" alt="Logo">

    <a href="/dashboard" class="active">Dashboard</a>
    <a href="#">Data Siswa</a>
    <a href="#">Pelanggaran</a>
    <a href="#">Jadwal Konseling</a>
    <a href="#">Catatan Kasus</a>
    <a href="#">Laporan</a>
    <a href="/logout">Logout</a>

</div>

<div class="main">

    <div class="navbar">
        <h1>@yield('page-title')</h1>

        <div class="profile">
            <svg viewBox="0 0 24 24">
                <path d="M12 12c2.7 0 5-2.3 5-5s-2.3-5-5-5-5 
                2.3-5 5 2.3 5 5 5zm0 2c-3.3 
                0-10 1.7-10 5v3h20v-3c0-3.3-6.7-5-10-5z"/>
            </svg>
            <span>Admin SIBK</span>
        </div>
    </div>

    @yield('content')

</div>

@yield('scripts')

</body>
</html>