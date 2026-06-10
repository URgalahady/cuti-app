<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use App\Models\User;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $loginValue = trim($request->input('login', $request->input('email', '')));

        $data = $request->validate([
            'login' => ['sometimes', 'required', 'string'],
            'email' => ['sometimes', 'required', 'string'],
            'password' => ['required'],
        ]);

        if ($loginValue === '') {
            return back()->withErrors(['login' => 'Email atau username diperlukan.']);
        }

        $credentials = ['password' => $data['password']];

        if (filter_var($loginValue, FILTER_VALIDATE_EMAIL)) {
            $credentials['email'] = strtolower($loginValue);
        } else {
            $credentials['name'] = strtolower($loginValue);
        }

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            if (Auth::user()->role == 'admin') {
                return redirect()->intended('/admin/dashboard');
            } elseif (Auth::user()->role == 'karyawan') {
                return redirect()->intended('/karyawan/dashboard');
            } elseif (Auth::user()->role == 'manager') {
                return redirect()->intended('/manager/dashboard');
            } elseif (Auth::user()->role == 'hrd') {
                return redirect()->intended('/hrd/dashboard');
            }

            return redirect()->route('login')->withErrors(['login' => 'Role tidak dikenali.']);
        }

        $loginType = isset($credentials['email']) ? 'email' : 'name';
        $user = User::where($loginType, $loginValue)->first();
        $exists = $user !== null;
        $passwordOk = $exists ? Hash::check($data['password'], $user->password) : false;

        Log::warning('Login failed', [
            'login' => $loginValue,
            'login_type' => $loginType,
            'user_exists' => $exists,
            'password_ok' => $passwordOk,
        ]);

        return back()->withErrors(['login' => 'Email atau password salah.']);
    }


    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
