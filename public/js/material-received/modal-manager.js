/**
 * Material Received - Modal Manager Module
 * 
 * Handles all modal operations: open, close, populate data
 * 
 * @module modal-manager
 */

import { state, setState } from './config.js';
import * as api from './api.js';
import { customAlert, showLoading, hideLoading, formatDate } from './ui-helpers.js';

/**
 * Open Add Document Modal
 */
export async function openAddDocumentModal(docType) {
    setState('currentDocSeries', docType.id);
    setState('currentTRX_UID', null);
    
    // Set doc type in form
    document.getElementById('docTypeName').textContent = docType.name;
    document.getElementById('seriesNum').value = docType.id;
    
    // Reset form
    document.getElementById('materialReceivedForm').reset();
    document.getElementById('itemTableBody').innerHTML = '';
    
    // Load departments
    await loadDepartmentsDropdown();
    
    // Show modal
    document.getElementById('detailModal').style.display = 'flex';
    document.body.classList.add('modal-open');
}

/**
 * Open Edit Document Modal
 */
export async function openEditDocumentModal(docNo) {
    try {
        showLoading('Loading document...');
        
        const response = await api.fetchDocument(docNo);
        
        if (response.success) {
            populateForm(response.document, response.items);
            setState('currentTRX_UID', response.document.TRX_UID);
            setState('currentDocSeries', response.document.SeriesNum);
            
            document.getElementById('detailModal').style.display = 'flex';
            document.body.classList.add('modal-open');
        } else {
            await customAlert(response.message, 'Error');
        }
        
        hideLoading();
    } catch (error) {
        hideLoading();
        await customAlert('Failed to load document: ' + error.message, 'Error');
    }
}

/**
 * Close Detail Modal
 */
export function closeDetailModal() {
    document.getElementById('detailModal').style.display = 'none';
    document.body.classList.remove('modal-open');
    setState('currentTRX_UID', null);
    setState('currentDocSeries', null);
}

/**
 * Open Item Lookup Modal
 */
export async function openItemLookupModal() {
    document.getElementById('itemLookupModal').style.display = 'flex';
    document.body.classList.add('modal-open');
    
    // Load items
    await loadItemLookupData();
}

/**
 * Close Item Lookup Modal
 */
export function closeItemLookupModal() {
    document.getElementById('itemLookupModal').style.display = 'none';
    document.body.classList.remove('modal-open');
}

/**
 * Open Supplier Lookup Modal
 */
export async function openSupplierLookupModal() {
    document.getElementById('supplierLookupModal').style.display = 'flex';
    document.body.classList.add('modal-open');
    
    // Load suppliers
    await loadSupplierLookupData();
}

/**
 * Close Supplier Lookup Modal
 */
export function closeSupplierLookupModal() {
    document.getElementById('supplierLookupModal').style.display = 'none';
    document.body.classList.remove('modal-open');
}

/**
 * Open Period Selector Modal
 */
export async function openPeriodModal() {
    document.getElementById('periodModal').style.display = 'flex';
    document.body.classList.add('modal-open');
    
    // Load periods
    await loadPeriodsData();
}

/**
 * Close Period Modal
 */
export function closePeriodModal() {
    document.getElementById('periodModal').style.display = 'none';
    document.body.classList.remove('modal-open');
}

/**
 * Open Transaction Log Modal
 */
export async function openTransactionLogModal(trxUid) {
    try {
        showLoading('Loading transaction log...');
        
        const response = await api.fetchTransactionLog(trxUid);
        
        if (response.success) {
            populateTransactionLog(response.logs);
            document.getElementById('transactionLogModal').style.display = 'flex';
            document.body.classList.add('modal-open');
        } else {
            await customAlert(response.message, 'Error');
        }
        
        hideLoading();
    } catch (error) {
        hideLoading();
        await customAlert('Failed to load transaction log: ' + error.message, 'Error');
    }
}

/**
 * Close Transaction Log Modal
 */
export function closeTransactionLogModal() {
    document.getElementById('transactionLogModal').style.display = 'none';
    document.body.classList.remove('modal-open');
}

/**
 * Open Edit Details Modal
 */
export async function openEditDetailsModal(trxUid) {
    try {
        showLoading('Loading details...');
        
        const response = await api.fetchDocumentDetails(trxUid);
        
        if (response.success) {
            populateEditDetailsForm(response.items);
            setState('currentTRX_UID', trxUid);
            document.getElementById('editDetailsModal').style.display = 'flex';
            document.body.classList.add('modal-open');
        } else {
            await customAlert(response.message, 'Error');
        }
        
        hideLoading();
    } catch (error) {
        hideLoading();
        await customAlert('Failed to load details: ' + error.message, 'Error');
    }
}

/**
 * Close Edit Details Modal
 */
export function closeEditDetailsModal() {
    document.getElementById('editDetailsModal').style.display = 'none';
    document.body.classList.remove('modal-open');
}

