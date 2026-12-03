@extends('layouts.app')
@section('title','Admin dashboard')
@section('content')
<h1>Administrator dashboard</h1>
<p class="muted">Overview of demo users and transactions.</p>
<div class="grid"><div class="card">
    <div class="muted">Registered users</div>
    <div class="balance">{{ $userCount }}</div>
</div>
    <div class="card">
        <div class="muted">Transactions</div>
        <div class="balance">{{ $transactionCount }}</div>
    </div>
</div>
<div class="card">
    <h2>Users</h2>
    <div style="overflow-x:auto">
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Gender</th>
                    <th>Age</th>
                    <th>Phone</th>
                    <th>Role</th>
                    <th class="right">Balance (PHP)</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            @foreach($users as $user)
                <tr>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->username }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->gender ?: '—' }}</td>
                    <td>{{ $user->age ?: '—' }}</td>
                    <td>{{ $user->phone ?: '—' }}</td>
                    <td>{{ ucfirst($user->role) }}</td>
                    <td class="right">{{ number_format(($user->wallet?->balance_cents ?? 0)/100,2) }}</td>
                    <td>
                        <div class="actions" style="margin-top:0">
                            <a class="btn secondary" href="{{ route('admin.users.edit',$user) }}">Edit</a>
                            @if($user->id !== auth()->id())
                            <form method="POST" action="{{ route('admin.users.destroy',$user) }}" onsubmit="return confirm('Are you sure you want to delete this account? This cannot be undone.');">
                                @csrf 
                                @method('DELETE')
                                <button type="submit" style="background:#dc2626">Delete</button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
{{ $users->links() }}
</div>
@endsection
