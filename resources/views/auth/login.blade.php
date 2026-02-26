@extends('layouts.auth')

@section('title','Login')
@section('subtitle','Masuk ke akun anda')

@section('content')

<form method="POST" action="{{ route('login.post') }}">
@csrf

<div class="form-group">
    <input type="email" name="email" placeholder="Email" required>
</div>

<div class="form-group">
    <input type="password" id="login_password" name="password" placeholder="Password" required>

    <span class="eye" onclick="togglePassword('login_password', this)">
        @include('auth.partials.eye')
    </span>
</div>

<!-- LUPA PASSWORD -->
<div style="text-align:right; margin-bottom:15px;">
    <a href="{{ route('password.request') }}" style="font-size:14px;">
        Lupa password?
    </a>
</div>

<button type="submit">Login</button>

<!-- REGISTER -->
<div style="text-align:center; margin-top:20px;">
    <span style="font-size:14px;">Belum punya akun?</span>
    <a href="{{ route('register') }}" style="font-weight:600;">
        Daftar disini
    </a>
</div>

</form>

@endsection