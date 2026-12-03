@extends('layouts.app')
@section('title', ucfirst($mode))
@section('content')
<div class="card" style="max-width:620px;margin:auto"><h1>{{ $mode === 'send' ? 'Send money' : ucfirst($mode) }}</h1>
<p class="muted">@if($mode === 'deposit')Add demo funds to your wallet.@elseif($mode === 'withdraw')Withdraw demo funds from your wallet.@else Send demo funds to another registered wallet user.@endif</p>
<form method="POST" action="{{ $mode === 'deposit' ? route('deposit.store') : ($mode === 'withdraw' ? route('withdraw.store') : route('send.store')) }}">
    @csrf
        @if($mode === 'send')
    <label>Recipient username</label><input id="recipient" name="recipient" value="{{ old('recipient', request('recipient')) }}" placeholder="Enter recipient username" required>
    <label>Payment note (optional)</label><input name="note" value="{{ old('note') }}" maxlength="160" placeholder="What is this payment for?">
    @endif
    <label>Amount (PHP)</label><input type="number" name="amount" min="1" max="50000" step="0.01" value="{{ old('amount') }}" required placeholder="0.00">
    <div class="actions"><button type="submit">{{ $mode === 'send' ? 'Review and send' : ucfirst($mode) . ' funds' }}</button><a class="btn secondary" href="{{ route('dashboard') }}">Cancel</a></div>
</form>
@if($mode === 'send')<p class="small muted">For QR payment, scan or upload a QR code on the <a href="{{ route('qr') }}">QR payment page</a>; it will fill the recipient username here.</p>@endif
</div>
@endsection