/**
 * Helper: Load departments dropdown
 */
async function loadDepartmentsDropdown() {
    const departments = await api.loadDepartments();
    const select = document.getElementById('deptId');
    
    select.innerHTML = '<option value="">Select Department...</option>';
    departments.forEach(dept => {
        select.innerHTML += `<option value="${dept.Id}">${dept.Department}</option>`;
    });
}

/**
 * Helper: Load item lookup data
 */
async function loadItemLookupData() {
    const items = await api.getItemPOPR();
    const tbody = document.getElementById('itemLookupTableBody');
    
    tbody.innerHTML = items.map(item => `
        <tr onclick="window.selectItemFromLookup('${item.ItemCode}')">
            <td>${item.ItemCode}</td>
            <td>${item.ItemName}</td>
            <td>${item.Brand || '-'}</td>
            <td>${item.DocPurchase || '-'}</td>
        </tr>
    `).join('');
}

/**
 * Helper: Load supplier lookup data
 */
async function loadSupplierLookupData() {
    const suppliers = await api.loadSuppliers();
    const tbody = document.getElementById('supplierLookupTableBody');
    
    tbody.innerHTML = suppliers.map(supplier => `
        <tr onclick="window.selectSupplierFromLookup('${supplier.BPCode}', '${supplier.BPName}')">
            <td>${supplier.BPCode}</td>
            <td>${supplier.BPName}</td>
        </tr>
    `).join('');
}

/**
 * Helper: Load periods data
 */
async function loadPeriodsData() {
    const periods = await api.loadPeriods();
    const tbody = document.getElementById('periodTableBody');
    
    tbody.innerHTML = periods.map(period => `
        <tr onclick="window.selectPeriod('${period.PeriodCode}', '${period.JournalPeriod}')">
            <td>${period.JournalPeriod}</td>
            <td>${period.PeriodCode}</td>
            <td>${period.Posted ? 'Yes' : 'No'}</td>
        </tr>
    `).join('');
}

/**
 * Helper: Populate form with document data
 */
function populateForm(document, items) {
    document.getElementById('seriesNum').value = document.SeriesNum;
    document.getElementById('docNo').value = document.DocNo;
    document.getElementById('trxDate').value = document.TRX_Date;
    document.getElementById('deptId').value = document.DeptIdTo;
    document.getElementById('refNumber').value = document.RefNumber || '';
    document.getElementById('remarks').value = document.Remarks || '';
    
    // Populate items table
    const tbody = document.getElementById('itemTableBody');
    tbody.innerHTML = items.map((item, index) => `
        <tr>
            <td>${index + 1}</td>
            <td>${item.ItemCode}</td>
            <td>${item.ItemName}</td>
            <td>${item.QtyTotal}</td>
            <td>${item.UomContent}</td>
            <td>
                <button onclick="window.editItemRow(${index})" class="text-blue-600">
                    <i class="fas fa-edit"></i>
                </button>
                <button onclick="window.deleteItemRow(${index})" class="text-red-600">
                    <i class="fas fa-trash"></i>
                </button>
            </td>
        </tr>
    `).join('');
}

/**
 * Helper: Populate transaction log
 */
function populateTransactionLog(logs) {
    const tbody = document.getElementById('transactionLogBody');
    
    tbody.innerHTML = logs.map(log => `
        <tr>
            <td>${formatDate(log.LogDate)}</td>
            <td>${log.Action}</td>
            <td>${log.UserName}</td>
            <td>${log.Notes || '-'}</td>
        </tr>
    `).join('');
}

/**
 * Helper: Populate edit details form
 */
function populateEditDetailsForm(items) {
    const tbody = document.getElementById('editDetailsTableBody');
    
    tbody.innerHTML = items.map((item, index) => `
        <tr>
            <td>${item.ItemCode}</td>
            <td>${item.ItemName}</td>
            <td>
                <input type="number" value="${item.QtyTotal}" 
                       class="form-input" data-field="qty" data-index="${index}">
            </td>
            <td>
                <input type="text" value="${item.LineRemark || ''}" 
                       class="form-input" data-field="remark" data-index="${index}">
            </td>
        </tr>
    `).join('');
}

// Expose functions globally for onclick handlers
window.closeDetailModal = closeDetailModal;
window.closeItemLookupModal = closeItemLookupModal;
window.closeSupplierLookupModal = closeSupplierLookupModal;
window.closePeriodModal = closePeriodModal;
window.closeTransactionLogModal = closeTransactionLogModal;
window.closeEditDetailsModal = closeEditDetailsModal;

export default {
    openAddDocumentModal,
    openEditDocumentModal,
    closeDetailModal,
    openItemLookupModal,
    closeItemLookupModal,
    openSupplierLookupModal,
    closeSupplierLookupModal,
    openPeriodModal,
    closePeriodModal,
    openTransactionLogModal,
    closeTransactionLogModal,
    openEditDetailsModal,
    closeEditDetailsModal
};
