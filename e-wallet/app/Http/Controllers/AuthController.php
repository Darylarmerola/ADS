<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Wallet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function showLogin() { return view('auth.login'); }
    public function showRegister() { return view('auth.register'); }

    public function register(Request $request)
    {
        // Validate all user input before creating an account.
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'username' => ['required', 'alpha_dash', 'min:3', 'max:30', 'unique:users'],
            'email' => ['required', 'email', 'max:150', 'unique:users'],
            'gender' => ['required', 'in:Male,Female,Other,Prefer not to say'],
            'age' => ['required', 'integer', 'min:13', 'max:120'],
            'phone' => ['required', 'regex:/^09[0-9]{9}$/', 'unique:users,phone'],
            'password' => ['required','confirmed','min:8','regex:/[A-Z]/','regex:/[a-z]/','regex:/[0-9]/','regex:/[^A-Za-z0-9]/',],
        ]);

        // Create the user and empty wallet together, or roll both back on failure.
        $user = DB::transaction(function () use ($data) {
            $user = User::create([...$data, 'password' => Hash::make($data['password']), 'role' => 'user']);
            Wallet::create(['user_id' => $user->id, 'balance_cents' => 0, 'currency' => 'PHP']);
            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();
        return redirect()->route('dashboard')->with('success', 'Welcome! Your wallet is ready.');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate(['username' => ['required'], 'password' => ['required']]);
        if (!Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()->withErrors(['username' => 'The username or password is incorrect.'])->onlyInput('username');
        }
        $request->session()->regenerate();
        // Ensure older accounts also have a wallet.
        $request->user()->wallet()->firstOrCreate([], ['balance_cents' => 0, 'currency' => 'PHP']);
        return redirect()->intended(route('dashboard'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
