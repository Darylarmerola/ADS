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
        <label>Gender</label>
        <select name="gender" required><option value="">Select gender</option>@foreach(['Male','Female','Other','Prefer not to say'] as $gender)<option value="{{ $gender }}" @selected(old('gender') === $gender)>{{ $gender }}</option>@endforeach</select>
        <label>Age</label>
        <input type="number" name="age" min="13" max="120" value="{{ old('age') }}" required>
        <label>Phone number</label>
        <input type="tel" name="phone" value="{{ old('phone') }}" placeholder="09XXXXXXXXX" pattern="09[0-9]{9}" maxlength="11" inputmode="numeric" required>
        <p class="muted small">Use a Philippine mobile number (11 digits, starting with 09).</p>
        <label>Password</label>
        <input type="password" name="password" required>
        <label>Confirm password</label>
        <input type="password" name="password_confirmation" required>
        <div class="actions"><button type="submit">Register</button><a class="btn secondary" href="{{ route('login') }}">Back to login</a></div>
    </form>
</div>
@endsection
