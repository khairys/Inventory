/**
 * Material Issued - Configuration & State Management
 * Module ID: 84
 * 
 * This module manages:
 * - Document type definitions
 * - Global state variables
 * - Constants and configuration
 */

// ================================
// DOCUMENT TYPE DEFINITIONS
// ================================

export const documentTypes = [
    {
        id: 'MEI',
        name: 'Penyerahan Barang Ke Gudang Lain (MEI)',
        code: 'MEI',
        icon: '📦',
        series: 235
    },
    {
        id: 'SKI-SKC',
        name: 'Pengiriman Antar Plant (SKI-SKC)',
        code: 'SKI-SKC',
        icon: '🚚',
        series: 242
    },
    {
        id: 'MEI-PROSES',
        name: 'Pengeluaran Barang Untuk Proses (MEI)',
        code: 'MEI-PROSES',
        icon: '⚙️',
        series: 243
    },
    {
        id: 'MEI-ADJ',
        name: 'Adjustment RM Stock OUT (MEI)',
        code: 'MEI-ADJ',
        icon: '📊',
        series: 244
    },
    {
        id: 'NONPEMBELIAN',
        name: 'Pengeluaran Barang Non Pembelian',
        code: 'NON-PO',
        icon: '📋',
        series: 247
    },
    {
        id: 'WIPFG',
        name: 'Penyerahan Hasil Produksi (WIP/FG)',
        code: 'WIP-FG',
        icon: '🏭',
        series: 273
    },
    {
        id: 'RETUR',
        name: 'Pengeluaran Barang (Retur/Dll)',
        code: 'RTR',
        icon: '↩️',
        series: 275
    }
];

// ================================
// MODULE CONSTANTS
// ================================

export const MODULE_ID = 84;
export const MODULE_NAME = 'Material Issued';

// Document Status
export const DOC_STATUS = {
    DRAFT: 1,
    PRINTED: 2,
    APPROVED: 3,
    CANCELLED: 99
};

export const DOC_STATUS_LABELS = {
    [DOC_STATUS.DRAFT]: 'Draft',
    [DOC_STATUS.PRINTED]: 'Printed',
    [DOC_STATUS.APPROVED]: 'Approved',
    [DOC_STATUS.CANCELLED]: 'Cancelled'
};

// ================================
// GLOBAL STATE
// ================================

export const state = {
    // Selected row data
    selectedRowTrxUid: null,
    selectedRowDocNo: null,
    
    // Current document status
    currentDocStatus: DOC_STATUS.DRAFT,
    currentTRX_UID: null,
    
    // Alert callback
    alertCallback: null,
    
    // DataTable instance
    dataTable: null,
    
    // Form mode: 'create' | 'edit' | 'view'
    formMode: 'create',
    
    // Current document type
    currentDocType: null,
    
    // Temp storage for detail items
    detailItems: [],
    
    // Form dirty flag
    isDirty: false
};

// ================================
// API ENDPOINTS
// ================================

export const endpoints = {
    index: '/material/issued',
    show: (docNo) => `/material/issued/${docNo}`,
    store: '/material/issued/store',
    update: (trxUid) => `/material/issued/update/${trxUid}`,
    destroy: (trxUid) => `/material/issued/destroy/${trxUid}`,
    print: (trxUid) => `/material/issued/action/print/${trxUid}`,
    approveDept: (trxUid) => `/material/issued/action/app-dept/${trxUid}`,
    
    // API endpoints
    documentSeries: '/material/issued/document-series',
    departments: '/material/issued/departments',
    shipTo: '/material/issued/shipto',
    vehicles: '/material/issued/vehicles',
    drivers: '/material/issued/drivers',
    stockRM: '/material/issued/stock-rm',
    searchStock: '/material/issued/search-stock',
    generateDocNo: '/material/issued/generate-docno',
    detailItems: (trxUid) => `/material/issued/detail-items/${trxUid}`,
    
    // Export endpoints
    export: '/material/issued/export',
    exportDetail: (docNo) => `/material/issued/export-detail/${docNo}`
};

// ================================
// STATE MANAGEMENT HELPERS
// ================================

export function resetState() {
    state.selectedRowTrxUid = null;
    state.selectedRowDocNo = null;
    state.currentDocStatus = DOC_STATUS.DRAFT;
    state.currentTRX_UID = null;
    state.formMode = 'create';
    state.currentDocType = null;
    state.detailItems = [];
    state.isDirty = false;
}

export function setSelectedRow(trxUid, docNo) {
    state.selectedRowTrxUid = trxUid;
    state.selectedRowDocNo = docNo;
}

export function setCurrentDocument(trxUid, docStatus) {
    state.currentTRX_UID = trxUid;
    state.currentDocStatus = docStatus || DOC_STATUS.DRAFT;
}

export function setFormMode(mode) {
    if (!['create', 'edit', 'view'].includes(mode)) {
        console.warn(`Invalid form mode: ${mode}`);
        return;
    }
    state.formMode = mode;
}

export function getDocumentTypeById(id) {
    return documentTypes.find(dt => dt.id === id);
}

export function getDocumentTypeBySeries(series) {
    return documentTypes.find(dt => dt.series === series);
}

export function isEditMode() {
    return state.formMode === 'edit' && state.currentTRX_UID !== null;
}

export function isCreateMode() {
    return state.formMode === 'create' && state.currentTRX_UID === null;
}

export function isViewMode() {
    return state.formMode === 'view';
}

// ================================
// CONFIGURATION
// ================================

export const config = {
    // DataTable settings
    dataTable: {
        pageLength: 10,
        language: {
            emptyTable: 'No data available',
            zeroRecords: 'No matching records found',
            info: 'Showing _START_ to _END_ of _TOTAL_ entries',
            infoEmpty: 'Showing 0 to 0 of 0 entries',
            infoFiltered: '(filtered from _MAX_ total entries)',
            search: 'Search:',
            paginate: {
                first: 'First',
                last: 'Last',
                next: 'Next',
                previous: 'Previous'
            }
        }
    },
    
    // Alert settings
    alert: {
        duration: 3000,
        position: 'top-right'
    },
    
    // Validation rules
    validation: {
        required: ['series_num', 'doc_no', 'trx_date', 'dept_from', 'dept_to'],
        minItems: 1
    },
    
    // Date format
    dateFormat: 'YYYY-MM-DD',
    
    // Decimal places
    decimalPlaces: 2
};

// ================================
// DEBUG MODE
// ================================

export const DEBUG = false;

export function log(...args) {
    if (DEBUG) {
        console.log(`[Material Issued]`, ...args);
    }
}

export function warn(...args) {
    if (DEBUG) {
        console.warn(`[Material Issued]`, ...args);
    }
}

export function error(...args) {
    console.error(`[Material Issued]`, ...args);
}
