@extends('layouts.app')
@section('title','Edit account')
@section('content')
<div class="card" style="max-width:650px"><h1>Edit Account</h1><p class="muted">Update this user's account information.</p>
<form method="POST" action="{{ route('admin.users.update', $user) }}">
    @csrf @method('PUT')
    <label>Full name</label><input name="name" value="{{ old('name',$user->name) }}" required>
    <label>Username</label><input name="username" value="{{ old('username',$user->username) }}" required>
    <label>Email</label><input type="email" name="email" value="{{ old('email',$user->email) }}" required>
    <label>Gender</label><select name="gender" required><option value="">Select gender</option>@foreach(['Male','Female','Other','Prefer not to say'] as $gender)<option value="{{ $gender }}" @selected(old('gender',$user->gender) === $gender)>{{ $gender }}</option>@endforeach</select>
    <label>Age</label><input type="number" name="age" min="13" max="120" value="{{ old('age',$user->age) }}" required>
    <label>Phone number</label><input type="tel" name="phone" value="{{ old('phone',$user->phone) }}" placeholder="09XXXXXXXXX" pattern="09[0-9]{9}" maxlength="11" inputmode="numeric" required>
    <label>Account role</label><select name="role" required><option value="user" @selected(old('role',$user->role) === 'user')>User</option><option value="admin" @selected(old('role',$user->role) === 'admin')>Admin</option></select>
    <div class="actions"><button type="submit">Save changes</button><a class="btn secondary" href="{{ route('admin') }}">Cancel</a></div>
</form></div>
@endsection
