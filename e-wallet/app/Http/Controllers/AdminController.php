<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Transaction;

class AdminController extends Controller
{
    public function index()
    {
        // The can:admin middleware checks the user's role before this page loads.
        abort_unless(auth()->user()->role === 'admin', 403);
        $userCount = User::count();
        $transactionCount = Transaction::count();
        $users = User::with('wallet')->latest()->paginate(15);
        return view('admin.index', compact('userCount', 'transactionCount', 'users'));
    }
}
