/**
 * Material Issued - Form Manager Module
 * 
 * Handles form validation, submission, and field management
 */

import { state, getDocumentTypeById, log, warn } from './config.js';
import { customAlert, customConfirm, setFieldDisabled, checkFormChanged, captureFormData } from './ui-helpers.js';
import { collectTableItems, validateTableItems } from './table-manager.js';
import { saveDocument } from './api.js';

// ================================
// FORM VALIDATION
// ================================

/**
 * Validate form data
 */
export function validateForm() {
    const errors = [];

    // Document type
    if (!state.currentDocType) {
        errors.push('Please select a document type first');
    }

    // Doc No
    const docNo = document.getElementById('docNoInput')?.value.trim();
    if (!docNo) {
        errors.push('Doc No is required');
    }

    // Doc Date
    const docDate = document.getElementById('docDateInput')?.value;
    if (!docDate) {
        errors.push('Doc Date is required');
    }

    // From Dept
    const deptFrom = parseInt(document.getElementById('fromDeptSelect')?.value) || 0;
    if (deptFrom === 0) {
        errors.push('Please select From Dept');
    }

    // To Dept
    const deptTo = parseInt(document.getElementById('toDeptSelect')?.value) || 0;
    if (deptTo === 0) {
        errors.push('Please select To Dept');
    }

    // Validate items
    const itemValidation = validateTableItems();
    if (!itemValidation.valid) {
        errors.push(itemValidation.message);
    }

    return {
        valid: errors.length === 0,
        errors: errors,
        items: itemValidation.items || []
    };
}

/**
 * Collect form data
 */
export function collectFormData() {
    const seriesNum = state.currentDocType?.series || 0;

    const formData = {
        series_num: seriesNum,
        doc_no: document.getElementById('docNoInput')?.value.trim() || '',
        trx_date: document.getElementById('docDateInput')?.value || '',
        dept_from: parseInt(document.getElementById('fromDeptSelect')?.value) || 0,
        dept_to: parseInt(document.getElementById('toDeptSelect')?.value) || 0,
        bp_code: '',
        reff_no: '',
        vehicle_no: document.getElementById('vehicleInput')?.value || '',
        driver_name: document.getElementById('driverInput')?.value || '',
        remarks: document.getElementById('remarkTextarea')?.value || '',
        doc_status: state.currentDocStatus || 1,
        items: collectTableItems()
    };

    return formData;
}

// ================================
// FORM ACTIONS
// ================================

/**
 * Handle Save button click
 */
export async function handleSave() {
    const confirmed = await customConfirm(
        'Do you want to <strong>save all changes</strong>?',
        '💾 Save Confirmation'
    );

    if (!confirmed) return;

    try {
        // Validate form
        const validation = validateForm();
        
        if (!validation.valid) {
            await customAlert(
                `<div class="text-left">
                    <div class="font-semibold mb-2 text-red-600">Validation Error</div>
                    <ul class="list-disc pl-5">
                        ${validation.errors.map(err => `<li>${err}</li>`).join('')}
                    </ul>
                </div>`,
                'Validation Error'
            );
            return;
        }

        // Collect form data
        const formData = collectFormData();
        
        log('Form data collected:', formData);

        // Determine if this is create or update
        const isUpdate = state.currentTRX_UID !== null;

        // Save document
        const result = await saveDocument(formData, isUpdate);

        if (result) {
            // Reset change tracking
            state.isDirty = false;

            // Reload page to show updated data
            setTimeout(() => {
                window.location.reload();
            }, 1500);
        }

    } catch (error) {
        console.error('Error saving document:', error);
        await customAlert('Network error: ' + error.message, 'Error');
    }
}

/**
 * Handle Cancel button click
 */
export async function handleCancel() {
    const confirmed = await customConfirm(
        '<strong>Cancel all changes</strong> and reset form?<br><span style="font-size: 0.9rem; opacity: 0.8;">This action cannot be undone.</span>',
        '❌ Cancel Changes'
    );

    if (!confirmed) return;

    // Get original form data from state
    const originalData = state.originalFormData || {};

    // Reset fields
    const shipToInput = document.getElementById('shipToInput');
    const vehicleInput = document.getElementById('vehicleInput');
    const driverInput = document.getElementById('driverInput');
    const remarkTextarea = document.getElementById('remarkTextarea');

    if (shipToInput) shipToInput.value = originalData.shipTo || '';
    if (vehicleInput) vehicleInput.value = originalData.vehicle || '';
    if (driverInput) driverInput.value = originalData.driver || '';
    if (remarkTextarea) remarkTextarea.value = originalData.remark || '';

    // Reset dirty flag
    state.isDirty = false;

    log('Form reset to original data');
}

/**
 * Handle Back button click
 */
export async function handleBack() {
    if (checkFormChanged() || state.isDirty) {
        const confirmed = await customConfirm(
            'You have <strong>unsaved changes</strong>.<br>Are you sure you want to go back?',
            '⚠️ Unsaved Changes'
        );
        if (!confirmed) return;
    }

    closeDetail();
}

/**
 * Close detail view and return to list
 */
export function closeDetail() {
    const viewDetail = document.getElementById('view-detail');
    const viewList = document.getElementById('view-list');
    const filterSection = document.getElementById('filter-search-section');

    if (viewDetail) viewDetail.style.display = 'none';
    if (viewList) viewList.style.display = 'flex';
    if (filterSection) filterSection.style.display = 'block';

    // Reset state
    state.isDirty = false;
    state.currentTRX_UID = null;
    state.selectedRowTrxUid = null;
    state.selectedRowDocNo = null;

    // Remove row highlights
    document.querySelectorAll('.row-selectable').forEach(row => {
        row.classList.remove('bg-blue-100', 'selected-row');
    });

    // Disable Edit button
    const btnEdit = document.getElementById('btn-edit');
    if (btnEdit) {
        btnEdit.disabled = true;
        btnEdit.classList.add('opacity-50', 'cursor-not-allowed');
        btnEdit.classList.remove('hover:bg-blue-50', 'hover:border-blue-400', 'hover:text-blue-700');
    }

    // Update Excel button
    if (window.updateExcelButton) {
        window.updateExcelButton();
    }

    log('Detail view closed');
}

