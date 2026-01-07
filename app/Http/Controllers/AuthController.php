<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Session::has('user')) {
            return redirect()->route('dashboard');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|string|max:10',
            'password' => 'required|string|max:10',
        ]);

        $username = $request->input('email');
        $password = $request->input('password');

        try {
            $result = DB::select("EXEC SP_ZLoginAuthUser ?, ?", [$username, $password]);

            if (!empty($result)) {
                $user = $result[0];

                // Harus mengecek KEDUA LogonStatus DAN PasswordStatus
                if (isset($user->LogonStatus) && $user->LogonStatus === 'OK' && 
                    isset($user->PasswordStatus) && $user->PasswordStatus === 'OK') {
                    Session::put('user', [
                        'UserId' => $user->UserId,
                        'UserLogon' => $username,
                        'NamaUser' => $user->NamaUser,
                        'DeptId' => $user->DeptId,
                        'DeptName' => $user->DeptName,
                        'Location' => $user->Location ?? '',
                        'Skin' => $user->Skin ?? 'Office 2016 Colorful',
                        'WebDashboard' => $user->WebDashboard ?? '',
                    ]);

                    if ($request->filled('remember')) {
                        Session::put('remember_user', true);
                    }

                    return redirect()->route('dashboard')
                        ->with('success', 'Login berhasil! Selamat datang, ' . $user->NamaUser);
                }

                // Error messages yang lebih spesifik
                $errorMsg = 'Username atau password salah.';
                if (isset($user->LogonStatus) && $user->LogonStatus !== 'OK') {
                    $errorMsg = 'Username tidak ditemukan.';
                } elseif (isset($user->PasswordStatus) && $user->PasswordStatus !== 'OK') {
                    $errorMsg = 'Password salah.';
                }

                return back()->withErrors(['email' => $errorMsg])->onlyInput('email');
            }

            return back()->withErrors(['email' => 'Username atau password salah.'])->onlyInput('email');

        } catch (\Exception $e) {
            return back()->withErrors(['email' => 'Terjadi kesalahan sistem. Silakan coba lagi.'])
                ->onlyInput('email');
        }
    }

    public function logout(Request $request)
    {
        Session::forget('user');
        Session::forget('remember_user');
        Session::flush();
        
        return redirect()->route('login')->with('success', 'Anda telah berhasil logout.');
    }
}
