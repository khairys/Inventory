<?php

namespace App\Http\Controllers\Material;

use App\Http\Controllers\Controller;
use App\Http\Requests\MaterialReceived\StoreReceivedRequest;
use App\Http\Requests\MaterialReceived\UpdateReceivedRequest;
use App\Http\Requests\MaterialReceived\UpdateDetailRequest;
use App\Services\MaterialReceived\ReceivedDocumentService;
use App\Services\MaterialReceived\ReceivedApprovalService;
use App\Services\MaterialReceived\ReceivedExportService;
use App\Services\MaterialReceived\ReceivedLookupService;
use App\Services\MaterialReceived\DocumentSeriesService;
use App\Traits\HasPermissionCheck;
use App\Traits\HasPeriodManagement;
use App\Traits\HasJsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Log;

/**
 * ReceivedController
 * 
 * Handles Material Received module operations.
 * Refactored to use Service Layer pattern for better maintainability and testability.
 * 
 * Module ID: 83
 * 
 * @package App\Http\Controllers\Material
 */
class ReceivedController extends Controller
{
    use HasPermissionCheck, HasPeriodManagement, HasJsonResponse;

    const MODULE_ID = 83;
    const MODULE_ID_FOR_SERIES = 83;

    protected ReceivedDocumentService $documentService;
    protected ReceivedApprovalService $approvalService;
    protected ReceivedExportService $exportService;
    protected ReceivedLookupService $lookupService;
    protected DocumentSeriesService $seriesService;

    /**
     * Constructor - Inject all required services
     */
    public function __construct(
        ReceivedDocumentService $documentService,
        ReceivedApprovalService $approvalService,
        ReceivedExportService $exportService,
        ReceivedLookupService $lookupService,
        DocumentSeriesService $seriesService
    ) {
        $this->documentService = $documentService;
        $this->approvalService = $approvalService;
        $this->exportService = $exportService;
        $this->lookupService = $lookupService;
        $this->seriesService = $seriesService;
    }

    // =========================================================================
    // DOCUMENT SERIES
    // =========================================================================

    /**
     * Get available document series for current user
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getDocumentSeries(Request $request)
    {
        try {
            $user = Session::get('user');
            $userId = $user['UserId'] ?? null;
            
            if (!$userId) {
                return $this->unauthorizedResponse();
            }
            
            $series = $this->seriesService->getDocumentSeries($userId, self::MODULE_ID_FOR_SERIES);
            
            return response()->json([
                'success' => true,
                'series' => $series
            ]);
            
        } catch (\Exception $e) {
            return $this->logAndReturnError($e, 'Error loading document series');
        }
    }

    // =========================================================================
    // INDEX / LIST
    // =========================================================================

    /**
     * Display list of Material Received documents
     * 
     * @param Request $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        if (!$this->checkPermission(self::MODULE_ID, 'Open')) {
            abort(403, 'You do not have permission to access Material Received module');
        }
        
        $user = Session::get('user');
        $periode = $this->getCurrentPeriod();
        $periodeName = $this->getCurrentPeriodName();
        
        $filterParams = $this->resolveFilterParams(
            $request->input('date_from'),
            $request->input('date_to'),
            $periode
        );
        
        $receivedItems = $this->documentService->getList([
            'periode' => $periode,
            'dept_id' => $user['DeptId'] ?? 0,
            'date_from' => $filterParams['usingDateFilter'] ? $request->input('date_from') : null,
            'date_to' => $filterParams['usingDateFilter'] ? $request->input('date_to') : null,
            'search' => $request->input('search', '')
        ]);

        $dateFrom = $filterParams['dateFrom'];
        $dateTo = $filterParams['dateTo'];
        $search = $request->input('search', '');

        return view('material.received.index', compact(
            'user', 'receivedItems', 'dateFrom', 'dateTo', 'search', 'periode', 'periodeName'
        ));
    }

    // =========================================================================
    // SHOW / GET DETAILS
    // =========================================================================

    /**
     * Get document details by TRX_UID (for expandable row and form editing)
     * 
     * @param string $trxUid
     * @return \Illuminate\Http\JsonResponse
     */
    public function getDetails($trxUid)
    {
        if (!$this->checkPermission(self::MODULE_ID, 'Open')) {
            return $this->forbiddenResponse('You do not have permission to view details');
        }
        
        try {
            $result = $this->documentService->getDetails($trxUid);
            
            // Also get header info for form editing
            $header = $this->documentService->getHeaderByTrxUid($trxUid);
            
            return response()->json([
                'success' => true,
                'header' => $header,
                'items' => $result['details'], // Alias details as items for JS compatibility
                'details' => $result['details'],
                'sourceTable' => $result['sourceTable']
            ]);
            
        } catch (\Exception $e) {
            return $this->logAndReturnError($e, 'Error in getDetails', ['trxUid' => $trxUid]);
        }
    }

