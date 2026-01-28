/**
 * Material Issued - Document Operations Module
 * 
 * Handles document CRUD operations and workflow actions
 */

import { state, getDocumentTypeBySeries, setCurrentDocument, setFormMode, log } from './config.js';
import { customAlert, customConfirm, toggleViews, showCustomAlert } from './ui-helpers.js';
import { loadDepartments, loadDocumentData, deleteDocument as apiDeleteDocument, printDocument as apiPrintDocument, approveDept as apiApproveDept, generateDocNoForType } from './api.js';
import { initializeItemTable, loadItemsToTable } from './table-manager.js';
import { setNewMode, setViewMode, clearFormData, updateExcelButton } from './form-manager.js';

// ================================
// DOCUMENT TYPE SELECTION
// ================================

/**
 * Select document type and open form
 */
export async function selectDocumentType(docTypeId) {
    const dropdownMobile = document.getElementById('docTypeDropdown');
    const dropdownDesktop = document.getElementById('docTypeDropdownDesktop');
    dropdownMobile?.classList.add('hidden');
    dropdownDesktop?.classList.add('hidden');
    document.removeEventListener('click', closeDropdownOnClickOutside);

    const selectedDocType = getDocumentTypeBySeries(docTypeId) || 
                           window.documentTypes?.find(dt => dt.id === docTypeId);

    if (!selectedDocType) {
        await customAlert('Document type not found!', 'Error');
        return;
    }

    await openDetailWithDocType(selectedDocType);
}

// Make selectDocumentType global
window.selectDocumentType = selectDocumentType;

/**
 * Open detail form with specific document type
 */
export async function openDetailWithDocType(docType = null) {
    try {
        const viewList = document.getElementById('view-list');
        const viewDetail = document.getElementById('view-detail');
        const filterSection = document.getElementById('filter-search-section');

        if (!viewList || !viewDetail || !filterSection) {
            console.error('Required DOM elements not found!');
            await customAlert('Error: Page elements not found. Please refresh the page.', 'Error');
            return;
        }

        toggleViews(true); // Show detail view

        // Load departments
        await loadDepartments();

        // Set state for new document
        setFormMode('create');
        state.currentTRX_UID = null;
        state.currentDocType = docType;
        setCurrentDocument(null, 1); // Status: Draft

        // Clear and setup form
        clearFormData();
        setNewMode();
        initializeItemTable();
        updateExcelButton();

        // Display document type info
        if (docType) {
            const docTypeInfo = document.getElementById('docTypeInfo');
            if (docTypeInfo) {
                docTypeInfo.innerHTML = `
                    <span class="inline-flex items-center px-2.5 py-1 bg-gradient-to-r from-blue-50 to-indigo-50 text-blue-700 border border-blue-300 rounded text-xs font-medium shadow-sm">
                        <span style="font-size: 14px; margin-right: 4px;">${docType.icon}</span>
                        <span class="font-semibold">${docType.name}</span>
                        <span class="mx-1.5 text-blue-400">•</span>
                        <span class="text-[10px] opacity-75">Series: ${docType.series}</span>
                    </span>
                `;
            }
        }

        // Generate document number
        if (docType) {
            await generateDocNoForType(docType);
        }

        // Capture initial form state
        setTimeout(() => {
            if (window.captureFormData) {
                window.captureFormData();
            }
        }, 100);

        log('Detail opened with document type:', docType?.name);
    } catch (error) {
        console.error('Error in openDetailWithDocType():', error);
        await customAlert('Error opening detail view: ' + error.message, 'Error');
    }
}

// ================================
// DOCUMENT VIEWING & EDITING
// ================================

/**
 * Open existing document for viewing/editing
 */
