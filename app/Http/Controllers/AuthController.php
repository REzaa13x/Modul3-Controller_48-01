<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    // 5.a - Menampilkan halaman login
    public function showLogin()
    {
        return view('Login');
    }

    // 5.b - Proses login
    public function login(Request $request)
    {
        // 8. Validasi sederhana
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ], [
            'username.required' => 'Username wajib diisi!',
            'password.required' => 'Password wajib diisi!',
        ]);

        // Daftar user lokal (dummy data)
        $users = [
            ['username' => 'reza', 'password' => '12345'],
            ['username' => 'admin', 'password' => 'admin'],
        ];

        // Cek kecocokan username & password
        $found = collect($users)->first(function ($user) use ($request) {
            return $user['username'] === $request->username && $user['password'] === $request->password;
        });

        if ($found) {
           
            return view('Dashboard', ['username' => $found['username']]);
        } else {
        
            return redirect()->back()->with('error', 'Username atau password salah!');
        }
    }

    // Tambahan: method logout sederhana
    public function logout()
    {
        return redirect()->route('login')->with('success', 'Kamu telah logout.');
    }
}