    /**
     * Show single document by DocNo
     * 
     * @param string $docNo
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($docNo)
    {
        if (!$this->checkPermission(self::MODULE_ID, 'Open')) {
            return $this->forbiddenResponse('You do not have permission to view this document');
        }
        
        try {
            $result = $this->documentService->getByDocNo($docNo);
            
            return response()->json([
                'success' => true,
                'document' => $result['document'],
                'items' => $result['items'],
                'sourceTable' => $result['sourceTable']
            ]);
            
        } catch (\Exception $e) {
            if ($e->getMessage() === 'Document not found') {
                return $this->notFoundResponse('Document not found in both INV_MR_Receive and INV_MR_Issued tables');
            }
            
            return $this->logAndReturnError($e, 'Error loading document', ['docNo' => $docNo]);
        }
    }

    // =========================================================================
    // EXPORT
    // =========================================================================

    /**
     * Export Material Received list to Excel
     * 
     * @param Request $request
     * @return void
     */
    public function export(Request $request)
    {
        if (!$this->checkPermission(self::MODULE_ID, 'Print')) {
            return $this->forbiddenResponse('You do not have permission to export data', 'Print');
        }
        
        $this->exportService->exportToExcel([
            'date_from' => $request->input('date_from'),
            'date_to' => $request->input('date_to'),
            'search' => $request->input('search', '')
        ]);
    }

    // =========================================================================
    // LOOKUP METHODS
    // =========================================================================

