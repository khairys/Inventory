/**
 * Material Received - Configuration Module
 * 
 * Contains all configuration, constants, and global settings
 * for Material Received functionality.
 * 
 * @module config
 */

// Module ID
export const MODULE_ID = 83;

// Global State
export const state = {
    documentTypes: [],
    currentDocSeries: null,
    currentPeriodeCode: window.APP_DATA?.periode || null,
    currentDocStatus: null,
    currentTRX_UID: null,
    hasFormChanged: false,
    originalFormData: {},
    alertCallback: null
};

// Routes (from window.APP_ROUTES)
export const routes = window.APP_ROUTES || {};

// API Endpoints
export const API = {
    index: routes.materialReceivedIndex,
    show: routes.materialReceivedShow,
    details: routes.materialReceivedDetails,
    updateDetails: routes.materialReceivedUpdateDetails,
    export: routes.materialReceivedExport,
    departments: routes.materialReceivedDepartments,
    documentSeries: routes.materialReceivedDocumentSeries,
    searchItems: routes.materialReceivedSearchItems,
    generateDocNo: routes.materialReceivedGenerateDocNo,
    getNextRefNumber: routes.materialReceivedGetNextRefNumber,
    suppliers: routes.materialReceivedSuppliers,
    getItemPOPR: routes.materialReceivedGetItemPOPR,
    periods: routes.materialReceivedPeriods,
    savePeriod: routes.materialReceivedSavePeriod,
    store: routes.materialReceivedStore,
    update: routes.materialReceivedUpdate,
    destroy: routes.materialReceivedDestroy,
    transactionLog: routes.materialReceivedTransactionLog,
    actionPrint: routes.materialReceivedActionPrint,
    actionAppDept: routes.materialReceivedActionAppDept
};

// Status Mappings
export const STATUS = {
    DRAFT: 1,
    DEPT_VERIFIED: 2,
    VERIFIED: 3
};

export const STATUS_LABELS = {
    [STATUS.DRAFT]: 'Draft',
    [STATUS.DEPT_VERIFIED]: 'Dept Verified',
    [STATUS.VERIFIED]: 'Verified'
};

export const STATUS_COLORS = {
    [STATUS.DRAFT]: 'bg-yellow-100 text-yellow-800',
    [STATUS.DEPT_VERIFIED]: 'bg-blue-100 text-blue-800',
    [STATUS.VERIFIED]: 'bg-green-100 text-green-800'
};

// Validation Rules
export const VALIDATION = {
    requiredFields: ['series_num', 'trx_date', 'dept_id'],
    minItems: 1,
    maxDocNoLength: 50,
    maxRefNumberLength: 50,
    maxRemarksLength: 255
};

// UI Constants
export const UI = {
    loadingDelay: 300, // ms
    toastDuration: 3000, // ms
    modalAnimationDuration: 200, // ms
    debounceDelay: 500 // ms for search
};

// Table Configuration
export const TABLE_CONFIG = {
    pageLength: 25,
    lengthMenu: [10, 25, 50, 100],
    responsive: true,
    autoWidth: false,
    language: {
        emptyTable: "No data available",
        info: "Showing _START_ to _END_ of _TOTAL_ entries",
        infoEmpty: "Showing 0 to 0 of 0 entries",
        infoFiltered: "(filtered from _MAX_ total entries)",
        lengthMenu: "Show _MENU_ entries",
        loadingRecords: "Loading...",
        processing: "Processing...",
        search: "Search:",
        zeroRecords: "No matching records found",
        paginate: {
            first: "First",
            last: "Last",
            next: "Next",
            previous: "Previous"
        }
    }
};

// CSRF Token
export const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

// Helper: Get current state
export function getState() {
    return state;
}

// Helper: Update state
export function setState(key, value) {
    state[key] = value;
}

// Helper: Reset state
export function resetState() {
    state.currentDocSeries = null;
    state.currentDocStatus = null;
    state.currentTRX_UID = null;
    state.hasFormChanged = false;
    state.originalFormData = {};
}

export default {
    MODULE_ID,
    state,
    routes,
    API,
    STATUS,
    STATUS_LABELS,
    STATUS_COLORS,
    VALIDATION,
    UI,
    TABLE_CONFIG,
    CSRF_TOKEN,
    getState,
    setState,
    resetState
};
