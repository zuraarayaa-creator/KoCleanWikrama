<?php

namespace App\Http\Controllers;

use App\Models\HakAkses;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $loginInput = trim($request->input('username'));
        $field = filter_var($loginInput, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        if (Auth::attempt([$field => $loginInput, 'password' => $request->input('password')])) {
            $request->session()->regenerate();

            $user = Auth::user();
            $role = strtolower($user->hakAkses->nama_hak ?? '');

            if ($role === 'admin' || (int) $user->id_hak === 1) {
                if (Route::has('admin.dashboard')) {
                    return redirect()->route('admin.dashboard');
                }

                return redirect('/admin/dashboard');
            }

            if (Route::has('petugas.sampah.index')) {
                return redirect()->route('petugas.sampah.index');
            }

            return redirect('/petugas/sampah');
        }

        return back()->withErrors([
            'username' => 'Username/Email atau password salah.',
        ])->onlyInput('username');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'username' => ['required', 'string', 'max:100', 'unique:users,username'],
            'email'    => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6'],
        ]);

        // Email biasa yang tidak terdaftar di seeder tetap bisa mendaftar & selalu jadi non-admin
        $hakUser = HakAkses::whereRaw('LOWER(nama_hak) != ?', ['admin'])
            ->orderBy('id_hak', 'asc')
            ->first();

        $user = User::create([
            'username' => trim($request->input('username')),
            'email'    => trim($request->input('email')),
            'password' => Hash::make($request->input('password')),
            'id_hak'   => $hakUser ? $hakUser->id_hak : 2,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        if (Route::has('petugas.sampah.index')) {
            return redirect()->route('petugas.sampah.index');
        }

        return redirect('/petugas/sampah');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}