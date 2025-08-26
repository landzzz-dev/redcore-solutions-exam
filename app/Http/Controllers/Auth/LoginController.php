<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;

class LoginController extends Controller
{
    public function create()
    {
        if (Auth::check()) {
            return redirect()->intended('/');
        } else {
            return Inertia::render('Auth/Login');
        }
    }


    public function store(Request $request)
    {
        $request->validate([
            'email_address' => 'required|email',
            'nominated_password' => 'string|required'
        ]);

        try {
            if (! Auth::attempt([
                'email_address' => $request->email_address,
                'password' => $request->nominated_password
            ])) {
                return response()->json([
                    'status' => 'error',
                    'message' => "Username and password don't match.",
                ], 401);
            }
            $request->session()->regenerate();
            return redirect()->intended('/');

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }


    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->intended('/login');
    }
}
