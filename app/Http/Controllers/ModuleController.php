<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

/** Controller untuk module generik - menampilkan halaman modul berdasarkan ID */
class ModuleController extends Controller
{
    /** Tampilkan halaman modul berdasarkan moduleId */
    public function show($moduleId)
    {
        // Check if user has access to this module
        if (!can_access_module($moduleId)) {
            abort(403, 'You do not have permission to access this module');
        }
        
        // Get module info from session
        $moduleInfo = get_module_info($moduleId);
        
        if (!$moduleInfo) {
            abort(404, 'Module not found');
        }
        
        return view('pages.empty-page', [
            'moduleId' => $moduleId,
            'moduleTitle' => $moduleInfo['ModTitle'] ?? 'Unknown Module',
            'moduleInitial' => $moduleInfo['ModInitial'] ?? null,
            'moduleIcon' => $moduleInfo['ModIcon'] ?? '📄',
        ]);
    }
}
