/**
 * Material Issued - Main Entry Point
 * Module ID: 84
 * 
 * This is the main entry point for Material Issued module.
 * It initializes all sub-modules and sets up the application.
 */

import { state, documentTypes, MODULE_ID, MODULE_NAME, log } from './config.js';
import * as uiHelpers from './ui-helpers.js';
import * as api from './api.js';
import * as tableManager from './table-manager.js';
import * as modalManager from './modal-manager.js';
import * as formManager from './form-manager.js';
import * as documentOps from './document-operations.js';

// ================================
// INITIALIZATION
// ================================

/**
 * Initialize application on DOM ready
 */
function initializeApp() {
    log(`Initializing ${MODULE_NAME} (Module ${MODULE_ID})`);

    // Make documentTypes globally available for legacy code
    window.documentTypes = documentTypes;

    // Initialize form
    formManager.initializeForm();

    // Setup event listeners
    setupEventListeners();

    // Make modules available globally for debugging
    if (window.DEBUG || new URLSearchParams(window.location.search).get('debug') === 'true') {
        window.IssuedModules = {
            state,
            api,
            tableManager,
            modalManager,
            formManager,
            documentOps,
            uiHelpers
        };
        console.log('Material Issued modules exposed to window.IssuedModules');
    }

    log(`${MODULE_NAME} initialized successfully`);
}

/**
 * Setup event listeners
 */
function setupEventListeners() {
    // Enter key in search inputs (for modals)
    const searchInputs = [
        'customerSearch',
        'vehicleSearch',
        'driverSearch',
        'itemSearch'
    ];

    searchInputs.forEach(inputId => {
        const input = document.getElementById(inputId);
        if (input) {
            input.addEventListener('keypress', (e) => {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    const filterFunctionName = `filter${inputId.replace('Search', '')}s`;
                    if (window[filterFunctionName]) {
                        window[filterFunctionName]();
                    }
                }
            });
        }
    });

    // Date filter inputs
    const dateFrom = document.getElementById('dateFrom');
    const dateTo = document.getElementById('dateTo');
    const searchInput = document.getElementById('searchInput');

    if (dateFrom) {
        dateFrom.addEventListener('change', uiHelpers.filterByDate);
    }

    if (dateTo) {
        dateTo.addEventListener('change', uiHelpers.filterByDate);
    }

    if (searchInput) {
        searchInput.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') {
                e.preventDefault();
                uiHelpers.doSearch();
            }
        });
    }
    
    // Close dropdowns when clicking outside
    document.addEventListener('click', (e) => {
        if (!e.target.closest('.action-dropdown-container')) {
            document.querySelectorAll('.action-dropdown').forEach(dd => dd.classList.add('hidden'));
        }
    });

    log('Event listeners setup complete');
}

// ================================
// GLOBAL EXPORTS FOR LEGACY CODE
// ================================

// Export state
window.selectedRowTrxUid = state.selectedRowTrxUid;
window.selectedRowDocNo = state.selectedRowDocNo;
window.currentDocStatus = state.currentDocStatus;
window.currentTRX_UID = state.currentTRX_UID;

// Export UI helpers
window.setFieldDisabled = uiHelpers.setFieldDisabled;
window.customAlert = uiHelpers.customAlert;
window.customConfirm = uiHelpers.customConfirm;
window.closeCustomAlert = uiHelpers.closeCustomAlert;
window.showCustomAlert = uiHelpers.showCustomAlert;
window.toggleDocTypeDropdown = uiHelpers.toggleDocTypeDropdown;
window.filterByDate = uiHelpers.filterByDate;
window.doSearch = uiHelpers.doSearch;
window.selectRow = uiHelpers.selectRow;
window.markFormChanged = uiHelpers.markFormChanged;
window.captureFormData = uiHelpers.captureFormData;
window.checkFormChanged = uiHelpers.checkFormChanged;

// Export API functions
window.loadDepartments = api.loadDepartments;
window.generateDocNoForType = api.generateDocNoForType;
window.loadDocumentData = api.loadDocumentData;
window.exportToExcel = api.exportToExcel;
window.exportDetailToExcel = api.exportDetailToExcel;

