@extends('layouts.app')
@section('title','Dashboard')
@section('content')
<h1>Hello, {{ auth()->user()->name }}!</h1><p class="muted">Here is your wallet overview.</p>
    <div class="card"><div class="muted">Available balance</div>
        <div class="balance">₱{{ $wallet->balance }}</div>
            <div class="muted small">Wallet currency: {{ $wallet->currency }} · Demo balance only</div>
                <div class="actions">
                <a class="btn" href="{{ route('deposit') }}">＋ Deposit</a>
                <a class="btn secondary" href="{{ route('withdraw') }}">Withdraw</a>
                <a class="btn secondary" href="{{ route('send') }}">Send money</a><a class="btn dark" href="{{ route('qr') }}">QR payment</a></div>
            </div>
    <div class="card"><h2>Recent transactions</h2>@if($transactions->isEmpty())<p class="muted">No transactions yet.</p>@else<table><thead><tr><th>Type</th><th>Date</th><th class="right">Amount</th></tr></thead><tbody>@foreach($transactions as $transaction)<tr><td>{{ str_replace('_',' ',ucfirst($transaction->type)) }}</td><td>{{ $transaction->created_at->format('M d, Y h:i A') }}</td><td class="right">₱{{ $transaction->amount }}</td></tr>@endforeach</tbody></table><p><a href="{{ route('transactions') }}">View all transactions →</a></p>@endif</div>
@endsection
