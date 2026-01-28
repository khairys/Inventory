/**
 * Material Received - Main Module
 * 
 * Entry point: imports all modules and initializes the application
 * 
 * @module main
 */

import { state, setState } from './config.js';
import * as api from './api.js';
import * as uiHelpers from './ui-helpers.js';
import * as tableManager from './table-manager.js';
import * as modalManager from './modal-manager.js';
import * as formManager from './form-manager.js';
import * as documentOps from './document-operations.js';

/**
 * Initialize application
 */
async function initializeApp() {
    console.log('🚀 Initializing Material Received App...');

    try {
        // Load document series
        const series = await api.loadDocumentSeries();
        setState('documentTypes', series);
        console.log('✅ Document series loaded:', series.length);

        // Initialize DataTable
        tableManager.initializeDataTable();
        console.log('✅ DataTable initialized');

        // Setup event listeners
        setupEventListeners();
        console.log('✅ Event listeners attached');

        // Setup dropdown handlers
        setupDropdownHandlers();
        console.log('✅ Dropdown handlers setup');

        console.log('✅ Application initialized successfully');
    } catch (error) {
        console.error('❌ Error initializing app:', error);
        uiHelpers.customAlert('Failed to initialize application: ' + error.message, 'Error');
    }
}

/**
 * Setup event listeners
 */
function setupEventListeners() {
    // Search input
    const searchInput = document.getElementById('searchInput');
    if (searchInput) {
        searchInput.addEventListener('input', uiHelpers.debounce(() => {
            tableManager.refreshTable();
        }, 500));
    }

    // Date filters
    const dateFrom = document.getElementById('dateFrom');
    const dateTo = document.getElementById('dateTo');
    
    if (dateFrom) {
        dateFrom.addEventListener('change', () => {
            tableManager.refreshTable();
        });
    }

    if (dateTo) {
        dateTo.addEventListener('change', () => {
            tableManager.refreshTable();
        });
    }

    // Export button
    const exportBtn = document.getElementById('exportBtn');
    if (exportBtn) {
        exportBtn.addEventListener('click', () => {
            documentOps.exportToExcel();
        });
    }

    // Refresh button
    const refreshBtn = document.getElementById('refreshBtn');
    if (refreshBtn) {
        refreshBtn.addEventListener('click', () => {
            tableManager.refreshTable();
            uiHelpers.showToast('Table refreshed', 'success');
        });
    }

    // Period selector
    const periodBtn = document.getElementById('periodBtn');
    if (periodBtn) {
        periodBtn.addEventListener('click', () => {
            modalManager.openPeriodModal();
        });
    }

    // Form submission
    const saveBtn = document.getElementById('saveDocumentBtn');
    if (saveBtn) {
        saveBtn.addEventListener('click', () => {
            documentOps.saveDocument();
        });
    }

    // Add item button
    const addItemBtn = document.getElementById('addItemBtn');
    if (addItemBtn) {
        addItemBtn.addEventListener('click', () => {
            modalManager.openItemLookupModal();
        });
    }

    // Alert modal buttons
    document.getElementById('alertBtnOk')?.addEventListener('click', () => {
        uiHelpers.closeCustomAlert(true);
    });

    document.getElementById('alertBtnCancel')?.addEventListener('click', () => {
        uiHelpers.closeCustomAlert(false);
    });

    // Escape key to close modals
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeAllModals();
        }
    });
    
    // Close dropdowns when clicking outside
    document.addEventListener('click', (e) => {
        if (!e.target.closest('.action-dropdown-container')) {
            document.querySelectorAll('.action-dropdown').forEach(dd => dd.classList.add('hidden'));
        }
    });

    // Track form changes
    formManager.trackFormChanges();
}

/**
 * Setup dropdown handlers
 */
