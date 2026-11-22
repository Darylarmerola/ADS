@extends('layouts.app')
@section('title','My profile')
@section('content')
<div class="card" style="max-width:650px"><h1>My information</h1><p class="muted">Update your account details.</p>
<form method="POST" action="{{ route('profile.update') }}">
    @csrf 
    @method('PUT')
    <label>Full name</label>
        <input name="name" value="{{ old('name',$user->name) }}" required>
    <label>Username</label>
        <input name="username" value="{{ old('username',$user->username) }}" required>
    <label>Email</label>
        <input type="email" name="email" value="{{ old('email',$user->email) }}" required>
    <label>Phone number</label>
        <input name="phone" value="{{ old('phone',$user->phone) }}">
    <div class="actions"><button type="submit">Save changes</button></div>
</form>
<hr style="border:0;border-top:1px solid #e5eaf2;margin:22px 0"><p><strong>Account role:</strong> {{ ucfirst($user->role) }}</p><p><strong>Member since:</strong> {{ $user->created_at->format('F d, Y') }}</p></div>
@endsection
