/**
 * Material Received - Main Entry Point
 * Initialize and load all modules
 * 
 * Module Structure:
 * - core.js: Global variables, alerts, notifications
 * - document-series.js: Doc type dropdown
 * - table-handlers.js: Row selection, toggle details
 * - form-handlers.js: Open detail, save, cancel
 * - modal-item-popr.js: Item PO/PR lookup modal
 * - modal-period.js: Period selection modal
 * - modal-supplier.js: Supplier lookup modal
 * - modal-item-lookup.js: Item lookup modal
 * - modal-transaction-log.js: Transaction log modal
 * - modal-item-edit.js: Item edit modal
 */

// Wait for DOM ready
document.addEventListener('DOMContentLoaded', function() {
    console.log('🚀 Material Received - Initializing...');
    
    // Initialize Document Series dropdown
    if (typeof loadDocumentSeries === 'function') {
        loadDocumentSeries();
    }
    
    // Initialize Period search on Enter key
    const periodSearchInput = document.getElementById('periodSearch');
    if (periodSearchInput) {
        periodSearchInput.addEventListener('keyup', function(event) {
            if (event.key === 'Enter') {
                searchPeriods();
            }
        });
    }
    
    // Auto-generate RefNumber when department or date changes
    const deptSelect = document.getElementById('toDeptSelect');
    const dateInput = document.getElementById('docDateInput');
    
    if (deptSelect) {
        deptSelect.addEventListener('change', function() {
            if (!isEditMode) {
                generateRefNumber();
            }
        });
    }
    
    if (dateInput) {
        dateInput.addEventListener('change', function() {
            if (!isEditMode) {
                generateRefNumber();
            }
        });
    }
    
    // Item POPR search on Enter key
    const itemPOPRSearch = document.getElementById('itemPOPRSearch');
    if (itemPOPRSearch) {
        itemPOPRSearch.addEventListener('keyup', function(event) {
            if (event.key === 'Enter') {
                filterItemPOPR();
            }
        });
    }
    
    // Supplier search on Enter key
    const supplierSearch = document.getElementById('supplierSearch');
    if (supplierSearch) {
        supplierSearch.addEventListener('keyup', function(event) {
            if (event.key === 'Enter') {
                searchSuppliers();
            }
        });
    }
    
    // Item lookup search on Enter key
    const itemLookupSearch = document.getElementById('itemLookupSearch');
    if (itemLookupSearch) {
        itemLookupSearch.addEventListener('keyup', function(event) {
            if (event.key === 'Enter') {
                searchItemsLookup();
            }
        });
    }
    
    // Transaction log search on Enter key
    const logSearchInput = document.getElementById('logSearchInput');
    if (logSearchInput) {
        logSearchInput.addEventListener('keyup', function(event) {
            if (event.key === 'Enter') {
                searchTransactionLog();
            }
        });
    }
    
    // Close modals on Escape key
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            // Close any open modal
            if (document.getElementById('periodModal')?.style.display === 'flex') {
                closePeriodModal();
            }
            if (document.getElementById('supplierModal')?.style.display === 'flex') {
                closeSupplierModal();
            }
            if (document.getElementById('itemLookupModal')?.style.display === 'flex') {
                closeItemLookupModal();
            }
            if (document.getElementById('itemPOPRModal')?.style.display === 'flex') {
                closeItemPOPRLookup();
            }
            if (document.getElementById('transactionLogModal')?.style.display === 'flex') {
                closeTransactionLogModal();
            }
            if (document.getElementById('itemEditModal')?.style.display === 'flex') {
                closeItemEditModal();
            }
        }
    });
    
    // Prevent form submission on Enter key in inputs
    document.querySelectorAll('input[type="text"], input[type="number"]').forEach(input => {
        input.addEventListener('keydown', function(event) {
            if (event.key === 'Enter') {
                event.preventDefault();
            }
        });
    });
    
    // Warn before leaving page with unsaved changes
    window.addEventListener('beforeunload', function(event) {
        if (hasChanges) {
            event.preventDefault();
            event.returnValue = 'You have unsaved changes. Are you sure you want to leave?';
            return event.returnValue;
        }
    });
    
    console.log('✅ Material Received - Initialized successfully');
});

// Expose MaterialReceived namespace
window.MaterialReceived = window.MaterialReceived || {};
window.MaterialReceived.version = '2.0.0';
window.MaterialReceived.initialized = true;

console.log('📦 Material Received modules loaded');
