<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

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

    // Show the account-editing form for the selected user.
    public function editUser(User $user)
    {
        abort_unless(auth()->user()->role === 'admin', 403);
        return view('admin.edit-user', compact('user'));
    }

    // Only administrators can update account details and roles.
    public function updateUser(Request $request, User $user)
    {
        abort_unless(auth()->user()->role === 'admin', 403);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'username' => ['required', 'alpha_dash', 'min:3', 'max:30', Rule::unique('users')->ignore($user->id)],
            'email' => ['required', 'email', 'max:150', Rule::unique('users')->ignore($user->id)],
            'phone' => ['required', 'regex:/^09[0-9]{9}$/', Rule::unique('users')->ignore($user->id)],
            'gender' => ['required', 'in:Male,Female,Other,Prefer not to say'],
            'age' => ['required', 'integer', 'min:13', 'max:120'],
            'role' => ['required', 'in:admin,user'],
        ]);

        $user->update($data);
        return redirect()->route('admin')->with('success', 'Account updated successfully.');
    }

    // Administrators may delete accounts, but cannot delete their own account
    // or remove the final administrator from the system.
    public function destroyUser(User $user)
    {
        abort_unless(auth()->user()->role === 'admin', 403);
        abort_if($user->id === auth()->id(), 403, 'You cannot delete your own account.');
        if ($user->role === 'admin' && User::where('role', 'admin')->count() <= 1) {
            return redirect()->route('admin')->withErrors(['account' => 'The last administrator account cannot be deleted.']);
        }

        $user->delete();
        return redirect()->route('admin')->with('success', 'Account deleted successfully.');
    }
}
