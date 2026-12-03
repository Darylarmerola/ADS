<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Transaction;
use App\Models\PaymentMethod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class WalletController extends Controller
{
    public function index(Request $request)
    {
        $wallet = $request->user()->wallet()->firstOrCreate([], ['balance_cents' => 0, 'currency' => 'PHP']);
        $transactions = $request->user()->transactions()->latest()->take(6)->get();
        return view('wallet.dashboard', compact('wallet', 'transactions'));
    }

    public function showDeposit() { return view('wallet.form', ['mode' => 'deposit']); }
    public function showWithdraw() { return view('wallet.form', ['mode' => 'withdraw']); }
    public function showSend() { return view('wallet.form', ['mode' => 'send']); }

    public function deposit(Request $request)
    {
        $data = $request->validate(['amount' => ['required', 'numeric', 'min:1', 'max:50000']]);
        $cents = (int) round($data['amount'] * 100);
        DB::transaction(function () use ($request, $cents) {
            $wallet = $request->user()->wallet()->lockForUpdate()->firstOrFail();
            $wallet->increment('balance_cents', $cents);
            $this->record($request->user()->id, $wallet->id, 'deposit', $cents, ' Wallet deposit');
        });
        return redirect()->route('dashboard')->with('success', 'Deposit added successfully.');
    }

    public function withdraw(Request $request)
    {
        $data = $request->validate(['amount' => ['required', 'numeric', 'min:1', 'max:50000']]);
        $cents = (int) round($data['amount'] * 100);
        DB::transaction(function () use ($request, $cents) {
            $wallet = $request->user()->wallet()->lockForUpdate()->firstOrFail();
            if ($wallet->balance_cents < $cents) abort(422, 'Insufficient wallet balance.');
            $wallet->decrement('balance_cents', $cents);
            $this->record($request->user()->id, $wallet->id, 'withdrawal', $cents, ' Wallet withdrawal');
        });
        return redirect()->route('dashboard')->with('success', 'Withdrawal recorded.');
    }

    public function send(Request $request)
    {
        $data = $request->validate([
            'recipient' => ['required', 'string', 'exists:users,username'],
            'amount' => ['required', 'numeric', 'min:1', 'max:50000'],
            'note' => ['nullable', 'string', 'max:160'],
        ]);
        $recipient = User::where('username', $data['recipient'])->firstOrFail();
        if ($recipient->id === $request->user()->id) return back()->withErrors(['recipient' => 'You cannot send money to yourself.'])->withInput();
        $cents = (int) round($data['amount'] * 100);

        // Lock both wallets in a consistent order to reduce transfer race conditions.
        DB::transaction(function () use ($request, $recipient, $cents, $data) {
            $ids = [$request->user()->id, $recipient->id]; sort($ids);
            $wallets = \App\Models\Wallet::whereIn('user_id', $ids)->orderBy('user_id')->lockForUpdate()->get()->keyBy('user_id');
            $senderWallet = $wallets[$request->user()->id] ?? null;
            $receiverWallet = $wallets[$recipient->id] ?? null;
            if (!$senderWallet || !$receiverWallet) abort(422, 'A wallet could not be found.');
            if ($senderWallet->balance_cents < $cents) {
                throw ValidationException::withMessages([
                    'amount' => 'Insufficient wallet balance. Please deposit money or enter a smaller amount.',
                ]);
            }
            $senderWallet->decrement('balance_cents', $cents);
            $receiverWallet->increment('balance_cents', $cents);
            $reference = (string) Str::uuid();
            Transaction::create(['wallet_id' => $senderWallet->id, 'user_id' => $request->user()->id, 'related_user_id' => $recipient->id, 'type' => 'transfer_sent', 'amount_cents' => $cents, 'status' => 'completed', 'reference' => $reference, 'description' => $data['note'] ?? 'Money sent']);
            Transaction::create(['wallet_id' => $receiverWallet->id, 'user_id' => $recipient->id, 'related_user_id' => $request->user()->id, 'type' => 'transfer_received', 'amount_cents' => $cents, 'status' => 'completed', 'reference' => $reference, 'description' => $data['note'] ?? 'Money received']);
        });
        return redirect()->route('dashboard')->with('success', 'Money sent successfully.');
    }

    private function record(int $userId, int $walletId, string $type, int $cents, string $description): void
    {
        Transaction::create(['wallet_id' => $walletId, 'user_id' => $userId, 'type' => $type, 'amount_cents' => $cents, 'status' => 'completed', 'reference' => (string) Str::uuid(), 'description' => $description]);
    }

    public function transactions(Request $request)
    {
        $transactions = $request->user()->transactions()->with('relatedUser')->latest()->paginate(15);
        return view('wallet.transactions', compact('transactions'));
    }

    public function destroyTransaction(Request $request, Transaction $transaction)
    {
        // Users may delete only their own history entries.
        abort_unless((int) $transaction->user_id === (int) $request->user()->id, 403);

        // This removes the history entry only; it does not alter the wallet balance
        // or the other party's separate transfer-history entry.
        $transaction->delete();

        return redirect()->route('transactions')->with('success', 'Transaction removed from your history.');
    }

    public function qr(Request $request)
    {
        // QR payload identifies a recipient only; never place a balance or password in it.
        $payload = 'EWALLET:' . $request->user()->username;
        $qrCode = class_exists(\SimpleSoftwareIO\QrCode\Facades\QrCode::class)
            ? \SimpleSoftwareIO\QrCode\Facades\QrCode::size(260)->margin(2)->generate($payload)
            : null;
        return view('wallet.qr', compact('payload', 'qrCode'));
    }

}