// Export table manager
window.deleteRow = tableManager.deleteRow;
window.addEmptyRow = tableManager.addEmptyRow;
window.addItemRow = tableManager.addItemRow;
window.clearTable = tableManager.clearTable;

// Export modal manager
window.openCustomerLookup = modalManager.openCustomerLookup;
window.closeCustomerLookup = modalManager.closeCustomerLookup;
window.filterCustomers = modalManager.filterCustomers;
window.sortTable = modalManager.sortCustomerTable;
window.openVehicleLookup = modalManager.openVehicleLookup;
window.closeVehicleLookup = modalManager.closeVehicleLookup;
window.filterVehicles = modalManager.filterVehicles;
window.sortVehicleTable = modalManager.sortVehicleTable;
window.openDriverLookup = modalManager.openDriverLookup;
window.closeDriverLookup = modalManager.closeDriverLookup;
window.filterDrivers = modalManager.filterDrivers;
window.sortDriverTable = modalManager.sortDriverTable;
window.openStockRMLookup = modalManager.openStockRMLookup;
window.closeItemLookup = modalManager.closeItemLookup;
window.filterItems = modalManager.filterItems;
window.sortItemTable = modalManager.sortItemTable;

// Export form manager
window.handleSave = formManager.handleSave;
window.handleCancel = formManager.handleCancel;
window.handleBack = formManager.handleBack;
window.closeDetail = formManager.closeDetail;
window.setNewMode = formManager.setNewMode;
window.setViewMode = formManager.setViewMode;
window.clearFormData = formManager.clearFormData;
window.updateExcelButton = formManager.updateExcelButton;

// Export document operations
window.selectDocumentType = documentOps.selectDocumentType;
window.openDetail = documentOps.openDetail;
window.openDetailWithDocType = documentOps.openDetailWithDocType;
window.editSelectedRow = documentOps.editSelectedRow;
window.deleteDocument = documentOps.deleteDocument;
window.printDocument = documentOps.printDocument;
window.approveDept = documentOps.approveDept;

// Open detail with status check (for double-click)
window.openDetailWithStatusCheck = function(docNo, dataStatus) {
    // Directly open edit/view based on status
    window.openDetail(docNo);
};

// Toggle action dropdown
window.toggleActionDropdown = function(button, trxUid) {
    const dropdown = button.nextElementSibling;
    const allDropdowns = document.querySelectorAll('.action-dropdown');
    
    // Close all other dropdowns
    allDropdowns.forEach(dd => {
        if (dd !== dropdown) {
            dd.classList.add('hidden');
        }
    });
    
    // Toggle current dropdown
    dropdown.classList.toggle('hidden');
};

// Handle action from dropdown
window.handleAction = async function(action, trxUid, docNo) {
    // Close dropdown
    document.querySelectorAll('.action-dropdown').forEach(dd => dd.classList.add('hidden'));
    
    switch(action) {
        case 'cancel':
        case 'delete':
            window.deleteDocument(trxUid, docNo);
            break;
        case 'print':
            window.printDocument(trxUid);
            break;
        case 'open':
            window.openDetail(docNo);
            break;
        case 'appDept':
            window.approveDept(trxUid, docNo);
            break;
        default:
            console.log('Unknown action:', action);
    }
};

// Toggle detail row
window.toggleDetail = function(event, trxUid) {
    if (event) event.stopPropagation();
    const detailRow = document.getElementById('detail-' + trxUid);
    const icon = event?.target.closest('button')?.querySelector('.icon-expand');
    
    if (detailRow) {
        if (detailRow.style.display === 'none') {
            detailRow.style.display = 'table-row';
            if (icon) icon.textContent = '▼';
        } else {
            detailRow.style.display = 'none';
            if (icon) icon.textContent = '▶';
        }
    }
};

// ================================
// AUTO-INITIALIZE ON DOM READY
// ================================

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initializeApp);
} else {
    // DOM already loaded
    initializeApp();
}

// ================================
// MODULE EXPORTS
// ================================

export {
    state,
    api,
    tableManager,
    modalManager,
    formManager,
    documentOps,
    uiHelpers
};

export default {
    MODULE_ID,
    MODULE_NAME,
    state,
    api,
    tableManager,
    modalManager,
    formManager,
    documentOps,
    uiHelpers
};
