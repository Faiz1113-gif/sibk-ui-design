<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>

    <!-- CSS TANPA VITE -->
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">

    <!-- FONT -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
</head>

<body>

<div class="bubble"></div>
<div class="bubble"></div>
<div class="bubble"></div>

<div class="container">

    <div class="left">
        <img src="{{ asset('images/logo.png') }}" alt="Logo">
    </div>

    <div class="right">
        <h2>@yield('title')</h2>
        <small>@yield('subtitle')</small>

        <!-- ALERT -->
        @if(session('error'))
            <div class="alert alert-error">
                {{ session('error') }}
            </div>
        @endif

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-error">
                {{ $errors->first() }}
            </div>
        @endif

        @yield('content')

    </div>

</div>

<!-- JS DI BAWAH BIAR CEPAT LOAD -->
<script src="{{ asset('js/auth.js') }}"></script>

</body>
</html>