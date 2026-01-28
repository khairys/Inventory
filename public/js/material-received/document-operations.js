/**
 * Material Received - Document Operations Module
 * 
 * Handles CRUD operations for documents
 * 
 * @module document-operations
 */

import * as api from './api.js';
import * as formManager from './form-manager.js';
import * as modalManager from './modal-manager.js';
import * as tableManager from './table-manager.js';
import { customAlert, customConfirm, showToast } from './ui-helpers.js';
import { getState, setState, resetState } from './config.js';

/**
 * Create new document
 */
export async function createDocument() {
    try {
        // Collect form data
        const formData = formManager.collectFormData();

        // Validate
        const validation = formManager.validateForm(formData);
        if (!validation.valid) {
            await customAlert(validation.errors.join('<br>'), 'Validation Error');
            return;
        }

        // Confirm
        const confirmed = await customConfirm(
            'Are you sure you want to create this document?',
            'Confirm Create'
        );

        if (!confirmed) return;

        // Submit
        const response = await api.createDocument(formData);

        if (response.success) {
            showToast('Document created successfully', 'success');
            modalManager.closeDetailModal();
            tableManager.refreshTable();
            resetState();
        } else {
            await customAlert(response.message || 'Failed to create document', 'Error');
        }
    } catch (error) {
        await customAlert('Error creating document: ' + error.message, 'Error');
    }
}

/**
 * Update existing document
 */
export async function updateDocument() {
    try {
        const trxUid = getState().currentTRX_UID;

        if (!trxUid) {
            await customAlert('No document selected for update', 'Error');
            return;
        }

        // Collect form data
        const formData = formManager.collectFormData();

        // Validate
        const validation = formManager.validateForm(formData);
        if (!validation.valid) {
            await customAlert(validation.errors.join('<br>'), 'Validation Error');
            return;
        }

        // Confirm
        const confirmed = await customConfirm(
            'Are you sure you want to update this document?',
            'Confirm Update'
        );

        if (!confirmed) return;

        // Submit
        const response = await api.updateDocument(trxUid, formData);

        if (response.success) {
            showToast('Document updated successfully', 'success');
            modalManager.closeDetailModal();
            tableManager.refreshTable();
            resetState();
        } else {
            await customAlert(response.message || 'Failed to update document', 'Error');
        }
    } catch (error) {
        await customAlert('Error updating document: ' + error.message, 'Error');
    }
}

/**
 * Delete document
 */
export async function deleteDocument(trxUid) {
    try {
        // Confirm
        const confirmed = await customConfirm(
            'Are you sure you want to delete this document? This action cannot be undone.',
            'Confirm Delete'
        );

        if (!confirmed) return;

        // Delete
        const response = await api.deleteDocument(trxUid);

        if (response.success) {
            showToast('Document deleted successfully', 'success');
            tableManager.removeTableRow(trxUid);
        } else {
            await customAlert(response.message || 'Failed to delete document', 'Error');
        }
    } catch (error) {
        await customAlert('Error deleting document: ' + error.message, 'Error');
    }
}

/**
 * View document
 */
export async function viewDocument(docNo) {
    await modalManager.openEditDocumentModal(docNo);
}

/**
 * Edit document
 */
export async function editDocument(trxUid) {
    // Get document by TRX_UID (need to fetch doc no first)
    try {
        const row = $(`tr[data-trx-uid="${trxUid}"]`);
        const docNo = row.data('doc-no');
        
        if (docNo) {
            await modalManager.openEditDocumentModal(docNo);
        } else {
            await customAlert('Document not found', 'Error');
        }
    } catch (error) {
        await customAlert('Error loading document: ' + error.message, 'Error');
    }
}

/**
 * Print document
 */
export async function printDocument(trxUid) {
    try {
        const response = await api.printDocument(trxUid);

        if (response.success) {
            if (response.url) {
                window.open(response.url, '_blank');
            } else if (response.pdf_base64) {
                // Open PDF from base64
                const pdfWindow = window.open('', '_blank');
                pdfWindow.document.write(
                    '<iframe width="100%" height="100%" src="data:application/pdf;base64,' +
                    response.pdf_base64 +
                    '"></iframe>'
                );
            }
            showToast('Document printed successfully', 'success');
        } else {
            await customAlert(response.message || 'Failed to print document', 'Error');
        }
    } catch (error) {
        await customAlert('Error printing document: ' + error.message, 'Error');
    }
}

/**
 * Approve document (dept approval)
 */
export async function approveDocument(trxUid) {
    try {
        // Confirm
        const confirmed = await customConfirm(
            'Are you sure you want to approve this document?',
            'Confirm Approval'
        );

        if (!confirmed) return;

        // Approve
        const response = await api.approveDocument(trxUid);

        if (response.success) {
            showToast('Document approved successfully', 'success');
            tableManager.refreshTable();
        } else {
            await customAlert(response.message || 'Failed to approve document', 'Error');
        }
    } catch (error) {
        await customAlert('Error approving document: ' + error.message, 'Error');
    }
}

/**
 * Save document (create or update based on state)
 */
export async function saveDocument() {
    if (getState().currentTRX_UID) {
        await updateDocument();
    } else {
        await createDocument();
    }
}

/**
 * Export to Excel
 */
export function exportToExcel() {
    const filters = {
        search: $('#searchInput').val() || '',
        date_from: $('#dateFrom').val() || '',
        date_to: $('#dateTo').val() || ''
    };

    api.exportToExcel(filters);
}

// Expose functions globally for onclick handlers
window.viewDocument = viewDocument;
window.editDocument = editDocument;
window.deleteDocument = deleteDocument;
window.printDocument = printDocument;
window.approveDocument = approveDocument;
window.saveDocument = saveDocument;
window.exportToExcel = exportToExcel;

export default {
    createDocument,
    updateDocument,
    deleteDocument,
    viewDocument,
    editDocument,
    printDocument,
    approveDocument,
    saveDocument,
    exportToExcel
};
