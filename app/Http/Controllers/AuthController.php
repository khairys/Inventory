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

                    // SP_ZUserAuthGive: Get module & action authorization
                    $this->loadUserAuthorization($user->UserId, $username);

                    // SP_ZUserAuthDOC: Get document series authorization  
                    $this->loadDocumentAuthorization($user->UserId, $username);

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
        Session::forget('user_actions');
        Session::forget('user_documents');
        Session::forget('remember_user');
        Session::flush();
        
        return redirect()->route('login')->with('success', 'Anda telah berhasil logout.');
    }

    /**
     * Load user module & action authorization menggunakan SP_ZUserAuthGive
     * 
     * @param int $userId
     * @param string $username
     * @return void
     */
    private function loadUserAuthorization($userId, $username)
    {
        try {
            // Grid Type 1: Get module list yang boleh diakses user
            $modules = DB::select("EXEC SP_ZUserAuthGive ?, ?, ?", [$userId, 1, $username]);
            
            // Grid Type 2: Get action details per module
            $actions = DB::select("EXEC SP_ZUserAuthGive ?, ?, ?", [$userId, 2, $username]);

            // IMPORTANT: Store ALL modules with their Choice flags (don't filter Choice=1)
            // Original application stores all modules and checks Choice flag when needed
            // This matches the stored procedure design that returns ALL modules via LEFT JOIN
            
            // Format actions per module (store ALL actions with Choice flag)
            $authorizedActions = [];
            foreach ($actions as $action) {
                $moduleId = $action->ModuleId;
                if (!isset($authorizedActions[$moduleId])) {
                    $authorizedActions[$moduleId] = [];
                }
                $authorizedActions[$moduleId][] = [
                    'ActionIndex' => $action->ActionIndex,
                    'IdAction' => $action->IdAction,
                    'ActionInitial' => $action->ActionInitial,
                    'ActionDescription' => $action->ActionDescription,
                    'ActiveUntil' => $action->ActiveUntil,
                    'Choice' => $action->Choice, // Keep Choice flag for runtime checking
                ];
            }

            // Store ALL modules to session (including Choice=0)
            // This allows the application to check permissions at runtime
            Session::put('user_modules', array_values($modules));
            Session::put('user_actions', $authorizedActions);

        } catch (\Exception $e) {
            // Jika error, set default kosong
            Session::put('user_modules', []);
            Session::put('user_actions', []);
        }
    }

    /**
     * Load document series authorization menggunakan SP_ZUserAuthDOC
     * 
     * @param int $userId
     * @param string $username
     * @return void
     */
    private function loadDocumentAuthorization($userId, $username)
    {
        try {
            // Grid Type 2: Get document series yang boleh diakses user (type 2 = specific user)
            $documents = DB::select("EXEC SP_ZUserAuthDOC ?, ?, ?", [$userId, 2, $username]);

            // Format documents (filter hanya yang Active = 1)
            $authorizedDocuments = [];
            foreach ($documents as $doc) {
                if ($doc->Active == 1) {
                    $moduleId = $doc->ModuleId;
                    if (!isset($authorizedDocuments[$moduleId])) {
                        $authorizedDocuments[$moduleId] = [];
                    }
                    $authorizedDocuments[$moduleId][] = [
                        'DocSeries' => $doc->DocSeries,
                        'ProcessModule' => $doc->ProcessModule,
                        'DocDesc' => $doc->DocDesc,
                        'DocPrefix' => $doc->DocPrefix,
                        'DocMidFix' => $doc->DocMidFix,
                        'DocSuffix' => $doc->DocSuffix,
                        'ValidUntil' => $doc->ValidUntil,
                    ];
                }
            }

            // Store ke session
            Session::put('user_documents', $authorizedDocuments);

        } catch (\Exception $e) {
            // Jika error, set default kosong
            Session::put('user_documents', []);
        }
    }
}
