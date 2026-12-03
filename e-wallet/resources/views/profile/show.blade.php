@extends('layouts.app')
@section('title','My profile')
@section('content')
<div class="card" style="max-width:1000px; align-content: center;" >
    <h1>My Profile</h1><p class="muted">Your account information.</p>
    <p><strong>Full name:</strong> {{ $user->name }}</p>
    <p><strong>Username:</strong> {{ $user->username }}</p>
    <p><strong>Email:</strong> {{ $user->email }}</p>
    <p><strong>Gender:</strong> {{ $user->gender ?: 'Not provided' }}</p>
    <p><strong>Age:</strong> {{ $user->age ?: 'Not provided' }}</p>
    <p><strong>Phone number:</strong> {{ $user->phone ?: 'Not provided' }}</p>
    <p><strong>Account role:</strong> {{ ucfirst($user->role) }}</p>
    <p><strong>Member since:</strong> {{ $user->created_at->format('F d, Y') }}</p>
    <div class="actions"><a class="btn" href="{{ route('profile.edit') }}">Edit Profile</a></div>
</div>
@endsection