function setupDropdownHandlers() {
    // Document type dropdown (New button)
    window.toggleReceivedDocTypeDropdown = function(event) {
        if (event) event.stopPropagation();

        const dropdownMobile = document.getElementById('docTypeDropdown');
        const dropdownDesktop = document.getElementById('docTypeDropdownDesktop');
        
        const isMobile = window.innerWidth < 768;
        const dropdown = isMobile ? dropdownMobile : dropdownDesktop;
        
        if (!dropdown) return;

        if (dropdown.classList.contains('hidden')) {
            const documentTypes = state.documentTypes;

            if (documentTypes.length === 0) {
                dropdown.innerHTML = '<div class="p-4 text-center text-gray-500">No document types available</div>';
            } else {
                dropdown.innerHTML = `
                    <div style="padding: 10px 14px; background: linear-gradient(to right, #2563eb, #3b82f6); border-bottom: 1px solid #e5e7eb;">
                        <div style="color: white; font-size: 11px; font-weight: 600; letter-spacing: 0.5px; text-transform: uppercase;">Select Document Type</div>
                    </div>
                    ${documentTypes.map((docType, index) => `
                        ${index > 0 ? '<div class="doc-type-divider"></div>' : ''}
                        <div class="doc-type-item" onclick="window.selectReceivedDocumentType('${docType.id}')">
                            <div class="doc-type-icon">
                                <span style="font-size: 20px;">${docType.icon || '📄'}</span>
                            </div>
                            <div class="doc-type-content">
                                <div class="doc-type-title">${docType.name}</div>
                                <div class="doc-type-code">Series: ${docType.series || docType.id}</div>
                            </div>
                        </div>
                    `).join('')}
                `;
            }

            dropdown.classList.remove('hidden');

            setTimeout(() => {
                document.addEventListener('click', closeDropdownOnClickOutside);
            }, 100);
        } else {
            dropdown.classList.add('hidden');
            document.removeEventListener('click', closeDropdownOnClickOutside);
        }
    };

    // Select document type
    window.selectReceivedDocumentType = async function(docTypeId) {
        const dropdownMobile = document.getElementById('docTypeDropdown');
        const dropdownDesktop = document.getElementById('docTypeDropdownDesktop');
        
        dropdownMobile?.classList.add('hidden');
        dropdownDesktop?.classList.add('hidden');
        document.removeEventListener('click', closeDropdownOnClickOutside);

        const selectedDocType = state.documentTypes.find(dt => dt.id === docTypeId);

        if (!selectedDocType) {
            uiHelpers.customAlert('Document type not found', 'Error');
            return;
        }

        await modalManager.openAddDocumentModal(selectedDocType);
    };

    function closeDropdownOnClickOutside(event) {
        const wrapperMobile = document.getElementById('newButtonWrapper');
        const wrapperDesktop = document.getElementById('newButtonWrapperDesktop');
        
        if (!wrapperMobile?.contains(event.target) && !wrapperDesktop?.contains(event.target)) {
            document.getElementById('docTypeDropdown')?.classList.add('hidden');
            document.getElementById('docTypeDropdownDesktop')?.classList.add('hidden');
            document.removeEventListener('click', closeDropdownOnClickOutside);
        }
    }
}

/**
 * Close all modals
 */
function closeAllModals() {
    modalManager.closeDetailModal();
    modalManager.closeItemLookupModal();
    modalManager.closeSupplierLookupModal();
    modalManager.closePeriodModal();
    modalManager.closeTransactionLogModal();
    modalManager.closeEditDetailsModal();
}

/**
 * Select item from lookup modal
 */
window.selectItemFromLookup = function(itemCode) {
    // Get item details (you might need to fetch from API)
    const item = {
        ItemCode: itemCode,
        ItemName: 'Item Name', // Get from API
        QtyTotal: 1,
        UomContent: 'PCS'
    };

    formManager.addItem(item);
    formManager.updateTotalsDisplay();
    modalManager.closeItemLookupModal();
    uiHelpers.showToast('Item added successfully', 'success');
};

/**
 * Select supplier from lookup modal
 */
window.selectSupplierFromLookup = function(bpCode, bpName) {
    document.getElementById('supplierCode').value = bpCode;
    document.getElementById('supplierName').value = bpName;
    modalManager.closeSupplierLookupModal();
    uiHelpers.showToast('Supplier selected', 'success');
};

/**
 * Select period
 */
