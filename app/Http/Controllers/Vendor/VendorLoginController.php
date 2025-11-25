<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VendorLoginController extends Controller
{
    public function showLoginForm()
    {
        return view('vendor.login'); 
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required','email'],
            'password' => ['required']
        ]);

        if (Auth::guard('vendor')->attempt($credentials)) {
            return redirect()->route('dashboard.vendor');
        }

        return back()->withErrors([
            'email' => 'Login gagal',
        ]);
    }
}
