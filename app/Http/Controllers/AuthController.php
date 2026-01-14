<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

/**
 * Controller untuk autentikasi user (Login & Logout)
 * Menggunakan SP: SP_ZLoginAuthUserWeb
 * 
 * Note: Password di-input dalam bentuk PLAIN TEXT oleh user
 * SP akan otomatis mengenkripsi password dengan dbo.EnkriptWeb()
 * kemudian membandingkan dengan password encrypted di database
 */
class AuthController extends Controller
{
    /**
     * Tampilkan halaman login
     * Redirect ke dashboard jika user sudah login
     */
    public function showLogin()
    {
        if (Session::has('user')) {
            return redirect()->route('dashboard');
        }
        return view('auth.login');
    }

    /**
     * Proses login user
     * Menggunakan SP: SP_ZLoginAuthUserWeb
     * Parameters: @cUserLogon (username), @cPassword (plain text), @cType (1=login, 2=info)
     * 
     * Flow:
     * 1. User input password plain text (contoh: "pass")
     * 2. SP menerima password plain
     * 3. SP enkripsi dengan dbo.EnkriptWeb() → "rdwx"
     * 4. Compare dengan database (password sudah encrypted)
     * 5. Return user info jika match
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|string|max:10',
            'password' => 'required|string|max:10',
        ]);

        $username = $request->input('email');
        $password = $request->input('password');

        try {
            // SP_ZLoginAuthUserWeb: Kirim password PLAIN, SP akan enkripsi otomatis
            // Parameter ke-3 (@cType): 1 = Login authentication, 2 = User info only
            $result = DB::select("EXEC SP_ZLoginAuthUserWeb ?, ?, ?", [$username, $password, 1]);

            if (!empty($result)) {
                $user = $result[0];

                if (isset($user->LogonStatus) && $user->LogonStatus === 'OK' && 
                    isset($user->PasswordStatus) && $user->PasswordStatus === 'OK') {
                    
                    Session::put('user', [
                        'UserId' => $user->UserId,
                        'UserLogon' => $user->UserLogon ?? $username, // SP returns UserLogon field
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

                if (isset($user->LogonStatus) && $user->LogonStatus !== 'OK') {
                    return back()->withErrors(['email' => 'Username tidak ditemukan.'])->onlyInput('email');
                }
                
                if (isset($user->PasswordStatus) && $user->PasswordStatus !== 'OK') {
                    return back()->withErrors(['email' => 'Password salah.'])->onlyInput('email');
                }

                return back()->withErrors(['email' => 'Username atau password salah.'])->onlyInput('email');
            }

            return back()->withErrors(['email' => 'Username atau password salah.'])->onlyInput('email');

        } catch (\Exception $e) {
            //return back()->withErrors(['email' => 'Terjadi kesalahan sistem. Silakan coba lagi.'])
            return back()->withErrors(['email' => ($e->getMessage())])
                ->onlyInput('email');
        }
    }

    /**
     * Proses logout user
     * Hapus semua session dan redirect ke halaman login
     */
    public function logout(Request $request)
    {
        Session::forget('user');
        Session::forget('remember_user');
        Session::flush();
        
        return redirect()->route('login')->with('success', 'Anda telah berhasil logout.');
    }
}
