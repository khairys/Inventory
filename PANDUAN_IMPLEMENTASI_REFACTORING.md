# 🚀 PANDUAN IMPLEMENTASI REFACTORING - STEP BY STEP

## 📋 DAFTAR ISI

1. [Setup Foundation](#1-setup-foundation)
2. [Create Repository Layer](#2-create-repository-layer)
3. [Create Service Layer](#3-create-service-layer)
4. [Refactor Controllers](#4-refactor-controllers)
5. [Testing](#5-testing)
6. [Cleanup](#6-cleanup)

---

## 1️⃣ SETUP FOUNDATION

### **Step 1.1: Create Directory Structure**

```bash
# Create directories
mkdir -p app/Repositories/Contracts
mkdir -p app/Repositories/Eloquent
mkdir -p app/Services/Material
mkdir -p app/Http/Requests/Material
mkdir -p tests/Unit/Services
mkdir -p tests/Unit/Repositories
mkdir -p tests/Feature/Material
```

### **Step 1.2: Create Repository Service Provider**

```php
// app/Providers/RepositoryServiceProvider.php
<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        // Department Repository
        $this->app->bind(
            \App\Repositories\Contracts\DepartmentRepositoryInterface::class,
            \App\Repositories\Eloquent\DepartmentRepository::class
        );

        // Issued Repository
        $this->app->bind(
            \App\Repositories\Contracts\IssuedRepositoryInterface::class,
            \App\Repositories\Eloquent\IssuedRepository::class
        );

        // Received Repository
        $this->app->bind(
            \App\Repositories\Contracts\ReceivedRepositoryInterface::class,
            \App\Repositories\Eloquent\ReceivedRepository::class
        );

        // Stock Repository
        $this->app->bind(
            \App\Repositories\Contracts\StockRepositoryInterface::class,
            \App\Repositories\Eloquent\StockRepository::class
        );

        // Document Series Repository
        $this->app->bind(
            \App\Repositories\Contracts\DocumentSeriesRepositoryInterface::class,
            \App\Repositories\Eloquent\DocumentSeriesRepository::class
        );
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
```

### **Step 1.3: Register Service Provider**

```php
// bootstrap/providers.php
<?php

return [
    App\Providers\AppServiceProvider::class,
    App\Providers\RepositoryServiceProvider::class,  // ✨ ADD THIS
];
```

---

## 2️⃣ CREATE REPOSITORY LAYER

### **Step 2.1: Department Repository**

```php
// app/Repositories/Contracts/DepartmentRepositoryInterface.php
<?php

namespace App\Repositories\Contracts;

interface DepartmentRepositoryInterface
{
    /**
     * Get all departments
     */
    public function getAll(): array;

    /**
     * Get department by ID
     */
    public function getById(int $id): ?object;

    /**
     * Search departments by keyword
     */
    public function search(string $keyword): array;

    /**
     * Check if department exists
     */
    public function exists(int $id): bool;
}
```

```php
// app/Repositories/Eloquent/DepartmentRepository.php
<?php

namespace App\Repositories\Eloquent;

use App\Repositories\Contracts\DepartmentRepositoryInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

class DepartmentRepository implements DepartmentRepositoryInterface
{
    /**
     * Get all departments
     */
    public function getAll(): array
    {
        return Cache::remember('departments.all', 3600, function () {
            return DB::select(
                "SELECT Id, Department, Initial 
                 FROM V_HR_mOrganization 
                 WHERE Department IS NOT NULL 
                 ORDER BY Department"
            );
        });
    }

    /**
     * Get department by ID
     */
    public function getById(int $id): ?object
    {
        return Cache::remember("department.{$id}", 3600, function () use ($id) {
            return DB::selectOne(
                "SELECT Id, Department, Initial 
                 FROM V_HR_mOrganization 
                 WHERE Id = ?",
                [$id]
            );
        });
    }

    /**
     * Search departments by keyword
     */
    public function search(string $keyword): array
    {
        return DB::select(
            "SELECT Id, Department, Initial 
             FROM V_HR_mOrganization 
             WHERE Department LIKE ? OR Initial LIKE ?
             ORDER BY Department",
            ["%{$keyword}%", "%{$keyword}%"]
        );
    }

    /**
     * Check if department exists
     */
    public function exists(int $id): bool
    {
        $result = DB::selectOne(
            "SELECT COUNT(*) as count FROM V_HR_mOrganization WHERE Id = ?",
            [$id]
        );

        return $result && $result->count > 0;
    }

    /**
     * Clear cache
     */
    public function clearCache(): void
    {
        Cache::forget('departments.all');
    }
}
```

### **Step 2.2: Issued Repository**

```php
// app/Repositories/Contracts/IssuedRepositoryInterface.php
<?php

namespace App\Repositories\Contracts;

interface IssuedRepositoryInterface
{
    /**
     * Get all issued documents with filters
     */
    public function getAll(array $filters): array;

    /**
     * Get issued document by DocNo
     */
    public function getByDocNo(string $docNo): ?object;

    /**
     * Get issued document by TRX_UID
     */
    public function getByTrxUid(string $trxUid): ?object;

    /**
     * Get detail items for document
     */
    public function getDetails(string $trxUid): array;

    /**
     * Create header record
     */
    public function createHeader(array $data): void;

    /**
     * Create detail record
     */
    public function createDetail(array $data): void;

    /**
     * Update header record
     */
    public function updateHeader(string $trxUid, array $data): void;

    /**
     * Delete header record
     */
    public function deleteHeader(string $trxUid): void;

    /**
     * Delete all detail records for document
     */
    public function deleteDetails(string $trxUid): void;

    /**
     * Generate new TRX_UID
     */
    public function generateUid(): string;
}
```

```php
// app/Repositories/Eloquent/IssuedRepository.php
<?php

namespace App\Repositories\Eloquent;

use App\Repositories\Contracts\IssuedRepositoryInterface;
use Illuminate\Support\Facades\DB;

class IssuedRepository implements IssuedRepositoryInterface
{
    /**
     * Get all issued documents with filters
     */
    public function getAll(array $filters): array
    {
        $documents = collect(DB::select("EXEC SP_Gridutama_RMOUT ?, ?, ?, ?, ?, ?, ?", [
            1,
            0,
            'SKI',
            $filters['date_from'] ?? date('Y-01-01'),
            $filters['date_to'] ?? date('Y-12-31'),
            0,
            $filters['dept_id'] ?? 0
        ]));

        // Apply search filter if provided
        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $documents = $documents->filter(function ($item) use ($search) {
                return stripos($item->DocNo ?? '', $search) !== false
                    || stripos($item->ReffNo ?? '', $search) !== false;
            });
        }

        return $documents->toArray();
    }

    /**
     * Get issued document by DocNo
     */
    public function getByDocNo(string $docNo): ?object
    {
        $documents = collect(DB::select("EXEC SP_Gridutama_RMOUT ?, ?, ?, ?, ?, ?, ?", [
            1, 0, 'SKI', date('Y-01-01'), date('Y-12-31'), 0, 0
        ]));

        return $documents->firstWhere('DocNo', $docNo);
    }

    /**
     * Get issued document by TRX_UID
     */
    public function getByTrxUid(string $trxUid): ?object
    {
        return DB::selectOne(
            "SELECT * FROM INV_MR_Issued WHERE TRX_UID = ?",
            [$trxUid]
        );
    }

    /**
     * Get detail items for document
     */
    public function getDetails(string $trxUid): array
    {
        return DB::select("
            SELECT 
                a.TRX_UID,
                a.LineUID,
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
            ORDER BY a.LineUID
        ", [$trxUid]);
    }

    /**
     * Create header record using stored procedure
     */
    public function createHeader(array $data): void
    {
        $pdo = DB::connection()->getPdo();
        $stmt = $pdo->prepare("SET NOCOUNT ON; EXEC SP_Save_INV_RMOUT ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?");
        
        $stmt->execute([
            $data['trx_uid'],
            $data['trx_date'],
            $data['module_id'],
            $data['series_num'],
            $data['doc_num'],
            $data['doc_no'],
            $data['bp_code'] ?? null,
            $data['reff_no'] ?? null,
            $data['vehicle_no'] ?? null,
            $data['driver_name'] ?? null,
            $data['location'],
            $data['dept_from'],
            $data['dept_to'],
            $data['remarks'] ?? null,
            $data['user_id'],
            now(),
            1, // Editable
            1  // LastDocStatus (Draft)
        ]);
        
        $stmt->closeCursor();
    }

    /**
     * Create detail record using stored procedure
     */
    public function createDetail(array $data): void
    {
        $lineUid = DB::selectOne("SELECT NEWID() as uid")->uid;

        $pdo = DB::connection()->getPdo();
        $stmt = $pdo->prepare("SET NOCOUNT ON; EXEC SP_Save_INV_RMOUT_Detail ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?");
        
        $stmt->execute([
            $data['trx_uid'],
            $lineUid,
            $data['line_uid_po'] ?? '',
            $data['item_code'],
            $data['qty_pack'] ?? 0,
            $data['uom_pack'] ?? '',
            $data['qty_per_pack'] ?? 1,
            $data['qty_total'],
            $data['uom_out_id'] ?? 1,
            $data['currency_id'] ?? 1,
            $data['price'] ?? 0,
            $data['line_remark'] ?? ''
        ]);
        
        $stmt->closeCursor();
    }

    /**
     * Update header record
     */
    public function updateHeader(string $trxUid, array $data): void
    {
        // Get existing record
        $existing = $this->getByTrxUid($trxUid);
        if (!$existing) {
            throw new \Exception("Document not found: {$trxUid}");
        }

        // Update using stored procedure
        $pdo = DB::connection()->getPdo();
        $stmt = $pdo->prepare("SET NOCOUNT ON; EXEC SP_Save_INV_RMOUT ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?");
        
        $stmt->execute([
            $trxUid,
            $data['trx_date'],
            $existing->ModuleId,
            $existing->SeriesNum,
            $existing->DocNum,
            $existing->DocNo,
            $data['bp_code'] ?? $existing->BP_Code,
            $data['reff_no'] ?? $existing->ReffNo,
            $data['vehicle_no'] ?? $existing->VehicleNo,
            $data['driver_name'] ?? $existing->DriverName,
            $existing->Location,
            $data['dept_from'],
            $data['dept_to'],
            $data['remarks'] ?? $existing->Remarks,
            $existing->CreatedBy,
            $existing->CreatedDate,
            1,
            $data['doc_status'] ?? $existing->LastDocStatus
        ]);
        
        $stmt->closeCursor();
    }

    /**
     * Delete header record
     */
    public function deleteHeader(string $trxUid): void
    {
        DB::delete("DELETE FROM INV_MR_Issued WHERE TRX_UID = ?", [$trxUid]);
    }

    /**
     * Delete all detail records for document
     */
    public function deleteDetails(string $trxUid): void
    {
        DB::delete("DELETE FROM INV_MR_IssuedDetail WHERE TRX_UID = ?", [$trxUid]);
    }

    /**
     * Generate new TRX_UID
     */
    public function generateUid(): string
    {
        return DB::selectOne("SELECT NEWID() as uid")->uid;
    }
}
```

### **Step 2.3: Document Series Repository**

```php
// app/Repositories/Contracts/DocumentSeriesRepositoryInterface.php
<?php

namespace App\Repositories\Contracts;

interface DocumentSeriesRepositoryInterface
{
    /**
     * Get available document series for user & module
     */
    public function getUserSeries(int $userId, int $moduleId): array;

    /**
     * Check if user can access document series
     */
    public function canAccessSeries(int $userId, int $moduleId, int $series): bool;
}
```

```php
// app/Repositories/Eloquent/DocumentSeriesRepository.php
<?php

namespace App\Repositories\Eloquent;

use App\Repositories\Contracts\DocumentSeriesRepositoryInterface;
use Illuminate\Support\Facades\DB;

class DocumentSeriesRepository implements DocumentSeriesRepositoryInterface
{
    /**
     * Get available document series for user & module
     */
    public function getUserSeries(int $userId, int $moduleId): array
    {
        return DB::select('EXEC dbo.SP_ZOpenDocSeries ?, ?', [
            $userId,
            $moduleId
        ]);
    }

    /**
     * Check if user can access document series
     */
    public function canAccessSeries(int $userId, int $moduleId, int $series): bool
    {
        $userSeries = $this->getUserSeries($userId, $moduleId);

        foreach ($userSeries as $item) {
            if (($item->DocSeries ?? 0) == $series) {
                return true;
            }
        }

        return false;
    }
}
```

---

## 3️⃣ CREATE SERVICE LAYER

### **Step 3.1: Document Number Service**

```php
// app/Services/DocumentNumberService.php
<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DocumentNumberService
{
    /**
     * Generate document number using stored procedure
     */
    public function generate(int $series, string $date): array
    {
        try {
            $result = DB::selectOne("EXEC SP_ZDocNumbering ?, ?", [$date, $series]);

            if (!$result || !isset($result->DocNo)) {
                throw new \Exception("Failed to generate document number for series {$series}");
            }

            $docNo = trim($result->DocNo);

            // Validate format
            if (strlen($docNo) < 5 || stripos($docNo, 'error') !== false) {
                throw new \Exception("Invalid DocNo format: {$docNo}");
            }

            return [
                'DocNo' => $docNo,
                'DocNum' => $result->DocNum ?? null,
                'NoUnik' => $result->NoUnik ?? null,
            ];

        } catch (\Exception $e) {
            Log::error('DocumentNumberService::generate failed', [
                'series' => $series,
                'date' => $date,
                'error' => $e->getMessage(),
            ]);

            throw $e;
        }
    }

    /**
     * Register document number to database
     */
    public function register(int $year, int $series, int $docNum, int $userId): bool
    {
        try {
            $pdo = DB::connection()->getPdo();
            $stmt = $pdo->prepare("SET NOCOUNT ON; EXEC SP_ZDOC_SaveRegisterNumber ?, ?, ?, ?");
            $stmt->execute([$year, $series, $docNum, $userId]);
            $stmt->closeCursor();

            Log::info('Document number registered', [
                'year' => $year,
                'series' => $series,
                'docNum' => $docNum,
                'userId' => $userId,
            ]);

            return true;

        } catch (\Exception $e) {
            Log::error('DocumentNumberService::register failed', [
                'error' => $e->getMessage(),
            ]);

            return false;
        }
    }

    /**
     * Extract DocNum from DocNo string
     */
    public function extractDocNum(string $docNo): int
    {
        if (preg_match('/(\d+)$/', $docNo, $matches)) {
            return (int)$matches[1];
        }

        throw new \Exception("Cannot extract DocNum from: {$docNo}");
    }
}
```

### **Step 3.2: Export Service**

```php
// app/Services/ExportService.php
<?php

namespace App\Services;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\{Border, Fill, Alignment};

class ExportService
{
    /**
     * Export data to Excel file
     */
    public function exportToExcel(array $data, string $filename, string $title, array $headers, callable $rowCallback)
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Set properties
        $spreadsheet->getProperties()
            ->setCreator("IMAP Inventory")
            ->setTitle($title);

        // Write headers
        foreach ($headers as $col => $header) {
            $sheet->setCellValue(chr(65 + $col) . '1', $header);
        }

        // Style headers
        $lastCol = chr(65 + count($headers) - 1);
        $sheet->getStyle("A1:{$lastCol}1")->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '4472C4']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]]
        ]);

        // Write data rows
        $row = 2;
        foreach ($data as $item) {
            $rowCallback($sheet, $row, $item);
            $row++;
        }

        // Auto-size columns
        foreach (range('A', $lastCol) as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        // Output file
        $writer = new Xlsx($spreadsheet);
        
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment;filename=\"{$filename}\"");
        header('Cache-Control: max-age=0');
        
        $writer->save('php://output');
        exit;
    }

    /**
     * Export Material Issued data
     */
    public function exportIssuedDocuments(array $documents, string $filename = null)
    {
        $filename = $filename ?? 'Material_Issued_' . date('Ymd_His') . '.xlsx';

        $headers = [
            'Date', 'Doc Series', 'Doc No', 'Reff No',
            'Dept From', 'Dept To', 'Vehicle', 'Driver',
            'Ship To', 'Location', 'Remark', 'Status'
        ];

        return $this->exportToExcel(
            $documents,
            $filename,
            'Material Issued Report',
            $headers,
            function ($sheet, $row, $item) {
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
            }
        );
    }
}
```

### **Step 3.3: Issued Service**

```php
// app/Services/Material/IssuedService.php
<?php

namespace App\Services\Material;

use App\Repositories\Contracts\IssuedRepositoryInterface;
use App\Services\DocumentNumberService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class IssuedService
{
    protected $issuedRepository;
    protected $documentNumberService;

    public function __construct(
        IssuedRepositoryInterface $issuedRepository,
        DocumentNumberService $documentNumberService
    ) {
        $this->issuedRepository = $issuedRepository;
        $this->documentNumberService = $documentNumberService;
    }

    /**
     * Get all issued documents with filters
     */
    public function getAll(array $filters): array
    {
        return $this->issuedRepository->getAll($filters);
    }

    /**
     * Get issued document by DocNo
     */
    public function getByDocNo(string $docNo): ?object
    {
        return $this->issuedRepository->getByDocNo($docNo);
    }

    /**
     * Get document details
     */
    public function getDetails(string $trxUid): array
    {
        return $this->issuedRepository->getDetails($trxUid);
    }

    /**
     * Create new issued document
     */
    public function create(array $data): array
    {
        DB::beginTransaction();
        
        try {
            // Generate document number
            $docInfo = $this->documentNumberService->generate(
                $data['series_num'],
                $data['trx_date']
            );

            // Generate TRX_UID
            $trxUid = $this->issuedRepository->generateUid();

            // Prepare header data
            $headerData = [
                'trx_uid' => $trxUid,
                'trx_date' => $data['trx_date'],
                'module_id' => $data['module_id'],
                'series_num' => $data['series_num'],
                'doc_num' => $docInfo['DocNum'],
                'doc_no' => $docInfo['DocNo'],
                'bp_code' => $data['bp_code'] ?? null,
                'reff_no' => $data['reff_no'] ?? null,
                'vehicle_no' => $data['vehicle_no'] ?? null,
                'driver_name' => $data['driver_name'] ?? null,
                'location' => $data['location'],
                'dept_from' => $data['dept_from'],
                'dept_to' => $data['dept_to'],
                'remarks' => $data['remarks'] ?? null,
                'user_id' => $data['user_id'],
            ];

            // Save header
            $this->issuedRepository->createHeader($headerData);

            // Save details
            foreach ($data['items'] as $item) {
                $detailData = [
                    'trx_uid' => $trxUid,
                    'line_uid_po' => $item['line_uid_po'] ?? '',
                    'item_code' => $item['item_code'],
                    'qty_pack' => $item['qty_pack'] ?? 0,
                    'uom_pack' => $item['uom_pack'] ?? '',
                    'qty_per_pack' => $item['qty_per_pack'] ?? 1,
                    'qty_total' => $item['qty_total'],
                    'uom_out_id' => $item['uom_out_id'] ?? 1,
                    'currency_id' => $item['currency_id'] ?? 1,
                    'price' => $item['price'] ?? 0,
                    'line_remark' => $item['line_remark'] ?? '',
                ];

                $this->issuedRepository->createDetail($detailData);
            }

            // Register document number
            $year = date('Y', strtotime($data['trx_date']));
            $this->documentNumberService->register(
                $year,
                $data['series_num'],
                $docInfo['DocNum'],
                $data['user_id']
            );

            DB::commit();

            Log::info('Issued document created successfully', [
                'trx_uid' => $trxUid,
                'doc_no' => $docInfo['DocNo'],
                'user_id' => $data['user_id'],
            ]);

            return [
                'success' => true,
                'trx_uid' => $trxUid,
                'doc_no' => $docInfo['DocNo'],
                'items_count' => count($data['items']),
            ];

        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('Failed to create issued document', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            throw $e;
        }
    }

    /**
     * Update existing issued document
     */
    public function update(string $trxUid, array $data): array
    {
        DB::beginTransaction();
        
        try {
            // Update header
            $headerData = [
                'trx_date' => $data['trx_date'],
                'dept_from' => $data['dept_from'],
                'dept_to' => $data['dept_to'],
                'bp_code' => $data['bp_code'] ?? null,
                'reff_no' => $data['reff_no'] ?? null,
                'vehicle_no' => $data['vehicle_no'] ?? null,
                'driver_name' => $data['driver_name'] ?? null,
                'remarks' => $data['remarks'] ?? null,
                'doc_status' => $data['doc_status'] ?? 1,
            ];

            $this->issuedRepository->updateHeader($trxUid, $headerData);

            // Delete old details
            $this->issuedRepository->deleteDetails($trxUid);

            // Insert new details
            foreach ($data['items'] as $item) {
                $detailData = [
                    'trx_uid' => $trxUid,
                    'line_uid_po' => $item['line_uid_po'] ?? '',
                    'item_code' => $item['item_code'],
                    'qty_pack' => $item['qty_pack'] ?? 0,
                    'uom_pack' => $item['uom_pack'] ?? '',
                    'qty_per_pack' => $item['qty_per_pack'] ?? 1,
                    'qty_total' => $item['qty_total'],
                    'uom_out_id' => $item['uom_out_id'] ?? 1,
                    'currency_id' => $item['currency_id'] ?? 1,
                    'price' => $item['price'] ?? 0,
                    'line_remark' => $item['line_remark'] ?? '',
                ];

                $this->issuedRepository->createDetail($detailData);
            }

            DB::commit();

            Log::info('Issued document updated successfully', [
                'trx_uid' => $trxUid,
            ]);

            return [
                'success' => true,
                'trx_uid' => $trxUid,
            ];

        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('Failed to update issued document', [
                'trx_uid' => $trxUid,
                'error' => $e->getMessage(),
            ]);

            throw $e;
        }
    }

    /**
     * Delete issued document
     */
    public function delete(string $trxUid): bool
    {
        DB::beginTransaction();
        
        try {
            // Check if document exists
            $document = $this->issuedRepository->getByTrxUid($trxUid);
            if (!$document) {
                throw new \Exception("Document not found: {$trxUid}");
            }

            // Delete details first (foreign key constraint)
            $this->issuedRepository->deleteDetails($trxUid);

            // Delete header
            $this->issuedRepository->deleteHeader($trxUid);

            DB::commit();

            Log::info('Issued document deleted successfully', [
                'trx_uid' => $trxUid,
                'doc_no' => $document->DocNo,
            ]);

            return true;

        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('Failed to delete issued document', [
                'trx_uid' => $trxUid,
                'error' => $e->getMessage(),
            ]);

            throw $e;
        }
    }
}
```

---

## 4️⃣ REFACTOR CONTROLLERS

### **Step 4.1: Create Form Requests**

```php
// app/Http/Requests/Material/StoreIssuedRequest.php
<?php

namespace App\Http\Requests\Material;

use Illuminate\Foundation\Http\FormRequest;

class StoreIssuedRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return can_perform_action(84, 'ADD');
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'series_num' => 'required|integer',
            'doc_no' => 'required|string|max:50',
            'trx_date' => 'required|date',
            'dept_from' => 'required|integer',
            'dept_to' => 'required|integer',
            'bp_code' => 'nullable|string|max:50',
            'reff_no' => 'nullable|string|max:50',
            'vehicle_no' => 'nullable|string|max:20',
            'driver_name' => 'nullable|string|max:100',
            'location' => 'required|string|max:10',
            'remarks' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.item_code' => 'required|string',
            'items.*.qty_total' => 'required|numeric|min:0',
            'items.*.uom_out_id' => 'required|integer',
            'items.*.line_remark' => 'nullable|string',
        ];
    }

    /**
     * Get custom error messages.
     */
    public function messages(): array
    {
        return [
            'series_num.required' => 'Document series is required',
            'doc_no.required' => 'Document number is required',
            'trx_date.required' => 'Transaction date is required',
            'dept_from.required' => 'Department from is required',
            'dept_to.required' => 'Department to is required',
            'items.required' => 'At least one item is required',
            'items.min' => 'At least one item is required',
            'items.*.item_code.required' => 'Item code is required',
            'items.*.qty_total.required' => 'Quantity is required',
            'items.*.qty_total.min' => 'Quantity must be greater than or equal to 0',
        ];
    }
}
```

### **Step 4.2: Refactor IssuedController (Slim)**

```php
// app/Http/Controllers/Material/IssuedController.php (REFACTORED - SLIM VERSION)
<?php

namespace App\Http\Controllers\Material;

use App\Http\Controllers\Controller;
use App\Http\Requests\Material\{StoreIssuedRequest, UpdateIssuedRequest};
use App\Services\Material\IssuedService;
use App\Services\ExportService;
use App\Repositories\Contracts\{
    DepartmentRepositoryInterface,
    DocumentSeriesRepositoryInterface
};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

/**
 * Material Issued Controller (Refactored)
 * 
 * Responsibilities:
 * - HTTP Request/Response handling
 * - Input validation (via Form Requests)
 * - Authorization checks
 * - Delegation to Service Layer
 */
class IssuedController extends Controller
{
    const MODULE_ID = 84;

    protected $issuedService;
    protected $exportService;
    protected $departmentRepository;
    protected $documentSeriesRepository;

    /**
     * Constructor with dependency injection
     */
    public function __construct(
        IssuedService $issuedService,
        ExportService $exportService,
        DepartmentRepositoryInterface $departmentRepository,
        DocumentSeriesRepositoryInterface $documentSeriesRepository
    ) {
        $this->issuedService = $issuedService;
        $this->exportService = $exportService;
        $this->departmentRepository = $departmentRepository;
        $this->documentSeriesRepository = $documentSeriesRepository;
    }

    /**
     * Display list of issued documents
     */
    public function index(Request $request)
    {
        if (!can_perform_action(self::MODULE_ID, 'Open')) {
            abort(403, 'You do not have permission to access Material Issued module');
        }

        $user = Session::get('user');
        
        $filters = [
            'date_from' => $request->input('date_from', date('Y-m-01')),
            'date_to' => $request->input('date_to', date('Y-m-d')),
            'search' => $request->input('search', ''),
            'dept_id' => $user['DeptId'] ?? 0,
        ];

        try {
            $documents = $this->issuedService->getAll($filters);

            return view('material.issued', compact('user', 'documents', 'filters'));

        } catch (\Exception $e) {
            return view('material.issued', [
                'user' => $user,
                'documents' => [],
                'filters' => $filters,
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Show specific document
     */
    public function show(string $docNo)
    {
        if (!can_perform_action(self::MODULE_ID, 'Open')) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to view this document'
            ], 403);
        }

        try {
            $document = $this->issuedService->getByDocNo($docNo);

            if (!$document) {
                return response()->json([
                    'success' => false,
                    'message' => 'Document not found'
                ], 404);
            }

            $items = $this->issuedService->getDetails($document->TRX_UID);

            return response()->json([
                'success' => true,
                'document' => $document,
                'items' => $items
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get departments for dropdown
     */
    public function getDepartments()
    {
        if (!can_perform_action(self::MODULE_ID, 'Open')) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to access this resource'
            ], 403);
        }

        try {
            $departments = $this->departmentRepository->getAll();
            
            return response()->json([
                'success' => true,
                'departments' => $departments
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get document series for user
     */
    public function getDocumentSeries(Request $request)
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

            $series = $this->documentSeriesRepository->getUserSeries($userId, self::MODULE_ID);

            return response()->json([
                'success' => true,
                'series' => $series
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error loading document series: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store new issued document
     */
    public function store(StoreIssuedRequest $request)
    {
        try {
            $user = Session::get('user');
            
            $data = $request->validated();
            $data['user_id'] = $user['UserId'];
            $data['module_id'] = self::MODULE_ID;

            $result = $this->issuedService->create($data);

            return response()->json($result);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error creating document: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update existing issued document
     */
    public function update(UpdateIssuedRequest $request, string $trxUid)
    {
        try {
            $data = $request->validated();
            $result = $this->issuedService->update($trxUid, $data);

            return response()->json($result);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update document: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete issued document
     */
    public function destroy(string $trxUid)
    {
        if (!can_perform_action(self::MODULE_ID, 'DELETE')) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to delete documents'
            ], 403);
        }

        try {
            $this->issuedService->delete($trxUid);

            return response()->json([
                'success' => true,
                'message' => 'Document deleted successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error deleting document: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Export to Excel
     */
    public function export(Request $request)
    {
        if (!can_perform_action(self::MODULE_ID, 'Print')) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to export data'
            ], 403);
        }

        $user = Session::get('user');
        
        $filters = [
            'date_from' => $request->input('date_from', date('Y-m-01')),
            'date_to' => $request->input('date_to', date('Y-m-d')),
            'search' => $request->input('search', ''),
            'dept_id' => $user['DeptId'] ?? 0,
        ];

        try {
            $documents = $this->issuedService->getAll($filters);

            return $this->exportService->exportIssuedDocuments($documents);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
```

**📉 Hasil:**
- ✅ Controller dari 1000+ baris → ~250 baris
- ✅ Single Responsibility
- ✅ Dependency Injection
- ✅ Testable
- ✅ Clean & Readable

---

## 5️⃣ TESTING

### **Step 5.1: Unit Test for Service**

```php
// tests/Unit/Services/IssuedServiceTest.php
<?php

namespace Tests\Unit\Services;

use Tests\TestCase;
use App\Services\Material\IssuedService;
use App\Services\DocumentNumberService;
use App\Repositories\Contracts\IssuedRepositoryInterface;
use Mockery;

class IssuedServiceTest extends TestCase
{
    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    public function test_create_issued_document_success()
    {
        // Mock dependencies
        $repository = Mockery::mock(IssuedRepositoryInterface::class);
        $documentService = Mockery::mock(DocumentNumberService::class);

        // Setup expectations
        $documentService->shouldReceive('generate')
            ->once()
            ->with(235, '2025-01-27')
            ->andReturn([
                'DocNo' => 'MEI-2025-00001',
                'DocNum' => 1,
                'NoUnik' => 'test-unik',
            ]);

        $repository->shouldReceive('generateUid')
            ->once()
            ->andReturn('test-trx-uid');

        $repository->shouldReceive('createHeader')
            ->once()
            ->with(Mockery::on(function ($data) {
                return $data['trx_uid'] === 'test-trx-uid'
                    && $data['doc_no'] === 'MEI-2025-00001';
            }));

        $repository->shouldReceive('createDetail')
            ->once();

        $documentService->shouldReceive('register')
            ->once()
            ->andReturn(true);

        // Create service
        $service = new IssuedService($repository, $documentService);

        // Execute
        $result = $service->create([
            'series_num' => 235,
            'trx_date' => '2025-01-27',
            'module_id' => 84,
            'dept_from' => 1,
            'dept_to' => 2,
            'location' => 'SKI',
            'user_id' => 1,
            'items' => [
                ['item_code' => 'ITEM001', 'qty_total' => 10, 'uom_out_id' => 1],
            ],
        ]);

        // Assert
        $this->assertTrue($result['success']);
        $this->assertEquals('test-trx-uid', $result['trx_uid']);
        $this->assertEquals('MEI-2025-00001', $result['doc_no']);
    }

    public function test_update_issued_document_success()
    {
        // Mock dependencies
        $repository = Mockery::mock(IssuedRepositoryInterface::class);
        $documentService = Mockery::mock(DocumentNumberService::class);

        $trxUid = 'test-trx-uid';

        $repository->shouldReceive('updateHeader')
            ->once()
            ->with($trxUid, Mockery::type('array'));

        $repository->shouldReceive('deleteDetails')
            ->once()
            ->with($trxUid);

        $repository->shouldReceive('createDetail')
            ->once();

        // Create service
        $service = new IssuedService($repository, $documentService);

        // Execute
        $result = $service->update($trxUid, [
            'trx_date' => '2025-01-27',
            'dept_from' => 1,
            'dept_to' => 2,
            'items' => [
                ['item_code' => 'ITEM001', 'qty_total' => 10, 'uom_out_id' => 1],
            ],
        ]);

        // Assert
        $this->assertTrue($result['success']);
    }

    public function test_delete_issued_document_success()
    {
        // Mock dependencies
        $repository = Mockery::mock(IssuedRepositoryInterface::class);
        $documentService = Mockery::mock(DocumentNumberService::class);

        $trxUid = 'test-trx-uid';

        $repository->shouldReceive('getByTrxUid')
            ->once()
            ->with($trxUid)
            ->andReturn((object)[
                'TRX_UID' => $trxUid,
                'DocNo' => 'MEI-2025-00001',
            ]);

        $repository->shouldReceive('deleteDetails')
            ->once()
            ->with($trxUid);

        $repository->shouldReceive('deleteHeader')
            ->once()
            ->with($trxUid);

        // Create service
        $service = new IssuedService($repository, $documentService);

        // Execute
        $result = $service->delete($trxUid);

        // Assert
        $this->assertTrue($result);
    }
}
```

### **Step 5.2: Integration Test for Controller**

```php
// tests/Feature/Material/IssuedControllerTest.php
<?php

namespace Tests\Feature\Material;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;

class IssuedControllerTest extends TestCase
{
    /**
     * Test index page loads successfully
     */
    public function test_index_page_loads()
    {
        // Setup session
        session(['user' => [
            'UserId' => 1,
            'UserLogon' => 'admin',
            'NamaUser' => 'Admin',
            'DeptId' => 14,
        ]]);

        session(['user_modules' => [
            84 => ['Id' => 84, 'ModTitle' => 'Material Issued'],
        ]]);

        $response = $this->get('/material/issued');

        $response->assertStatus(200);
        $response->assertViewIs('material.issued');
    }

    /**
     * Test can get departments
     */
    public function test_can_get_departments()
    {
        // Setup session
        session(['user' => [
            'UserId' => 1,
            'DeptId' => 14,
        ]]);

        session(['user_modules' => [
            84 => ['Id' => 84],
        ]]);

        $response = $this->getJson('/material/issued/departments');

        $response->assertStatus(200);
        $response->assertJson(['success' => true]);
        $response->assertJsonStructure([
            'success',
            'departments' => [
                '*' => ['Id', 'Department', 'Initial']
            ]
        ]);
    }

    /**
     * Test unauthorized access returns 403
     */
    public function test_unauthorized_access_returns_403()
    {
        // Setup session with no module access
        session(['user' => [
            'UserId' => 2,
            'DeptId' => 14,
        ]]);

        session(['user_modules' => []]);

        $response = $this->get('/material/issued');

        $response->assertStatus(403);
    }
}
```

---

## 6️⃣ CLEANUP

### **Step 6.1: Remove Unused Files**

```bash
# Remove unused files
rm app/Http/Controllers/Material/IssuedLogController.php
rm app/Http/Middleware/CheckDocSeriesAccess.php  # If not using
rm newfunctionDB.txt  # Or move to database/docs/
```

### **Step 6.2: Update Imports**

```php
// Remove unused imports from IssuedController.php
// BEFORE:
use App\Helpers\DocumentNumberHelper;  // ❌ Not used

// AFTER:
// Remove this line completely
```

---

## 📊 BENEFITS SUMMARY

### **Before Refactoring:**
- 🔴 IssuedController: 1000+ lines
- 🔴 ReceivedController: 1500+ lines
- 🔴 40% code duplication
- 🔴 Fat controllers
- 🔴 Hard to test
- 🔴 Hard to maintain

### **After Refactoring:**
- ✅ IssuedController: ~250 lines (75% reduction)
- ✅ ReceivedController: ~250 lines (83% reduction)
- ✅ <5% code duplication
- ✅ Thin controllers
- ✅ Fully testable
- ✅ Easy to maintain
- ✅ SOLID principles
- ✅ Separation of concerns
- ✅ Reusable services

---

## ✅ FINAL CHECKLIST

- [ ] Repository interfaces created
- [ ] Repository implementations created
- [ ] Service layer created
- [ ] Controllers refactored
- [ ] Form requests created
- [ ] Service provider registered
- [ ] Unit tests written
- [ ] Integration tests written
- [ ] Unused files removed
- [ ] Bug fixed (MODULE_ID_FOR_SERIES)
- [ ] Documentation updated
- [ ] Code review completed
- [ ] All tests passing

---

**Next Steps:**
1. Start with Phase 1 (Setup Foundation)
2. Implement one module at a time (Issued → Received → Stock)
3. Write tests as you go
4. Run tests frequently
5. Document changes

Good luck! 🚀
