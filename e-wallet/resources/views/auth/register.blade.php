@extends('layouts.app')
@section('title','Register')
@section('content')
<div class="card auth"><h1>Create account</h1><p class="muted">Your wallet will be created automatically.</p>
    <form method="POST" action="{{ route('register.store') }}">
        @csrf
        <label>Full name</label>
        <input name="name" value="{{ old('name') }}" required>
        <label>Username</label>
        <input name="username" value="{{ old('username') }}" required>
        <label>Email</label>
        <input type="email" name="email" value="{{ old('email') }}" required>
        <label>Password</label>
        <input type="password" name="password" required>
        <label>Confirm password</label>
        <input type="password" name="password_confirmation" required>
        <div class="actions"><button type="submit">Register</button><a class="btn secondary" href="{{ route('login') }}">Back to login</a></div>
    </form>
</div>
@endsection
