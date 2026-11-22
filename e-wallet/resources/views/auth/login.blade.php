@extends('layouts.app')
@section('title','Login')
@section('content')
<div class="card auth"><h1>Welcome back</h1><p class="muted">Sign in to access your wallet.</p>
    <form method="POST" action="{{ route('login.store') }}">
        @csrf
        <label>Username</label>
            <input name="username" value="{{ old('username') }}" required autocomplete="username">
        <label>Password</label>
            <input type="password" name="password" required autocomplete="current-password">
        <label style="font-weight:400">
            <input style="width:auto" type="checkbox" name="remember" value="1"> Remember me</label>
        <div class="actions"><button type="submit">Login</button><a class="btn secondary" href="{{ route('register') }}">Create account</a></div>
    </form>

@endsection