    /**
     * Get departments list
     * 
     * @return \Illuminate\Http\JsonResponse
     */
    public function getDepartments()
    {
        if (!$this->checkPermission(self::MODULE_ID, 'Open')) {
            return $this->forbiddenResponse('You do not have permission to access this resource');
        }
        
        try {
            $departments = $this->lookupService->getDepartments();
            
            return response()->json([
                'success' => true,
                'departments' => $departments
            ]);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage());
        }
    }

    /**
     * Get suppliers list
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getSuppliers(Request $request)
    {
        if (!$this->checkPermission(self::MODULE_ID, 'Open')) {
            return $this->forbiddenResponse('You do not have permission to access supplier list');
        }
        
        try {
            $suppliers = $this->lookupService->getSuppliers($request->input('search', ''));
            
            return response()->json([
                'success' => true,
                'suppliers' => $suppliers
            ]);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage());
        }
    }

    /**
     * Get next reference number
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getNextRefNumber(Request $request)
    {
        try {
            $deptId = $request->input('dept_id');
            $trxDate = $request->input('trx_date');
            
            if (!$deptId || !$trxDate) {
                return $this->errorResponse('Department and transaction date are required', 400);
            }
            
            $result = $this->documentService->generateRefNumber((int)$deptId, $trxDate);
            
            return response()->json([
                'success' => true,
                'refNumber' => $result['refNumber'],
                'components' => $result['components']
            ]);
            
        } catch (\Exception $e) {
            return $this->logAndReturnError($e, 'Error generating RefNumber', [
                'dept_id' => $request->input('dept_id'),
                'trx_date' => $request->input('trx_date')
            ]);
        }
    }

    /**
     * Search items
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function searchItems(Request $request)
    {
        if (!$this->checkPermission(self::MODULE_ID, 'Open')) {
            return $this->forbiddenResponse('You do not have permission to search items');
        }
        
        try {
            $user = Session::get('user');
            $deptId = $user['DeptId'] ?? 0;
            $keyword = $request->input('search', '');
            
            $items = $this->lookupService->searchItems($deptId, $keyword);
            
            return response()->json([
                'success' => true,
                'items' => $items
            ]);
        } catch (\Exception $e) {
            return $this->logAndReturnError($e, 'Error searching items');
        }
    }

    /**
     * Get Item PO/PR data for Add Items modal
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getItemPOPR(Request $request)
    {
        try {
            $user = Session::get('user');
            $userId = $user['UserId'] ?? null;
            
            if (!$userId) {
                return $this->unauthorizedResponse();
            }
            
            $items = $this->lookupService->getItemPOPR(
                $request->input('search', ''),
                $request->input('dept_id'),
                $request->input('doc_series', '')
            );
            
            return response()->json([
                'success' => true,
                'items' => $items,
                'count' => count($items),
                'doc_series' => $request->input('doc_series', '')
            ]);
            
        } catch (\Exception $e) {
            return $this->logAndReturnError($e, 'Error in getItemPOPR');
        }
    }

    // =========================================================================
    // DOCUMENT NUMBER GENERATION
    // =========================================================================

    /**
     * Generate document number using SP_ZDocNumbering
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function generateDocNo(Request $request)
    {
        if (!$this->checkPermission(self::MODULE_ID, 'ADD')) {
            return $this->forbiddenResponse('You do not have permission to create new documents');
        }
        
        try {
            $docType = $request->input('type', 'MEI-PO');
            $date = $request->input('date', date('Y-m-d'));
            $seriesNum = $this->seriesService->getSeriesNumberByCode($docType);
            
            // Validate doc series access if series exists
            if ($seriesNum && !$this->checkDocumentSeriesPermission(self::MODULE_ID, $seriesNum)) {
                Log::warning('User does not have access to document series', [
                    'userId' => session('user')['UserId'] ?? null,
                    'moduleId' => self::MODULE_ID,
                    'series' => $seriesNum,
                    'docType' => $docType
                ]);
                
                return response()->json([
                    'success' => false,
                    'message' => "You do not have permission to use document series {$seriesNum} ({$docType}).",
                    'code' => 'DOC_SERIES_ACCESS_DENIED',
                    'series' => $seriesNum,
                    'docType' => $docType
                ], 403);
            }
            
            $result = $this->documentService->generateDocNo($docType, $date);
            
            return response()->json(array_merge(['success' => true], $result));
            
        } catch (\Exception $e) {
            return $this->logAndReturnError($e, 'Error in generateDocNo', [
                'docType' => $request->input('type'),
                'date' => $request->input('date')
            ]);
        }
    }

    // =========================================================================
    // CRUD OPERATIONS
    // =========================================================================

    /**
     * Store new Material Received document
     * 
     * @param StoreReceivedRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(StoreReceivedRequest $request)
    {
        try {
            $seriesNum = $request->input('series_num');
            
            // Validate doc series access
            if (!$this->checkDocumentSeriesPermission(self::MODULE_ID, $seriesNum)) {
                return response()->json([
                    'success' => false,
                    'message' => "You do not have permission to use document series {$seriesNum}",
                    'code' => 'DOC_SERIES_ACCESS_DENIED'
                ], 403);
            }

            Log::info('Material Received - Store Request Data', [
                'series_num' => $request->input('series_num'),
                'doc_no' => $request->input('doc_no'),
                'dept_id' => $request->input('dept_id'),
                'items_count' => count($request->input('items', [])),
            ]);

            $result = $this->documentService->create($request->toServiceData());

            return response()->json([
                'success' => true,
                'message' => 'Document created successfully',
                'data' => $result
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return $this->validationErrorResponse($e->errors());

        } catch (\Exception $e) {
            Log::error('Failed to create Material Received document', [
                'error' => $e->getMessage(),
                'userId' => Session::get('user')['UserId'] ?? null
            ]);

            return $this->errorResponse('Failed to create document: ' . $e->getMessage());
        }
    }

    /**
     * Update existing Material Received document
     * 
     * @param UpdateReceivedRequest $request
     * @param string $trxUid
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(UpdateReceivedRequest $request, $trxUid)
    {
        try {
            $seriesNum = $request->input('series_num');
            
            // Validate doc series access
            if (!$this->checkDocumentSeriesPermission(self::MODULE_ID, $seriesNum)) {
                return response()->json([
                    'success' => false,
                    'message' => "You do not have permission to use document series {$seriesNum}",
                    'code' => 'DOC_SERIES_ACCESS_DENIED'
                ], 403);
            }

            Log::info('Material Received - Update Request Data', [
                'trx_uid' => $trxUid,
                'series_num' => $request->input('series_num'),
                'doc_no' => $request->input('doc_no'),
                'items_count' => count($request->input('items', [])),
            ]);

            $result = $this->documentService->update($trxUid, $request->toServiceData());

            return response()->json([
                'success' => true,
                'message' => 'Document updated successfully',
                'data' => $result
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return $this->validationErrorResponse($e->errors());

        } catch (\Exception $e) {
            Log::error('Failed to update Material Received document', [
                'trxUid' => $trxUid,
                'error' => $e->getMessage(),
                'userId' => Session::get('user')['UserId'] ?? null
            ]);

            return $this->errorResponse('Failed to update document: ' . $e->getMessage());
        }
    }

    /**
     * Delete Material Received document
     * 
     * @param string $trxUid
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($trxUid)
    {
        if (!$this->checkPermission(self::MODULE_ID, 'DELETE')) {
            return $this->forbiddenResponse('You do not have permission to delete documents', 'DELETE');
        }

        try {
            $this->documentService->delete($trxUid);

            return response()->json([
                'success' => true,
                'message' => 'Document deleted successfully',
                'data' => ['trx_uid' => $trxUid]
            ]);

        } catch (\Exception $e) {
            return $this->logAndReturnError($e, 'Failed to delete Material Received document', [
                'trxUid' => $trxUid
            ]);
        }
    }

    /**
     * Update detail items (inline edit)
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateDetails(Request $request)
    {
        if (!$this->checkPermission(self::MODULE_ID, 'EDIT')) {
            return $this->forbiddenResponse('You do not have permission to edit data', 'EDIT');
        }
        
        try {
            $trxUid = $request->input('trx_uid');
            $changes = $request->input('changes', []);
            
            if (empty($changes)) {
                return $this->errorResponse('No changes provided', 400);
            }
            
            $result = $this->lookupService->updateDetails($trxUid, $changes);
            
            return response()->json([
                'success' => true,
                'message' => 'Details updated successfully',
                'updated_count' => $result['updated_count'],
                'errors' => $result['errors']
            ]);
        } catch (\Exception $e) {
            return $this->logAndReturnError($e, 'Error in updateDetails');
        }
    }

    // =========================================================================
    // PERIOD MANAGEMENT
    // =========================================================================

    /**
     * Get periods list
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getPeriods(Request $request)
    {
        if (!$this->checkPermission(self::MODULE_ID, 'Open')) {
            return $this->forbiddenResponse('You do not have permission to access periods');
        }
        
        try {
            $periods = $this->lookupService->getPeriods(
                $request->input('sort_by', 'PeriodCode'),
                $request->input('sort_order', 'DESC')
            );
            
            return response()->json([
                'success' => true,
                'periods' => $periods
            ]);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage());
        }
    }

    /**
     * Save selected period to session
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function savePeriod(Request $request)
    {
        if (!$this->checkPermission(self::MODULE_ID, 'EDIT')) {
            return $this->forbiddenResponse('You do not have permission to change period settings');
        }
        
        try {
            $periodCode = $request->input('period_code');
            $journalPeriod = $request->input('journal_period');
            
            if (empty($periodCode)) {
                return $this->errorResponse('Period code is required', 400);
            }
            
            $periodCode = (int) $periodCode;
            
            $this->lookupService->savePeriod($periodCode, $journalPeriod);
            
            return response()->json([
                'success' => true,
                'message' => 'Period saved successfully',
                'period_code' => $periodCode,
                'journal_period' => $journalPeriod
            ]);
            
        } catch (\Exception $e) {
            return $this->logAndReturnError($e, 'Error saving period');
        }
    }

    // =========================================================================
    // APPROVAL WORKFLOW
    // =========================================================================

    /**
     * Get transaction log/history
     * 
     * @param string $trxUid
     * @return \Illuminate\Http\JsonResponse
     */
    public function getTransactionLog($trxUid)
    {
        try {
            $logs = $this->approvalService->getTransactionLog($trxUid);

            return response()->json([
                'success' => true,
                'data' => $logs,
                'trxUid' => $trxUid
            ]);

        } catch (\Exception $e) {
            return $this->logAndReturnError($e, 'Failed to fetch transaction log', [
                'trxUid' => $trxUid
            ]);
        }
    }

    /**
     * Print Document - Update LastDocStatus to 2 (Printed)
     * 
     * @param string $trxUid
     * @return \Illuminate\Http\JsonResponse
     */
    public function printDocument($trxUid)
    {
        try {
            $user = Session::get('user');
            $userId = $user['UserId'] ?? null;

            if (!$userId) {
                return $this->unauthorizedResponse();
            }

            if (!$this->checkPermission(self::MODULE_ID, 'Print')) {
                return $this->forbiddenResponse('You do not have permission to print documents');
            }

            $result = $this->approvalService->printDocument($trxUid, $userId);

            return response()->json([
                'success' => true,
                'message' => 'Document printed successfully.',
                'data' => $result
            ]);

        } catch (\Exception $e) {
            return $this->logAndReturnError($e, 'Error printing document', [
                'trx_uid' => $trxUid
            ]);
        }
    }

    /**
     * Approve Document by Department - Update LastDocStatus to 3
     * 
     * @param string $trxUid
     * @return \Illuminate\Http\JsonResponse
     */
    public function approveDept($trxUid)
    {
        try {
            $user = Session::get('user');
            $userId = $user['UserId'] ?? null;

            if (!$userId) {
                return $this->unauthorizedResponse();
            }

            if (!$this->checkPermission(self::MODULE_ID, 'AppDept')) {
                return $this->forbiddenResponse('You do not have permission to approve documents');
            }

            $result = $this->approvalService->approveDept($trxUid, $userId);

            return response()->json([
                'success' => true,
                'message' => 'Document approved successfully.',
                'data' => $result
            ]);

        } catch (\Exception $e) {
            if (strpos($e->getMessage(), 'must be printed') !== false ||
                strpos($e->getMessage(), 'already been approved') !== false) {
                return $this->errorResponse($e->getMessage(), 400);
            }
            
            return $this->logAndReturnError($e, 'Error approving document', [
                'trx_uid' => $trxUid
            ]);
        }
    }

    /**
     * Get available actions for document based on status
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getAvailableActions(Request $request)
    {
        try {
            $user = Session::get('user');
            $userId = $user['UserId'] ?? 0;
            $docStatus = $request->input('doc_status', 1);
            
            $actions = $this->approvalService->getAvailableActions($userId, $docStatus);
            
            return response()->json([
                'success' => true,
                'actions' => $actions
            ]);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage());
        }
    }

    /**
     * Get approval history
     * 
     * @param string $trxUid
     * @return \Illuminate\Http\JsonResponse
     */
    public function getApprovalHistory($trxUid)
    {
        try {
            $history = $this->approvalService->getApprovalHistory($trxUid);
            
            return response()->json([
                'success' => true,
                'history' => $history
            ]);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage());
        }
    }

    /**
     * Approve inter-warehouse transfer
     * 
     * @param Request $request
     * @param string $trxUid
     * @return \Illuminate\Http\JsonResponse
     */
    public function approve(Request $request, $trxUid)
    {
        try {
            $user = Session::get('user');
            $userId = $user['UserId'] ?? null;
            
            if (!$userId) {
                return $this->unauthorizedResponse();
            }
            
            $result = $this->approvalService->approveInterWarehouse(
                $trxUid,
                $userId,
                $request->input('dept_id_to', 0)
            );

            return response()->json([
                'success' => true,
                'message' => 'Inter-warehouse transfer approved successfully',
                'data' => array_merge($result, [
                    'approved_by' => $user['UserName'] ?? 'Unknown'
                ])
            ]);

        } catch (\Exception $e) {
            if (strpos($e->getMessage(), 'not found') !== false ||
                strpos($e->getMessage(), 'not an inter-warehouse') !== false ||
                strpos($e->getMessage(), 'already been approved') !== false) {
                return $this->errorResponse($e->getMessage(), 400);
            }
            
            return $this->logAndReturnError($e, 'Error in approve', [
                'trxUid' => $trxUid
            ]);
        }
    }
}
