<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AuthenticatedSessionController extends Controller
{
    /**
     * Show login page (role via URL).
     */
    public function create(Request $request)
    {
        // Ambil role dari session
        $role = session('login_role', 'customer'); // default customer kalau session kosong

        return view('auth.login', [
            'role' => $role
        ]);
    }


    /**
     * Handle the login request.
     */
    public function store(Request $request)
    {
        $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
            'role'     => ['required', 'in:admin,vendor,customer'],
        ]);

        $role = $request->role;               
        $guard = $role;                        

        if (!Auth::guard($guard)->attempt(
            $request->only('email', 'password'),
            $request->boolean('remember')
        )) {
            throw ValidationException::withMessages([
                'email' => 'Email atau password salah.',
            ]);
        }

        $request->session()->regenerate();

        return match ($role) {
            'admin'    => redirect()->route('dashboard.admin'),
            'vendor'   => redirect()->route('dashboard.vendor'),
            'customer' => redirect()->route('dashboard.customer'),
        };
    }

    /**
     * Logout (semua guard).
     */
    public function destroy(Request $request)
    {
        foreach (['admin', 'vendor', 'customer'] as $guard) {
            if (Auth::guard($guard)->check()) {
                Auth::guard($guard)->logout();
            }
        }

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
