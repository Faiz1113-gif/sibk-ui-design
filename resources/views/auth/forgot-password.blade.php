@extends('layouts.auth')

@section('title','Forgot Password')
@section('subtitle','Masukkan email anda')

@section('content')

<form method="POST" action="{{ route('password.email') }}">
@csrf

<div class="form-group">
    <input type="email" name="email" placeholder="Email" required>
</div>

<button type="submit">Kirim Link Reset</button>

</form>

@endsection