window.selectPeriod = async function(periodCode, journalPeriod) {
    try {
        const response = await api.savePeriod(periodCode, journalPeriod);

        if (response.success) {
            setState('currentPeriodeCode', periodCode);
            document.getElementById('activePeriodDisplay').textContent = periodCode;
            modalManager.closePeriodModal();
            tableManager.refreshTable();
            uiHelpers.showToast('Period changed to ' + journalPeriod, 'success');
        } else {
            uiHelpers.customAlert(response.message || 'Failed to change period', 'Error');
        }
    } catch (error) {
        uiHelpers.customAlert('Error changing period: ' + error.message, 'Error');
    }
};

// ================================
// GLOBAL EXPORTS FOR ONCLICK HANDLERS
// ================================

// Export state
window.selectedRowTrxUid = null;
window.selectedRowDocNo = null;
window.currentDocStatus = null;

// Export UI helpers
window.customAlert = uiHelpers.customAlert;
window.customConfirm = uiHelpers.customConfirm;
window.closeCustomAlert = uiHelpers.closeCustomAlert;
window.showToast = uiHelpers.showToast;

// Export table/row operations
window.selectRow = function(trxUid, docNo, dataStatus) {
    window.selectedRowTrxUid = trxUid;
    window.selectedRowDocNo = docNo;
    window.currentDocStatus = dataStatus;
    
    // Highlight selected row
    document.querySelectorAll('tr[data-row]').forEach(row => {
        row.classList.remove('selected-row', 'bg-blue-50');
    });
    const selectedRow = document.querySelector(`tr[data-row="${trxUid}"]`);
    if (selectedRow) {
        selectedRow.classList.add('selected-row', 'bg-blue-50');
    }
    
    // Update UI - enable/disable buttons
    const editBtn = document.getElementById('btnEdit');
    const editBtnMobile = document.getElementById('btnEditMobile');
    if (editBtn) editBtn.disabled = false;
    if (editBtnMobile) editBtnMobile.disabled = false;
};

// Open detail with status check (for double-click)
window.openDetailWithStatusCheck = function(docNo, dataStatus) {
    // Directly open edit/view based on status
    window.location.href = window.APP_ROUTES.materialReceivedShow.replace('__ID__', '') + '/' + docNo;
};

window.toggleDetails = function(trxUid) {
    const detailRow = document.querySelector(`tr[data-detail-row="${trxUid}"]`);
    if (detailRow) {
        detailRow.classList.toggle('hidden');
    }
};

window.toggleActionDropdown = function(button, trxUid) {
    const dropdown = button.closest('td').querySelector('.action-dropdown');
    const allDropdowns = document.querySelectorAll('.action-dropdown');
    
    allDropdowns.forEach(dd => {
        if (dd !== dropdown) dd.classList.add('hidden');
    });
    
    if (dropdown) {
        dropdown.classList.toggle('hidden');
    }
};

window.handleAction = async function(action, trxUid, docNo) {
    // Close dropdown
    document.querySelectorAll('.action-dropdown').forEach(dd => dd.classList.add('hidden'));
    
    switch(action) {
        case 'openDoc':
            window.viewDocument(trxUid);
            break;
        case 'edit':
            window.editDocument(trxUid);
            break;
        case 'cancel':
        case 'delete':
            window.deleteDocument(trxUid, docNo);
            break;
        case 'print':
            window.printDocument(trxUid);
            break;
        case 'appDept':
            window.approveDept(trxUid, docNo);
            break;
        case 'appCEO':
            await customAlert('App CEO feature will be implemented soon', 'Feature Not Available');
            break;
    }
};

window.editSelectedRow = function() {
    if (window.selectedRowTrxUid) {
        window.editDocument(window.selectedRowTrxUid);
    } else {
        uiHelpers.customAlert('Please select a row first', 'Warning');
    }
};

// Export document operations
window.viewDocument = async function(trxUid) {
    try {
        const details = await api.getDocumentDetails(trxUid);
        modalManager.openDetailModal(details);
    } catch (error) {
        uiHelpers.customAlert('Error loading document: ' + error.message, 'Error');
    }
};

window.editDocument = async function(trxUid) {
    try {
        const details = await api.getDocumentDetails(trxUid);
        modalManager.openEditModal(details);
    } catch (error) {
        uiHelpers.customAlert('Error loading document: ' + error.message, 'Error');
    }
};