export async function openDetail(docNo) {
    try {
        if (!docNo) {
            // If no docNo, show document type selector
            if (window.toggleDocTypeDropdown) {
                window.toggleDocTypeDropdown();
            }
            return;
        }

        const viewList = document.getElementById('view-list');
        const viewDetail = document.getElementById('view-detail');
        const filterSection = document.getElementById('filter-search-section');

        if (!viewList || !viewDetail || !filterSection) {
            console.error('Required DOM elements not found!');
            await customAlert('Error: Page elements not found. Please refresh the page.', 'Error');
            return;
        }

        toggleViews(true); // Show detail view

        // Load departments
        await loadDepartments();

        // Set state for view mode
        setFormMode('view');
        setViewMode();
        updateExcelButton(docNo);

        // Load document data from server
        const data = await loadDocumentData(docNo);

        if (!data) {
            closeDetail();
            return;
        }

        const doc = data.document;
        const items = data.items || [];

        // Set current document state
        state.currentTRX_UID = doc.TRX_UID || null;
        setCurrentDocument(doc.TRX_UID, doc.LastDocStatus || 1);

        // Determine document type from series number
        const seriesNum = parseInt(doc.SeriesNum || doc.DocSeries || 0);
        state.currentDocType = getDocumentTypeBySeries(seriesNum);

        if (state.currentDocType) {
            // Update doc type info badge
            const docTypeInfo = document.getElementById('docTypeInfo');
            if (docTypeInfo) {
                docTypeInfo.innerHTML = `
                    <span class="inline-flex items-center px-2.5 py-1 bg-gradient-to-r from-blue-50 to-indigo-50 text-blue-700 border border-blue-300 rounded text-xs font-medium shadow-sm">
                        <span style="font-size: 14px; margin-right: 4px;">${state.currentDocType.icon}</span>
                        <span class="font-semibold">${state.currentDocType.name}</span>
                        <span class="mx-1.5 text-blue-400">•</span>
                        <span class="text-[10px] opacity-75">Series: ${state.currentDocType.series}</span>
                    </span>
                `;
            }
        }

        // Fill form fields
        populateFormFields(doc);

        // Load items into table
        loadItemsToTable(items);

        // Update status badge
        updateStatusBadge(doc.DataStatus);

        // Capture initial form state
        setTimeout(() => {
            if (window.captureFormData) {
                window.captureFormData();
            }
        }, 100);

        log('Document loaded:', docNo);
    } catch (error) {
        console.error('Error in openDetail():', error);
        await customAlert('Error opening detail view: ' + error.message, 'Error');
    }
}

/**
 * Populate form fields with document data
 */
function populateFormFields(doc) {
    // Header fields
    const docNoInput = document.getElementById('docNoInput');
    const docDateInput = document.getElementById('docDateInput');
    const fromDeptSelect = document.getElementById('fromDeptSelect');
    const toDeptSelect = document.getElementById('toDeptSelect');
    const shipToInput = document.getElementById('shipToInput');
    const vehicleInput = document.getElementById('vehicleInput');
    const driverInput = document.getElementById('driverInput');
    const remarkTextarea = document.getElementById('remarkTextarea');

    if (docNoInput) docNoInput.value = doc.DocNo || '';
    if (docDateInput) docDateInput.value = doc.TRX_Date ? doc.TRX_Date.split('T')[0] : '';

    // Departments
    if (fromDeptSelect) {
        const fromDeptId = doc.DeptIdFrom || doc.DeptFromId || '';
        selectOrAddOption(fromDeptSelect, fromDeptId, doc.DeptFrom || '');
    }

    if (toDeptSelect) {
        const toDeptId = doc.DeptIdTo || doc.DeptToId || '';
        selectOrAddOption(toDeptSelect, toDeptId, doc.DeptTo || '');
    }

    // Other fields
    if (shipToInput) shipToInput.value = doc.ShipTo || '';
    if (vehicleInput) vehicleInput.value = doc.VehicleNo || '';
    if (driverInput) driverInput.value = doc.DriverName || doc.Driver || doc.DriverExpedition || '';
    if (remarkTextarea) remarkTextarea.value = doc.Remarks || '';
}

/**
 * Select option in select element or add new option if not found
 */
function selectOrAddOption(selectElement, value, text) {
    if (!value && !text) return;

    // Try to find existing option
    let found = false;
    for (let i = 0; i < selectElement.options.length; i++) {
        if (selectElement.options[i].value == value) {
            selectElement.selectedIndex = i;
            found = true;
            break;
        }
    }

    // If not found, try matching by text
    if (!found && text) {
        for (let i = 0; i < selectElement.options.length; i++) {
            if (selectElement.options[i].text === text) {
                selectElement.selectedIndex = i;
                found = true;
                break;
            }
        }
    }

    // If still not found, add new option
    if (!found && (value || text)) {
        const displayText = text || `Item ${value}`;
        const newOption = new Option(displayText, value, true, true);
        selectElement.add(newOption);
        log('Added new option:', displayText, value);
    }
}

