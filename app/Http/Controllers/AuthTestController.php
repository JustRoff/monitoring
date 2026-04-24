<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthTestController extends Controller

{
    public function showRegister()
    {
        return view('register-test');
    }

    public function register(Request $request)
    {
        DB::table('users')->insert([
            'id' => Str::uuid(),
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'name' => $request->username,
            'avatarUrl' => null,
            'role' => 'user',
            'isVerified' => 1,
            'mfaEnabled' => 0,
            'createdAt' => now(),
            'updatedAt' => now()
        ]);
        return "Register berhasil";
    }

    public function showLogin()
    {
    return view('login-test');
    }

    public function login(Request $request)
    {
    $request->validate([
        'email' => 'required|email',
        'password' => 'required'
    ]);

    $user = DB::table('users')
        ->where('email', $request->email)
        ->first();

    if (!$user) {
        return back()->with('error', 'Email tidak ditemukan');
    }

    if (!Hash::check($request->password, $user->password)) {
        return back()->with('error', 'Password salah');
    }

    DB::table('users')
        ->where('id', $user->id)
        ->update([
            'lastlogin' => now(),
            'updatedAt' => now()
        ]);

    return back()->with('success', 'Login berhasil');
}
}