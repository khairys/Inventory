<?php

namespace App\Http\Controllers\Material;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\{Border, Fill, Alignment};

/**
 * Material Issued Controller
 * Halaman transaksi keluar barang (RMOUT)
 * 
 * Stored Procedures:
 * - List: SP_Gridutama_RMOUT
 * - Generate DocNo: SP_ZDocNumbering (Series 273)
 * - Item Search: SP_Cari_StockRM
 * - Dept List: V_HR_mOrganization
 * - Ship To: SP_Gridutama_BP
 * - Vehicles: Query INV_sDET_ScanHistory
 * - Drivers: V_HR_Driver
 */
class IssuedController extends Controller
{
    /**
     * Menampilkan halaman utama Material Issued
     * Menggunakan SP_Gridutama_RMOUT dengan @nGrid=1
     */
    public function index(Request $request)
    {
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
     * Menampilkan detail dokumen tunggal untuk editing
     * Menggunakan SP_Gridutama_RMOUT dengan @nGrid=1 dan @nGrid=0
     */
    public function show($docNo)
    {
        $user = Session::get('user');
        $deptId = $user['DeptId'] ?? 0;
        
        try {
            $documents = collect(DB::select("EXEC SP_Gridutama_RMOUT ?, ?, ?, ?, ?, ?, ?", [
                1, 0, 'SKI', date('Y-01-01'), date('Y-12-31'), 0, $deptId
            ]));
            
            $document = $documents->firstWhere('DocNo', $docNo);
            
            if (!$document) {
                return response()->json(['success' => false, 'message' => 'Document not found'], 404);
            }
            
            $items = collect(DB::select("EXEC SP_Gridutama_RMOUT ?, ?, ?, ?, ?, ?, ?", [
                0, 0, 'SKI', date('Y-01-01'), date('Y-12-31'), 0, $deptId
            ]));
            
            $detailItems = $items->where('TRX_UID', $document->TRX_UID)->values();
            
            return response()->json([
                'success' => true,
                'document' => $document,
                'items' => $detailItems
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Mengambil daftar departemen tujuan
     * Menggunakan view: V_HR_mOrganization
     */
    public function getDepartments()
    {
        try {
            $departments = DB::select(
                "SELECT Id, Department, Initial FROM V_HR_mOrganization 
                 WHERE Department IS NOT NULL ORDER BY Department"
            );
            
            return response()->json(['success' => true, 'departments' => $departments]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Mengambil daftar ship to / business partner
     * Menggunakan SP: SP_Gridutama_BP dengan @nGrid=1
     */
    public function getShipTo(Request $request)
    {
        try {
            $search = $request->input('search', '');
            $businessPartners = collect(DB::select("EXEC SP_Gridutama_BP ?", [1]))
                ->filter(fn($bp) => $bp->Active == 1 && (
                    empty($search) || 
                    stripos($bp->Name, $search) !== false || 
                    stripos($bp->BP_Code, $search) !== false
                ))->values();
            
            return response()->json(['success' => true, 'data' => $businessPartners]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Mengambil daftar nomor kendaraan
     * Query dari table: INV_sDET_ScanHistory
     */
    public function getVehicles(Request $request)
    {
        try {
            $search = $request->input('search', '');
            $query = "SELECT DISTINCT VehicleNo FROM INV_sDET_ScanHistory 
                      WHERE VehicleNo IS NOT NULL AND VehicleNo <> ''";
            
            $vehicles = empty($search) 
                ? DB::select($query . " ORDER BY VehicleNo")
                : DB::select($query . " AND VehicleNo LIKE ?", ['%' . $search . '%']);
            
            return response()->json(['success' => true, 'data' => $vehicles]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Mengambil daftar driver/pengemudi
     * Menggunakan view: V_HR_Driver
     */
    public function getDrivers(Request $request)
    {
        try {
            $search = $request->input('search', '');
            $query = "SELECT Id as EmployeeNo, DriverName as FullName FROM V_HR_Driver";
            
            $drivers = empty($search)
                ? DB::select($query . " ORDER BY DriverName")
                : DB::select($query . " WHERE DriverName LIKE ? ORDER BY DriverName", ['%' . $search . '%']);
            
            return response()->json(['success' => true, 'data' => $drivers]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Mencari item stock untuk Material Issued
     * Menggunakan SP: SP_Cari_StockRM
     * Parameters: @cKeyword, @nDeptId, @cLocation, @nSeriesId
     */
    public function searchStock(Request $request)
    {
        try {
            $items = DB::select("EXEC SP_Cari_StockRM ?, ?, ?, ?", [
                $request->input('search', ''),
                $request->input('dept_id', 0),
                $request->input('location', 'SKI'),
                $request->input('series', 273)
            ]);
            
            return response()->json(['success' => true, 'items' => $items]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Generate nomor dokumen otomatis
     * Menggunakan SP: SP_ZDocNumbering dengan @nSeriesId=273
     * Parameter: @nDate, @nSeriesId
     */
    public function generateDocNo(Request $request)
    {
        try {
            $docInfo = DB::selectOne("EXEC SP_ZDocNumbering ?, ?", [
                $request->input('date', date('Y-m-d')),
                $request->input('series', 273)
            ]);
            
            if (!$docInfo) {
                return response()->json(['success' => false, 'message' => 'Failed to generate document number'], 500);
            }
            
            return response()->json([
                'success' => true,
                'docNo' => $docInfo->DocNo,
                'docNum' => $docInfo->DocNum,
                'uniqueId' => $docInfo->NoUnik
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Mengambil detail items dari transaksi tertentu
     * Menggunakan SP_Gridutama_RMOUT dengan @nGrid=0
     */
    public function getDetailItems($trxUid)
    {
        $user = Session::get('user');
        $deptId = $user['DeptId'] ?? 0;
        
        try {
            $items = collect(DB::select("EXEC SP_Gridutama_RMOUT ?, ?, ?, ?, ?, ?, ?", [
                0, 0, 'SKI', date('Y-01-01'), date('Y-12-31'), 0, $deptId
            ]));
            
            $detailItems = $items->where('TRX_UID', $trxUid)->values();
            
            return response()->json(['success' => true, 'items' => $detailItems]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function export(Request $request)
    {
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

            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();
            $spreadsheet->getProperties()
                ->setCreator("IMAP Inventory")
                ->setTitle("Material Issued Report");

            $headers = ['Date', 'Doc Series', 'Doc No', 'Reff No', 'Dept From', 'Dept To', 'Vehicle', 'Driver', 'Ship To', 'Location', 'Remark', 'Status'];
            foreach ($headers as $col => $header) {
                $sheet->setCellValue(chr(65 + $col) . '1', $header);
            }

            $sheet->getStyle('A1:L1')->applyFromArray([
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '4472C4']],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]]
            ]);

            $row = 2;
            foreach ($documents as $item) {
                $sheet->setCellValue('A' . $row, date('d/m/Y', strtotime($item->TRX_Date)));
                $sheet->setCellValue('B' . $row, $item->DocSeriesName ?? 'N/A');
                $sheet->setCellValue('C' . $row, $item->DocNo);
                $sheet->setCellValue('D' . $row, $item->ReffNo ?? '');
                $sheet->setCellValue('E' . $row, $item->DeptFrom ?? '');
                $sheet->setCellValue('F' . $row, $item->DeptTo ?? '');
                $sheet->setCellValue('G' . $row, $item->VehicleNo ?? '');
                $sheet->setCellValue('H' . $row, $item->DriverName ?? '');
                $sheet->setCellValue('I' . $row, $item->ShipTo ?? '');
                $sheet->setCellValue('J' . $row, $item->Location ?? '');
                $sheet->setCellValue('K' . $row, $item->Remarks ?? '');
                $sheet->setCellValue('L' . $row, $item->DataStatus ?? '');
                $row++;
            }

            foreach (range('A', 'L') as $col) {
                $sheet->getColumnDimension($col)->setAutoSize(true);
            }

            $writer = new Xlsx($spreadsheet);
            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment;filename="Material_Issued_' . date('Ymd_His') . '.xlsx"');
            header('Cache-Control: max-age=0');
            
            $writer->save('php://output');
            exit;
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Export detail items dari dokumen tertentu ke Excel
     * Khusus untuk export dari halaman detail view
     */
    public function exportDetail($docNo)
    {
        $user = Session::get('user');
        $deptId = $user['DeptId'] ?? 0;
        
        try {
            // Get document header
            $documents = collect(DB::select("EXEC SP_Gridutama_RMOUT ?, ?, ?, ?, ?, ?, ?", [
                1, 0, 'SKI', date('Y-01-01'), date('Y-12-31'), 0, $deptId
            ]));
            
            $document = $documents->firstWhere('DocNo', $docNo);
            
            if (!$document) {
                return response()->json(['success' => false, 'message' => 'Document not found'], 404);
            }
            
            // Get detail items
            $items = collect(DB::select("EXEC SP_Gridutama_RMOUT ?, ?, ?, ?, ?, ?, ?", [
                0, 0, 'SKI', date('Y-01-01'), date('Y-12-31'), 0, $deptId
            ]));
            
            $detailItems = $items->where('TRX_UID', $document->TRX_UID)->values();

            // Create spreadsheet
            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();
            $spreadsheet->getProperties()
                ->setCreator("IMAP Inventory")
                ->setTitle("Material Issued Detail - " . $docNo);

            // Header dokumen
            $sheet->mergeCells('A1:J1');
            $sheet->setCellValue('A1', 'MATERIAL ISSUED DETAIL');
            $sheet->getStyle('A1')->applyFromArray([
                'font' => ['bold' => true, 'size' => 14],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER]
            ]);

            // Info dokumen
            $row = 3;
            $sheet->setCellValue('A' . $row, 'Doc No:');
            $sheet->setCellValue('B' . $row, $document->DocNo);
            $sheet->setCellValue('D' . $row, 'Date:');
            $sheet->setCellValue('E' . $row, date('d/m/Y', strtotime($document->TRX_Date)));
            $row++;
            
            $sheet->setCellValue('A' . $row, 'From Dept:');
            $sheet->setCellValue('B' . $row, $document->DeptFrom ?? '');
            $sheet->setCellValue('D' . $row, 'To Dept:');
            $sheet->setCellValue('E' . $row, $document->DeptTo ?? '');
            $row++;
            
            $sheet->setCellValue('A' . $row, 'Ship To:');
            $sheet->setCellValue('B' . $row, $document->ShipTo ?? '');
            $sheet->setCellValue('D' . $row, 'Vehicle:');
            $sheet->setCellValue('E' . $row, $document->VehicleNo ?? '');
            $row++;
            
            $sheet->setCellValue('A' . $row, 'Driver:');
            $sheet->setCellValue('B' . $row, $document->DriverName ?? '');
            $sheet->setCellValue('D' . $row, 'Status:');
            $sheet->setCellValue('E' . $row, $document->DataStatus ?? '');
            $row += 2;

            // Header tabel detail items
            $headers = ['Job Order', 'Item Code', 'Item Name', 'Brand', 'Qty Out', 'Unit', 'Line Remark'];
            $col = 0;
            foreach ($headers as $header) {
                $sheet->setCellValue(chr(65 + $col) . $row, $header);
                $col++;
            }

            $sheet->getStyle('A' . $row . ':G' . $row)->applyFromArray([
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '4472C4']],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]]
            ]);

            // Data items
            $row++;
            foreach ($detailItems as $item) {
                $sheet->setCellValue('A' . $row, $item->JobOrder ?? '');
                $sheet->setCellValue('B' . $row, $item->ItemCode ?? '');
                $sheet->setCellValue('C' . $row, $item->ItemName ?? '');
                $sheet->setCellValue('D' . $row, $item->Brand ?? '');
                $sheet->setCellValue('E' . $row, $item->QtyOut ?? 0);
                $sheet->setCellValue('F' . $row, $item->UnitContent ?? '');
                $sheet->setCellValue('G' . $row, $item->LineRemark ?? '');
                $row++;
            }

            // Auto-size columns
            foreach (range('A', 'G') as $col) {
                $sheet->getColumnDimension($col)->setAutoSize(true);
            }

            // Output file
            $writer = new Xlsx($spreadsheet);
            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment;filename="Material_Issued_Detail_' . $docNo . '_' . date('Ymd_His') . '.xlsx"');
            header('Cache-Control: max-age=0');
            
            $writer->save('php://output');
            exit;
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
}
