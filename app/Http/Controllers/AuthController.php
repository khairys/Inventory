<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

/**
 * Controller untuk autentikasi user (Login & Logout)
 * 
 * MIGRASI KE DB STORED PROCEDURES (Jan 19, 2026):
 * ================================================
 * 1. Login: SP_ZLoginAuthUserWeb
 *    - Verify username & password
 *    - Return user info (UserId, Name, Dept, etc)
 * 
 * 2. Role Access (Sidebar): SP_ZUserAuth
 *    - Module-level authorization
 *    - Return modules user dapat akses untuk sidebar
 *    - SuperUser (UserId=1): All active modules
 *    - Regular User: Modules WHERE EXISTS in V_ZPRIV_MainActionUser
 * 
 * 3. Document Series Access: SP_ZOpenDocSeries
 *    - Return document series per module
 *    - Parameters: @UserId, @ModuleId
 * 
 * Note: Password di-input dalam bentuk PLAIN TEXT oleh user
 * SP akan otomatis mengenkripsi password dengan dbo.EnkriptWeb()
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
                    
                    // Store basic user info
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

                    // SP_ZUserAuth: Load sidebar modules (DB native SP)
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
        Session::forget('user_modules');
        Session::forget('remember_user');
        Session::flush();
        
        return redirect()->route('login')->with('success', 'Anda telah berhasil logout.');
    }

    /**
     * Load user module & action authorization
     * 
     * CRITICAL FIX (15s menggunakan SP_ZUserAuth (DB Native SP)
     * 
     * MIGRASI KE DB STORED PROCEDURE (Jan 19, 2026):
     * ==============================================
     * Gunakan SP_ZUserAuth untuk load sidebar modules
     * 
     * Logic:
     * - SuperUser (UserId=1): Return ALL active modules
     * - Regular User: Return modules WHERE EXISTS in V_ZPRIV_MainActionUser
     * 
     * Return fields:
     * - Id, ParentId, ModIcon, ModInitial, ModTitle
     * - ObjectExection, WebExecution, ModSequence, UserId
     * 
     * @param int $userId
     * @return void
     */
    private function loadUserModules($userId)
    {
        try {
            // ✅ NATIVE DB SP: SP_ZUserAuth
            $modules = DB::select("EXEC SP_ZUserAuth ?", [$userId]);

            // Format untuk session storage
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

            // Store ke session
            Session::put('user_modules', $userModules);
            
            \Log::info("SP_ZUserAuth loaded for userId={$userId}: " . count($userModules) . " modules");

        } catch (\Exception $e) {
            \Log::error("loadUserModules failed for userId={$userId}: " . $e->getMessage());
            // Jika error, set default kosong
            Session::put('user_modules', []);
        }
    }
}
