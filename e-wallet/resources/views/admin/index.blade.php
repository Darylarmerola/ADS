@extends('layouts.app')
@section('title','Admin dashboard')
@section('content')
<h1>Administrator dashboard</h1><p class="muted">Overview of demo users and transactions.</p>
<div class="grid"><div class="card"><div class="muted">Registered users</div><div class="balance">{{ $userCount }}</div></div><div class="card"><div class="muted">Transactions</div><div class="balance">{{ $transactionCount }}</div></div></div>
<div class="card"><h2>Users</h2><table><thead><tr><th>Name</th><th>Username</th><th>Email</th><th>Role</th><th class="right">Balance (PHP)</th></tr></thead><tbody>@foreach($users as $user)<tr><td>{{ $user->name }}</td><td>{{ $user->username }}</td><td>{{ $user->email }}</td><td>{{ ucfirst($user->role) }}</td><td class="right">{{ number_format(($user->wallet?->balance_cents ?? 0)/100,2) }}</td></tr>@endforeach</tbody></table>{{ $users->links() }}</div>
@endsection