// Make functions global for onclick handlers
window.handleSave = handleSave;
window.handleCancel = handleCancel;
window.handleBack = handleBack;

// ================================
// FORM MODE MANAGEMENT
// ================================

/**
 * Set form to New mode
 */
export function setNewMode() {
    // Doc No is disabled (auto-generated)
    setFieldDisabled('docNoInput', true);
    setFieldDisabled('docDateInput', false);

    // Set today's date
    const today = new Date().toISOString().split('T')[0];
    const docDateInput = document.getElementById('docDateInput');
    if (docDateInput) docDateInput.value = today;

    // From Dept is auto-filled from logged-in user (readonly)
    const fromDeptSelect = document.getElementById('fromDeptSelect');
    if (fromDeptSelect && window.APP_USER && window.APP_USER.deptId) {
        fromDeptSelect.value = window.APP_USER.deptId;
    }
    setFieldDisabled('fromDeptSelect', true);

    // To Dept is editable
    setFieldDisabled('toDeptSelect', false);

    // Enable other inputs
    setFieldDisabled('shipToInput', false);
    setFieldDisabled('vehicleInput', false);
    setFieldDisabled('driverInput', false);

    // Update status badge
    const statusBadge = document.getElementById('statusBadge');
    if (statusBadge) {
        statusBadge.className = 'inline-block px-3 py-1.5 bg-yellow-100 text-yellow-700 border border-yellow-300 rounded-lg text-sm font-semibold whitespace-nowrap';
        statusBadge.textContent = 'Status: New Document';
    }

    // Enable lookup buttons
    const btnShipTo = document.getElementById('btnShipTo');
    const btnVehicle = document.getElementById('btnVehicle');
    const btnDriver = document.getElementById('btnDriver');
    if (btnShipTo) btnShipTo.disabled = false;
    if (btnVehicle) btnVehicle.disabled = false;
    if (btnDriver) btnDriver.disabled = false;

    log('Form set to New mode');
}

/**
 * Set form to View mode
 */
export function setViewMode() {
    // Disable all input fields
    setFieldDisabled('docNoInput', true);
    setFieldDisabled('docDateInput', true);
    setFieldDisabled('fromDeptSelect', true);
    setFieldDisabled('toDeptSelect', true);

    // Lookup buttons remain enabled but fields are readonly
    const btnShipTo = document.getElementById('btnShipTo');
    const btnVehicle = document.getElementById('btnVehicle');
    const btnDriver = document.getElementById('btnDriver');
    if (btnShipTo) btnShipTo.disabled = false;
    if (btnVehicle) btnVehicle.disabled = false;
    if (btnDriver) btnDriver.disabled = false;

    log('Form set to View mode');
}

/**
 * Clear form data
 */
export function clearFormData() {
    // Don't clear Doc No (it's auto-generated)
    // const docNoInput = document.getElementById('docNoInput');
    // if (docNoInput) docNoInput.value = '';

    const docDateInput = document.getElementById('docDateInput');
    const shipToInput = document.getElementById('shipToInput');
    const vehicleInput = document.getElementById('vehicleInput');
    const driverInput = document.getElementById('driverInput');
    const remarkTextarea = document.getElementById('remarkTextarea');
    const fromDeptSelect = document.getElementById('fromDeptSelect');
    const toDeptSelect = document.getElementById('toDeptSelect');

    if (docDateInput) docDateInput.value = '';
    if (shipToInput) shipToInput.value = '';
    if (vehicleInput) vehicleInput.value = '';
    if (driverInput) driverInput.value = '';
    if (remarkTextarea) remarkTextarea.value = '';

    // Reset selects to first option (placeholder)
    if (fromDeptSelect) fromDeptSelect.selectedIndex = 0;
    if (toDeptSelect) toDeptSelect.selectedIndex = 0;

    // Clear item table
    const tbody = document.getElementById('itemTableBody');
    if (tbody) tbody.innerHTML = '';

    // Clear document type info
    const docTypeInfo = document.getElementById('docTypeInfo');
    if (docTypeInfo) docTypeInfo.innerHTML = '';

    log('Form data cleared');
}

/**
 * Update Excel button state
 */
export function updateExcelButton(docNo = null) {
    const btnExcel = document.getElementById('btnExcel');
    if (!btnExcel) return;

    if (docNo) {
        // In detail view - export specific document
        btnExcel.onclick = () => {
            if (window.exportDetailToExcel) {
                window.exportDetailToExcel(docNo);
            }
        };
        btnExcel.title = `Export ${docNo} to Excel`;
    } else {
        // In list view - export all documents
        btnExcel.onclick = () => {
            if (window.exportToExcel) {
                window.exportToExcel();
            }
        };
        btnExcel.title = 'Export list to Excel';
    }
}

// Make updateExcelButton global
window.updateExcelButton = updateExcelButton;

// ================================
// INITIALIZATION
// ================================

/**
 * Initialize form on page load
 */
export function initializeForm() {
    // Capture initial form data
    setTimeout(() => {
        captureFormData();
    }, 100);

    log('Form initialized');
}

export default {
    validateForm,
    collectFormData,
    handleSave,
    handleCancel,
    handleBack,
    closeDetail,
    setNewMode,
    setViewMode,
    clearFormData,
    updateExcelButton,
    initializeForm
};
