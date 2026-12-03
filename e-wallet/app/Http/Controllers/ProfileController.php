<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function show(Request $request) { return view('profile.show', ['user' => $request->user()]); }

    public function edit(Request $request) { return view('profile.edit', ['user' => $request->user()]); }

    public function update(Request $request)
    {
        $user = $request->user();
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'username' => ['required', 'alpha_dash', 'min:3', 'max:30', Rule::unique('users')->ignore($user->id)],
            'email' => ['required', 'email', 'max:150', Rule::unique('users')->ignore($user->id)],
            'phone' => ['required', 'regex:/^09[0-9]{9}$/', Rule::unique('users')->ignore($user->id)],
            'gender' => ['required', 'in:Male,Female,Other,Prefer not to say'],
            'age' => ['required', 'integer', 'min:13', 'max:120'],
        ]);
        $user->update($data);
        return back()->with('success', 'Profile updated.');
    }
}
