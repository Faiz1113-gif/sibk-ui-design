@extends('layouts.auth')

@section('title','Reset Password')
@section('subtitle','Masukkan password baru')

@section('content')

@if(session('error'))
<div class="alert-error">
    {{ session('error') }}
</div>
@endif

@if($errors->any())
<div class="alert-error">
    {{ $errors->first() }}
</div>
@endif

<p style="margin-bottom:15px; font-size:14px;">
Reset password untuk: <b>{{ session('reset_email') }}</b>
</p>

<form method="POST" action="{{ route('password.update') }}">
@csrf

<div class="form-group">
    <input type="password" id="reset_password" name="password" placeholder="Password Baru" required>

    <span class="eye" onclick="togglePassword('reset_password', this)">
        @include('auth.partials.eye')
    </span>
</div>

<div class="form-group">
    <input type="password" id="reset_confirm" name="password_confirmation" placeholder="Konfirmasi Password" required>

    <span class="eye" onclick="togglePassword('reset_confirm', this)">
        @include('auth.partials.eye')
    </span>
</div>

<button type="submit">Reset Password</button>

</form>

@endsection