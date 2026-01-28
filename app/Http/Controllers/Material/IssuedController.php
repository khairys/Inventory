<?php

namespace App\Http\Controllers\Material;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use App\Helpers\DocumentNumberHelper;

/**
 * Material Issued Controller
 * Handles main CRUD operations and view rendering
 * 
 * API endpoints moved to: IssuedApiController
 * Export functionality moved to: IssuedExportController
 */
class IssuedController extends Controller
{
    const MODULE_ID = 84;
    const MODULE_ID_FOR_SERIES = 84;
    
    /**
     * Display main index view
     */
    public function index(Request $request)
    {
        if (!can_perform_action(self::MODULE_ID, 'Open')) {
            abort(403, 'You do not have permission to access Material Issued module');
        }
        
        $user = Session::get('user');
        $dateFrom = $request->input('date_from', date('Y-m-01'));
        $dateTo = $request->input('date_to', date('Y-m-d'));
        $search = $request->input('search', '');
        $deptId = $user['DeptId'] ?? 0;
        
        try {
            $documents = collect(DB::select("EXEC SP_Gridutama_RMOUT ?, ?, ?, ?, ?, ?, ?", [
                1, 0, 'SKI', $dateFrom, $dateTo, 0, $deptId
            ]));

            if (!empty($search)) {
                $documents = $documents->filter(fn($item) => 
                    stripos($item->DocNo ?? '', $search) !== false || 
                    stripos($item->ReffNo ?? '', $search) !== false
                );
            }
            
            return view('material.issued', compact('user', 'documents', 'dateFrom', 'dateTo', 'search'));
        } catch (\Exception $e) {
            return view('material.issued', [
                'user' => $user,
                'documents' => [],
                'dateFrom' => $dateFrom,
                'dateTo' => $dateTo,
                'search' => $search,
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Show document details by DocNo
     */
    public function show($docNo)
    {
        if (!can_perform_action(self::MODULE_ID, 'Open')) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to view this document'
            ], 403);
        }
        
        $user = Session::get('user');
        $deptId = $user['DeptId'] ?? 0;
        
        try {
            Log::info('🔍 Material Issued - Loading document', [
                'docNo' => $docNo,
                'deptId' => $deptId
            ]);
            
            // Query all documents with wide date range
            $documents = collect(DB::select("EXEC SP_Gridutama_RMOUT ?, ?, ?, ?, ?, ?, ?", [
                1, 0, 'SKI', date('Y-01-01'), date('Y-12-31'), 0, $deptId
            ]));
            
            Log::info('📊 Total documents from SP:', ['count' => $documents->count()]);
            
            $document = $documents->firstWhere('DocNo', $docNo);
            
            if (!$document) {
                // Fallback: direct query
                Log::warning('⚠️ Document not found in SP result, trying direct query');
                $document = DB::selectOne(
                    "SELECT * FROM INV_MR_Issued WHERE DocNo = ?",
                    [$docNo]
                );
                
                if (!$document) {
                    Log::error('❌ Document not found', [
                        'docNo' => $docNo,
                        'availableDocNos' => $documents->pluck('DocNo')->take(10)->toArray()
                    ]);
                    
                    return response()->json([
                        'success' => false, 
                        'message' => 'Document not found'
                    ], 404);
                }
            }
            
            // Get detail items
            $detailItems = DB::select("
                SELECT 
                    a.TRX_UID,
                    a.ItemCode,
                    c.ItemName,
                    d.SpecDescription as Brand,
                    a.QtyOut,
                    a.UomOut,
                    f.Uom as UnitContent,
                    a.LineRemark
                FROM INV_MR_IssuedDetail as a
                LEFT JOIN FA_ItemMasterData AS c ON a.ItemCode=c.ItemCode
                LEFT JOIN FA_mSpec07 AS d ON c.Spec07=d.Id
                LEFT JOIN INV_mUOM AS f ON a.UomOut=f.Id
                WHERE a.TRX_UID = ?
            ", [$document->TRX_UID]);
            
            Log::info('✅ Material Issued - Document loaded', [
                'docNo' => $docNo,
                'trxUid' => $document->TRX_UID,
                'status' => $document->DataStatus ?? $document->LastDocStatus ?? 'Unknown',
                'itemCount' => count($detailItems)
            ]);
            
            return response()->json([
                'success' => true,
                'document' => $document,
                'items' => $detailItems
            ]);
        } catch (\Exception $e) {
            Log::error('❌ Error loading document', [
                'docNo' => $docNo,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false, 
                'message' => 'Error loading document: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store new Material Issued document
     */
    public function store(Request $request)
    {
        if (!can_perform_action(self::MODULE_ID, 'ADD')) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to create new documents'
            ], 403);
        }

        try {
            DB::beginTransaction();

            $user = Session::get('user');
            $userId = $user['UserId'] ?? null;
            $location = $user['Location'] ?? 'SKI';

            // Validate required fields
            $request->validate([
                'series_num' => 'required|integer',
                'doc_no' => 'required|string',
                'trx_date' => 'required|date',
                'dept_from' => 'required|integer',
                'dept_to' => 'required|integer',
                'items' => 'required|array|min:1',
                'items.*.item_code' => 'required|string',
                'items.*.qty_total' => 'required|numeric|min:0'
            ]);

            $seriesNum = $request->input('series_num');
            $docNo = $request->input('doc_no');

            if (!can_use_document_series(self::MODULE_ID, $seriesNum)) {
                return response()->json([
                    'success' => false,
                    'message' => "You do not have permission to use document series {$seriesNum}"
                ], 403);
            }

            $trxUid = DB::selectOne("SELECT NEWID() as uid")->uid;
            
            $docInfo = DB::selectOne("EXEC dbo.SP_ZDocNumbering ?, ?", [
                $request->input('trx_date'),
                $seriesNum
            ]);
            
            $docNum = $docInfo->DocNum ?? 1;

            // Save document header
            $pdo = DB::connection()->getPdo();
            
            try {
                $stmt = $pdo->prepare("SET NOCOUNT ON; EXEC SP_Save_INV_RMOUT ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?");
                $stmt->execute([
                    $trxUid,
                    $request->input('trx_date'),
                    self::MODULE_ID,
                    $seriesNum,
                    $docNum,
                    $docNo,
                    $request->input('bp_code', null),
                    $request->input('reff_no', null),
                    $request->input('vehicle_no', null),
                    $request->input('driver_name', null),
                    $location,
                    $request->input('dept_from'),
                    $request->input('dept_to'),
                    $request->input('remarks', null),
                    $userId,
                    now(),
                    1,
                    1
                ]);
                $stmt->closeCursor();
            } catch (\Exception $e) {
                throw new \Exception("SP_Save_INV_RMOUT failed: " . $e->getMessage());
            }

            // Save document items
            foreach ($request->input('items') as $index => $item) {
                try {
                    $lineUid = DB::selectOne("SELECT NEWID() as uid")->uid;

                    $stmt = $pdo->prepare("SET NOCOUNT ON; EXEC SP_Save_INV_RMOUT_Detail ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?");
                    $stmt->execute([
                        $trxUid,
                        $lineUid,
                        $item['line_uid_po'] ?? '',
                        $item['item_code'],
                        $item['qty_pack'] ?? 0,
                        $item['uom_pack'] ?? '',
                        $item['qty_per_pack'] ?? 1,
                        $item['qty_total'],
                        $item['uom_out_id'] ?? 1,
                        $item['currency_id'] ?? 1,
                        $item['price'] ?? 0,
                        $item['line_remark'] ?? ''
                    ]);
                    $stmt->closeCursor();
                } catch (\Exception $e) {
                    throw new \Exception("SP_Save_INV_RMOUT_Detail failed for item #{$index}: " . $e->getMessage());
                }
            }

            // Register document number
            try {
                $stmt = $pdo->prepare("SET NOCOUNT ON; EXEC SP_ZDOC_SaveRegisterNumber ?, ?, ?, ?");
                $stmt->execute([
                    date('Y', strtotime($request->input('trx_date'))),
                    $seriesNum,
                    $docNum,
                    $userId
                ]);
                $stmt->closeCursor();
            } catch (\Exception $e) {
                throw new \Exception("SP_ZDOC_SaveRegisterNumber failed: " . $e->getMessage());
            }

            DB::commit();

            Log::info('Material Issued document created', [
                'trxUid' => $trxUid,
                'docNo' => $docNo,
                'userId' => $userId,
                'itemCount' => count($request->input('items'))
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Document created successfully',
                'data' => [
                    'trx_uid' => $trxUid,
                    'doc_no' => $docNo,
                    'items_count' => count($request->input('items'))
                ]
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error creating Material Issued document', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error creating document: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update existing Material Issued document
     */
    public function update(Request $request, $trxUid)
    {
        if (!can_perform_action(self::MODULE_ID, 'EDIT')) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to edit documents'
            ], 403);
        }

        try {
            DB::beginTransaction();

            $user = Session::get('user');
            $userId = $user['UserId'] ?? null;
            $location = $user['Location'] ?? 'SKI';

            // Validate required fields
            $request->validate([
                'series_num' => 'required|integer',
                'doc_no' => 'required|string',
                'trx_date' => 'required|date',
                'dept_from' => 'required|integer',
                'dept_to' => 'required|integer',
                'items' => 'required|array|min:1'
            ]);

            // Get existing document
            $existing = DB::selectOne(
                "SELECT DocNo, SeriesNum, DocNum FROM INV_MR_Issued WHERE TRX_UID = ?",
                [$trxUid]
            );

            if (!$existing) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'Document not found'
                ], 404);
            }

            $seriesNum = $request->input('series_num');
            $docNo = $request->input('doc_no');
            $docNum = $existing->DocNum;

            if (!can_use_document_series(self::MODULE_ID, $seriesNum)) {
                return response()->json([
                    'success' => false,
                    'message' => "You do not have permission to use document series {$seriesNum}"
                ], 403);
            }

            // Delete existing details
            DB::delete("DELETE FROM INV_MR_IssuedDetail WHERE TRX_UID = ?", [$trxUid]);

            // Update header
            $pdo = DB::connection()->getPdo();
            $stmt = $pdo->prepare("SET NOCOUNT ON; EXEC SP_Save_INV_RMOUT ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?");
            $stmt->execute([
                $trxUid,
                $request->input('trx_date'),
                self::MODULE_ID,
                $seriesNum,
                $docNum,
                $docNo,
                $request->input('bp_code', null),
                $request->input('reff_no', null),
                $request->input('vehicle_no', null),
                $request->input('driver_name', null),
                $location,
                $request->input('dept_from'),
                $request->input('dept_to'),
                $request->input('remarks', null),
                $userId,
                now(),
                1,
                $request->input('doc_status', 1)
            ]);
            $stmt->closeCursor();

            // Insert new details
            foreach ($request->input('items') as $item) {
                $lineUid = DB::selectOne("SELECT NEWID() as uid")->uid;

                $stmt = $pdo->prepare("SET NOCOUNT ON; EXEC SP_Save_INV_RMOUT_Detail ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?");
                $stmt->execute([
                    $trxUid,
                    $lineUid,
                    $item['line_uid_po'] ?? '',
                    $item['item_code'],
                    $item['qty_pack'] ?? 0,
                    $item['uom_pack'] ?? '',
                    $item['qty_per_pack'] ?? 1,
                    $item['qty_total'],
                    $item['uom_out_id'] ?? 1,
                    $item['currency_id'] ?? 1,
                    $item['price'] ?? 0,
                    $item['line_remark'] ?? ''
                ]);
                $stmt->closeCursor();
            }

            DB::commit();

            Log::info('Material Issued document updated', [
                'trxUid' => $trxUid,
                'docNo' => $docNo,
                'userId' => $userId,
                'itemCount' => count($request->input('items'))
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Document updated successfully',
                'data' => [
                    'trx_uid' => $trxUid,
                    'doc_no' => $docNo,
                    'items_count' => count($request->input('items'))
                ]
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to update Material Issued document', [
                'trxUid' => $trxUid,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to update document: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete Material Issued document
     */
    public function destroy($trxUid)
    {
        if (!can_perform_action(self::MODULE_ID, 'DELETE')) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to delete documents'
            ], 403);
        }

        try {
            DB::beginTransaction();

            $document = DB::selectOne(
                "SELECT DocNo FROM IM_RMOUT_Header WHERE TRX_UID = ?",
                [$trxUid]
            );

            if (!$document) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'Document not found'
                ], 404);
            }

            DB::delete("DELETE FROM IM_RMOUT_Detail WHERE TRX_UID = ?", [$trxUid]);
            DB::delete("DELETE FROM IM_RMOUT_Header WHERE TRX_UID = ?", [$trxUid]);

            DB::commit();

            Log::info('Material Issued document deleted', [
                'trxUid' => $trxUid,
                'docNo' => $document->DocNo,
                'userId' => Session::get('user')['UserId'] ?? null
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Document deleted successfully'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error deleting Material Issued document', [
                'error' => $e->getMessage(),
                'trxUid' => $trxUid
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error deleting document: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Print Material Issued document
     */
    public function print($docNo)
    {
        if (!can_perform_action(self::MODULE_ID, 'PRINT')) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to print documents'
            ], 403);
        }

        try {
            $document = DB::selectOne(
                "SELECT * FROM IM_RMOUT_Header WHERE DocNo = ?",
                [$docNo]
            );

            if (!$document) {
                return response()->json([
                    'success' => false,
                    'message' => 'Document not found'
                ], 404);
            }

            $items = DB::select(
                "SELECT * FROM IM_RMOUT_Detail WHERE TRX_UID = ? ORDER BY LineNo",
                [$document->TRX_UID]
            );

            Log::info('Material Issued document printed', [
                'docNo' => $docNo,
                'userId' => Session::get('user')['UserId'] ?? null
            ]);

            return response()->json([
                'success' => true,
                'document' => $document,
                'items' => $items
            ]);

        } catch (\Exception $e) {
            Log::error('Error printing Material Issued document', [
                'error' => $e->getMessage(),
                'docNo' => $docNo
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error printing document: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Print Document - Update LastDocStatus to 2
     */
    public function printDocument($trxUid)
    {
        try {
            $user = Session::get('user');
            $userId = $user['UserId'] ?? null;

            if (!$userId) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not authenticated'
                ], 401);
            }

            $document = DB::selectOne("
                SELECT TRX_UID, DocNo, LastDocStatus, Editable 
                FROM dbo.INV_MR_Issued 
                WHERE TRX_UID = ?
            ", [$trxUid]);

            if (!$document) {
                return response()->json([
                    'success' => false,
                    'message' => 'Document not found'
                ], 404);
            }

            // Update status
            DB::update("
                UPDATE dbo.INV_MR_Issued 
                SET LastDocStatus = 2, 
                    Editable = 0
                WHERE TRX_UID = ?
            ", [$trxUid]);

            // Auto-create Material Received
            $receivedTrxUid = null;
            $receivedDocNo = null;
            try {
                $issuedDoc = DB::selectOne("
                    SELECT * FROM dbo.INV_MR_Issued WHERE TRX_UID = ?
                ", [$trxUid]);

                if ($issuedDoc) {
                    $receivedTrxUid = DB::selectOne("SELECT NEWID() as uid")->uid;
                    
                    $location = $issuedDoc->Location ?? 'SKI';
                    $docNoData = DocumentNumberHelper::generateDocumentNumber(83, $location);
                    $receivedDocNo = $docNoData['docNo'];
                    $seriesNum = $docNoData['seriesNum'];
                    $docNum = $docNoData['docNum'];
                    
                    $pdo = DB::connection()->getPdo();
                    $stmt = $pdo->prepare("SET NOCOUNT ON; EXEC SP_Save_INV_RMIN ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?");
                    $stmt->execute([
                        $receivedTrxUid,
                        $issuedDoc->TRX_Date,
                        83,
                        $seriesNum,
                        $docNum,
                        $receivedDocNo,
                        $issuedDoc->DocNo,
                        $issuedDoc->Location,
                        $issuedDoc->DeptIdTo,
                        $issuedDoc->DeptIdFrom,
                        'Auto-generated from Material Issued: ' . $issuedDoc->DocNo,
                        $userId,
                        now(),
                        0,
                        2
                    ]);
                    $stmt->closeCursor();

                    $stmt = $pdo->prepare("SET NOCOUNT ON; EXEC SP_ZDOC_SaveRegisterNumber ?, ?, ?, ?");
                    $stmt->execute([
                        date('Y', strtotime($issuedDoc->TRX_Date)),
                        $seriesNum,
                        $docNum,
                        $receivedDocNo
                    ]);
                    $stmt->closeCursor();

                    // Copy detail items
                    $issuedDetails = DB::select("
                        SELECT * FROM INV_MR_IssuedDetail WHERE TRX_UID = ?
                    ", [$trxUid]);

                    foreach ($issuedDetails as $detail) {
                        $lineUid = DB::selectOne("SELECT NEWID() as uid")->uid;
                        $stmt = $pdo->prepare("SET NOCOUNT ON; EXEC SP_Save_INV_RMIN_Detail ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?");
                        $stmt->execute([
                            $receivedTrxUid,
                            $lineUid,
                            $detail->LineUID ?? '',
                            $detail->ItemCode,
                            $detail->ItemName ?? '',
                            $detail->QtyPack ?? 0,
                            $detail->UnitPack ?? '',
                            $detail->QtyPerPack ?? 1,
                            $detail->QtyOut ?? 0,
                            $detail->UomOut ?? 1,
                            $detail->Cur ?? 1,
                            $detail->Price ?? 0,
                            0,
                            1,
                            $detail->LineRemark ?? '',
                            ''
                        ]);
                        $stmt->closeCursor();
                    }

                    Log::info('Auto-created Material Received from Material Issued', [
                        'issued_trx_uid' => $trxUid,
                        'received_doc_no' => $receivedDocNo
                    ]);
                }
            } catch (\Exception $autoCreateError) {
                Log::warning('Failed to auto-create Material Received', [
                    'error' => $autoCreateError->getMessage()
                ]);
            }

            // Log action
            try {
                DB::insert("
                    INSERT INTO dbo.INV_TRX_LOG (TRX_UID, ActionWhat, ActionDate, ActionBy, ModuleId)
                    VALUES (?, ?, GETDATE(), ?, ?)
                ", [$trxUid, 'Print Document', $userId, self::MODULE_ID]);
            } catch (\Exception $logError) {
                Log::warning('Failed to log action');
            }

            return response()->json([
                'success' => true,
                'message' => $receivedDocNo 
                    ? "Document printed. Material Received ($receivedDocNo) auto-created." 
                    : 'Document printed successfully.',
                'data' => [
                    'trx_uid' => $trxUid,
                    'doc_no' => $document->DocNo,
                    'last_doc_status' => 2,
                    'editable' => 0,
                    'received_trx_uid' => $receivedTrxUid,
                    'received_doc_no' => $receivedDocNo
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Error printing document', [
                'error' => $e->getMessage(),
                'trx_uid' => $trxUid
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error printing document: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Approve Department - Update LastDocStatus to 3
     */
    public function approveDept($trxUid)
    {
        try {
            $user = Session::get('user');
            $userId = $user['UserId'] ?? null;

            if (!$userId) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not authenticated'
                ], 401);
            }

            $document = DB::selectOne("
                SELECT TRX_UID, DocNo, LastDocStatus, Editable 
                FROM dbo.INV_MR_Issued 
                WHERE TRX_UID = ?
            ", [$trxUid]);

            if (!$document) {
                return response()->json([
                    'success' => false,
                    'message' => 'Document not found'
                ], 404);
            }

            // Update status
            DB::update("
                UPDATE dbo.INV_MR_Issued 
                SET LastDocStatus = 3, 
                    Editable = 0
                WHERE TRX_UID = ?
            ", [$trxUid]);

            // Log action
            try {
                DB::insert("
                    INSERT INTO dbo.INV_TRX_LOG (TRX_UID, ActionWhat, ActionDate, ActionBy, ModuleId)
                    VALUES (?, ?, GETDATE(), ?, ?)
                ", [$trxUid, 'Department Approval', $userId, self::MODULE_ID]);
            } catch (\Exception $logError) {
                Log::warning('Failed to log action');
            }

            return response()->json([
                'success' => true,
                'message' => 'Document approved successfully.',
                'data' => [
                    'trx_uid' => $trxUid,
                    'doc_no' => $document->DocNo,
                    'last_doc_status' => 3,
                    'editable' => 0
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Error approving document', [
                'error' => $e->getMessage(),
                'trx_uid' => $trxUid
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error approving document: ' . $e->getMessage()
            ], 500);
        }
    }
}
