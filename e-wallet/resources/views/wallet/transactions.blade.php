@extends('layouts.app')
@section('title','Transaction history')
@section('content')
<h1>Transaction history</h1><p class="muted">All deposits, withdrawals, and transfers on your account.</p>
<div class="card">
    @if($transactions->isEmpty())<p class="muted">No transactions found.</p>
    @else
    <table>
        <thead>
            <tr>
                <th>Type</th>
                <th>Description</th>
                <th>Date</th>
                <th>Status</th>
                <th class="right">Amount</th>
                <th class="right">Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transactions as $t)
            <tr>
                <td>{{ str_replace('_',' ',ucfirst($t->type)) }}</td>
                <td>{{ $t->description ?? '—' }}</td>
                <td>{{ $t->created_at->format('M d, Y h:i A') }}</td>
                <td>{{ ucfirst($t->status) }}</td><td class="right">₱{{ $t->amount }}</td>
                <td class="right">
                    <form method="POST" action="{{ route('transactions.destroy', $t) }}" onsubmit="return confirm('Are you sure you want to delete this transaction from your history?');" style="display:inline">
                    @csrf 
                    @method('DELETE')
                    <button type="submit" style="background:#dc2626;padding:8px 11px;font-size:13px">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>{{ $transactions->links() }}
    @endif
</div>
@endsection
