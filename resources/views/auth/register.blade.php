@extends('layouts.auth')

@section('title','Register')
@section('subtitle','Buat akun baru')

@section('content')

<form method="POST" action="{{ route('register') }}">
@csrf

<div class="form-group">
    <input type="text" name="name" placeholder="Nama" required>
</div>

<div class="form-group">
    <input type="email" name="email" placeholder="Email" required>
</div>

<div class="form-group">
    <input type="password" id="register_password" name="password" placeholder="Password" required>
    <span class="eye" onclick="togglePassword('register_password', this)">
        @include('auth.partials.eye')
    </span>
</div>

<div class="form-group">
    <input type="password" id="register_confirm" name="password_confirmation" placeholder="Konfirmasi Password" required>
    <span class="eye" onclick="togglePassword('register_confirm', this)">
        @include('auth.partials.eye')
    </span>
</div>

<button type="submit">Register</button>

</form>

@endsection