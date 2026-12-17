<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AdminSessionController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'string', 'max:1024'],
        ]);
        $credentials['email'] = strtolower($credentials['email']);
        $credentials['is_super_admin'] = true;
        if (!Auth::attempt($credentials)) {
            throw ValidationException::withMessages(['email' => 'The email or password is incorrect.']);
        }
        $request->session()->regenerate();
        return response()->noContent();
    }

    public function account(Request $request)
    {
        return response()->json($request->user()->only(['name', 'email']))->header('Cache-Control', 'no-store');
    }

    public function dashboard(Request $request)
    {
        return response()->noContent()->header('Cache-Control', 'no-store');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return response()->noContent();
    }
}