/**
 * Update status badge
 */
function updateStatusBadge(status) {
    const statusBadge = document.getElementById('statusBadge');
    if (!statusBadge) return;

    if (status === 'Open Data') {
        statusBadge.className = 'inline-block px-3 py-1.5 bg-green-100 text-green-700 border border-green-300 rounded-lg text-sm font-semibold whitespace-nowrap';
        statusBadge.textContent = 'Status: ' + status;
    } else if (status === 'Draft') {
        statusBadge.className = 'inline-block px-3 py-1.5 bg-yellow-100 text-yellow-700 border border-yellow-300 rounded-lg text-sm font-semibold whitespace-nowrap';
        statusBadge.textContent = 'Status: ' + status;
    } else {
        statusBadge.className = 'inline-block px-3 py-1.5 bg-gray-100 text-gray-700 border border-gray-300 rounded-lg text-sm font-semibold whitespace-nowrap';
        statusBadge.textContent = 'Status: ' + (status || 'Unknown');
    }
}

/**
 * Close detail view
 */
export function closeDetail() {
    if (window.closeDetail) {
        window.closeDetail();
    } else {
        toggleViews(false); // Show list view
    }
}

// Make functions global for onclick handlers
window.openDetail = openDetail;

/**
 * Edit selected row
 */
export function editSelectedRow() {
    if (!state.selectedRowDocNo) {
        customAlert('Silakan pilih data terlebih dahulu!', 'Warning');
        return;
    }

    openDetail(state.selectedRowDocNo);
}

// Make editSelectedRow global
window.editSelectedRow = editSelectedRow;

// ================================
// DOCUMENT ACTIONS
// ================================

/**
 * Delete document
 */
export async function deleteDocument() {
    if (!state.selectedRowTrxUid || !state.selectedRowDocNo) {
        await customAlert('Please select a document to delete', 'Warning');
        return;
    }

    const confirmed = await customConfirm(
        `Are you sure you want to delete document <strong>${state.selectedRowDocNo}</strong>?<br><br>This action cannot be undone.`,
        '🗑️ Delete Document'
    );

    if (!confirmed) return;

    const success = await apiDeleteDocument(state.selectedRowTrxUid, state.selectedRowDocNo);

    if (success) {
        // Reload page
        setTimeout(() => {
            window.location.reload();
        }, 1500);
    }
}

/**
 * Print document
 */
export async function printDocument() {
    if (!state.currentTRX_UID) {
        await customAlert('No document selected for printing', 'Warning');
        return;
    }

    const confirmed = await customConfirm(
        'Print this document?<br><br>This will update the document status to <strong>Printed</strong>.',
        '🖨️ Print Document'
    );

    if (!confirmed) return;

    const result = await apiPrintDocument(state.currentTRX_UID);

    if (result) {
        // Reload to show updated status
        setTimeout(() => {
            window.location.reload();
        }, 1500);
    }
}

/**
 * Approve department
 */
export async function approveDept() {
    if (!state.currentTRX_UID) {
        await customAlert('No document selected for approval', 'Warning');
        return;
    }

    const confirmed = await customConfirm(
        'Approve this document?<br><br>This will update the document status to <strong>Approved</strong>.',
        '✓ Approve Document'
    );

    if (!confirmed) return;

    const result = await apiApproveDept(state.currentTRX_UID);

    if (result) {
        // Reload to show updated status
        setTimeout(() => {
            window.location.reload();
        }, 1500);
    }
}

// Make action functions global
window.deleteDocument = deleteDocument;
window.printDocument = printDocument;
window.approveDept = approveDept;

export default {
    selectDocumentType,
    openDetailWithDocType,
    openDetail,
    closeDetail,
    editSelectedRow,
    deleteDocument,
    printDocument,
    approveDept
};
