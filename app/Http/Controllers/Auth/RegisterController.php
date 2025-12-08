<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'firstname' => 'required|string|max:255',
            'middlename' => 'nullable|string|max:255',
            'lastname' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users', // Added username validation
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|confirmed|min:6',
            'profile_picture' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('profile_picture')) {
            $data['profile_picture'] = $request->file('profile_picture')->store('profiles', 'public');
        }

        $data['password'] = Hash::make($data['password']);
        
        // Generate unique user_id
        $prefix = date('Y');
        do {
            $random = str_pad(mt_rand(1, 9999), 4, '0', STR_PAD_LEFT);
            $userId = $prefix . '-' . $random;
        } while (User::where('user_id', $userId)->exists());
        
        $data['user_id'] = $userId;

        // Removed the line generating username from email prefix

        $user = User::create($data);

        Auth::login($user);

        return redirect()->route('dashboard');
    }
}