window.deleteDocument = async function(trxUid, docNo) {
    const confirmed = await uiHelpers.customConfirm(
        `Are you sure you want to delete document ${docNo}?`,
        'Delete Confirmation'
    );
    
    if (confirmed) {
        try {
            const response = await api.deleteDocument(trxUid);
            if (response.success) {
                uiHelpers.showToast('Document deleted successfully', 'success');
                tableManager.refreshTable();
            } else {
                uiHelpers.customAlert(response.message || 'Failed to delete document', 'Error');
            }
        } catch (error) {
            uiHelpers.customAlert('Error deleting document: ' + error.message, 'Error');
        }
    }
};

window.printDocument = function(trxUid) {
    const url = window.APP_ROUTES.materialReceivedActionPrint.replace('__TRXUID__', trxUid);
    window.open(url, '_blank');
};

window.approveDept = async function(trxUid, docNo) {
    const confirmed = await uiHelpers.customConfirm(
        `Approve document ${docNo}?`,
        'Approval Confirmation'
    );
    
    if (confirmed) {
        try {
            const url = window.APP_ROUTES.materialReceivedActionAppDept.replace('__TRXUID__', trxUid);
            const response = await fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            });
            const data = await response.json();
            
            if (data.success) {
                uiHelpers.showToast('Document approved successfully', 'success');
                tableManager.refreshTable();
            } else {
                uiHelpers.customAlert(data.message || 'Failed to approve document', 'Error');
            }
        } catch (error) {
            uiHelpers.customAlert('Error approving document: ' + error.message, 'Error');
        }
    }
};

window.showTransactionLog = async function(trxUid, docNo) {
    try {
        const logs = await api.getTransactionLog(trxUid);
        modalManager.openTransactionLogModal(logs, docNo);
    } catch (error) {
        uiHelpers.customAlert('Error loading transaction log: ' + error.message, 'Error');
    }
};

// Export form operations (stub implementations if not available in form-manager)
window.handleSave = async function() {
    if (typeof formManager.handleSave === 'function') {
        return formManager.handleSave();
    }
    // Stub implementation
    const confirmed = await uiHelpers.customConfirm('Save document?', 'Save Confirmation');
    if (confirmed) {
        uiHelpers.showToast('Save functionality will be implemented', 'info');
    }
};

window.handleCancel = async function() {
    if (typeof formManager.handleCancel === 'function') {
        return formManager.handleCancel();
    }
    // Stub implementation
    const confirmed = await uiHelpers.customConfirm('Discard changes?', 'Cancel Confirmation');
    if (confirmed) {
        window.history.back();
    }
};

window.handleBack = function() {
    if (typeof formManager.handleBack === 'function') {
        return formManager.handleBack();
    }
    // Stub implementation
    window.history.back();
};

// Export modal operations
window.openItemPOPRLookup = function() {
    if (typeof modalManager.openItemPOPRLookup === 'function') {
        return modalManager.openItemPOPRLookup();
    }
    // Stub - show modal if exists
    const modal = document.getElementById('itemPOPRLookupModal');
    if (modal) {
        modal.classList.remove('hidden');
    } else {
        uiHelpers.showToast('Item PO/PR lookup will be implemented', 'info');
    }
};

window.closeItemPOPRLookup = function() {
    if (typeof modalManager.closeItemPOPRLookup === 'function') {
        return modalManager.closeItemPOPRLookup();
    }
    // Stub - hide modal if exists
    const modal = document.getElementById('itemPOPRLookupModal');
    if (modal) {
        modal.classList.add('hidden');
    }
};

window.filterItemPOPR = function() {
    if (typeof modalManager.filterItemPOPR === 'function') {
        return modalManager.filterItemPOPR();
    }
    // Stub
    uiHelpers.showToast('Filter will be implemented', 'info');
};

// Initialize app when DOM is ready
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initializeApp);
} else {
    initializeApp();
}

// Expose main functions globally if needed
window.MaterialReceived = {
    api,
    uiHelpers,
    tableManager,
    modalManager,
    formManager,
    documentOps
};

export default {
    initializeApp,
    setupEventListeners,
    setupDropdownHandlers
};
