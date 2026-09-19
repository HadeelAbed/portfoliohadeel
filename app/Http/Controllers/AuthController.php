<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (session()->has('admin_id')) {
            return redirect()->route('admin.dashboard');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if ($user && \Hash::check($request->password, $user->password)) {
            $request->session()->regenerate();
            session(['admin_id' => $user->id]);
            session(['admin_name' => $user->name]);
            return redirect()->route('admin.dashboard');
        }

        return back()->withErrors(['email' => __('admin_invalid_credentials')])->withInput();
    }

    public function logout()
    {
        session()->forget('admin_id');
        return redirect()->route('login');
    }
}
