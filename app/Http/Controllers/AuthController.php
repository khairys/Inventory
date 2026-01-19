<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

/**
 * Controller untuk autentikasi user
 * Menggunakan SP_ZLoginAuthUserWeb dan SP_ZUserAuth
 */
class AuthController extends Controller
{
    public function showLogin()
    {
        if (Session::has('user')) {
            return redirect()->route('dashboard');
        }
        return view('auth.login');
    }

    /**
     * Proses login menggunakan SP_ZLoginAuthUserWeb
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
            $result = DB::select("EXEC SP_ZLoginAuthUserWeb ?, ?, ?", [$username, $password, 1]);

            if (!empty($result)) {
                $user = $result[0];

                if (isset($user->LogonStatus) && $user->LogonStatus === 'OK' && 
                    isset($user->PasswordStatus) && $user->PasswordStatus === 'OK') {
                    
                    Session::put('user', [
                        'UserId' => $user->UserId,
                        'UserLogon' => $user->UserLogon ?? $username,
                        'NamaUser' => $user->NamaUser,
                        'DeptId' => $user->DeptId,
                        'DeptName' => $user->DeptName,
                        'Location' => $user->Location ?? '',
                        'Skin' => $user->Skin ?? 'Office 2016 Colorful',
                        'WebDashboard' => $user->WebDashboard ?? '',
                    ]);

                    $this->loadUserModules($user->UserId);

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
            return back()->withErrors(['email' => ($e->getMessage())])
                ->onlyInput('email');
        }
    }

    /**
     * Proses logout
     */
    public function logout(Request $request)
    {
        Session::forget('user');
        Session::forget('user_modules');
        Session::forget('remember_user');
        Session::flush();
        
        return redirect()->route('login')->with('success', 'Anda telah berhasil logout.');
    }

    /**
     * Load user modules menggunakan SP_ZUserAuth
     */
    private function loadUserModules($userId)
    {
        try {
            $modules = DB::select("EXEC SP_ZUserAuth ?", [$userId]);

            $userModules = [];
            foreach ($modules as $mod) {
                $userModules[$mod->Id] = [
                    'Id' => $mod->Id,
                    'ParentId' => $mod->ParentId,
                    'ModIcon' => $mod->ModIcon ?? '',
                    'ModInitial' => $mod->ModInitial,
                    'ModTitle' => $mod->ModTitle,
                    'ObjectExection' => $mod->ObjectExection ?? '',
                    'WebExecution' => $mod->WebExecution ?? '',
                    'ModSequence' => $mod->ModSequence ?? 0,
                    'UserId' => $userId,
                ];
            }

            Session::put('user_modules', $userModules);
            
            \Log::info("SP_ZUserAuth loaded for userId={$userId}: " . count($userModules) . " modules");

        } catch (\Exception $e) {
            \Log::error("loadUserModules failed for userId={$userId}: " . $e->getMessage());
            Session::put('user_modules', []);
        }
    }
}
