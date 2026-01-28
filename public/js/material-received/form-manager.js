/**
 * Material Received - Form Manager Module
 * 
 * Handles form operations: validation, submission, change tracking
 * 
 * @module form-manager
 */

import { VALIDATION, state, setState, getState } from './config.js';
import { customAlert } from './ui-helpers.js';

let currentItems = [];

/**
 * Validate form data
 */
export function validateForm(formData) {
    const errors = [];

    // Check required fields
    VALIDATION.requiredFields.forEach(field => {
        if (!formData[field]) {
            errors.push(`Field ${field} is required`);
        }
    });

    // Check items
    if (!formData.items || formData.items.length < VALIDATION.minItems) {
        errors.push(`At least ${VALIDATION.minItems} item is required`);
    }

    // Check DocNo length
    if (formData.doc_no && formData.doc_no.length > VALIDATION.maxDocNoLength) {
        errors.push(`Doc No max length is ${VALIDATION.maxDocNoLength} characters`);
    }

    // Check RefNumber length
    if (formData.ref_number && formData.ref_number.length > VALIDATION.maxRefNumberLength) {
        errors.push(`Ref Number max length is ${VALIDATION.maxRefNumberLength} characters`);
    }

    return {
        valid: errors.length === 0,
        errors
    };
}

/**
 * Collect form data
 */
export function collectFormData() {
    const formData = {
        series_num: parseInt(document.getElementById('seriesNum').value),
        doc_no: document.getElementById('docNo').value.trim(),
        trx_date: document.getElementById('trxDate').value,
        dept_id: parseInt(document.getElementById('deptId').value),
        dept_from: document.getElementById('deptFrom')?.value || null,
        reff_no: document.getElementById('refNumber').value.trim(),
        remarks: document.getElementById('remarks').value.trim(),
        items: collectItemsData()
    };

    return formData;
}

/**
 * Collect items data from table
 */
export function collectItemsData() {
    return currentItems.map(item => ({
        item_code: item.ItemCode,
        qty_total: parseFloat(item.QtyTotal) || 0,
        uom_content_id: parseInt(item.UomContentId) || 1,
        line_uid_po: item.LineUIDPO || '',
        qty_pack: parseFloat(item.QtyPack) || 0,
        uom_pack: item.UomPack || '',
        qty_per_pack: parseFloat(item.QtyPerPack) || 1,
        currency_id: parseInt(item.CurrencyId) || 1,
        price: parseFloat(item.Price) || 0,
        doc_no_app: item.DocNoApp || '',
        item_receive: item.ItemReceive || 0,
        use_start: item.UseStart || 0,
        line_remark: item.LineRemark || ''
    }));
}

/**
 * Populate form with data
 */
export function populateForm(data) {
    if (data.series_num) document.getElementById('seriesNum').value = data.series_num;
    if (data.doc_no) document.getElementById('docNo').value = data.doc_no;
    if (data.trx_date) document.getElementById('trxDate').value = data.trx_date;
    if (data.dept_id) document.getElementById('deptId').value = data.dept_id;
    if (data.dept_from) document.getElementById('deptFrom').value = data.dept_from;
    if (data.reff_no) document.getElementById('refNumber').value = data.reff_no;
    if (data.remarks) document.getElementById('remarks').value = data.remarks;

    if (data.items) {
        currentItems = data.items;
        refreshItemsTable();
    }
}

/**
 * Clear form
 */
export function clearForm() {
    document.getElementById('materialReceivedForm').reset();
    currentItems = [];
    refreshItemsTable();
    setState('hasFormChanged', false);
}

/**
 * Track form changes
 */
export function trackFormChanges() {
    const form = document.getElementById('materialReceivedForm');
    
    if (!form) return;

    // Capture original data
    setState('originalFormData', collectFormData());

    // Listen to changes
    form.addEventListener('input', () => {
        setState('hasFormChanged', true);
    });

    form.addEventListener('change', () => {
        setState('hasFormChanged', true);
    });
}

/**
 * Check if form has unsaved changes
 */
export function hasUnsavedChanges() {
    if (!getState().hasFormChanged) return false;

    const original = getState().originalFormData;
    const current = collectFormData();

    return JSON.stringify(original) !== JSON.stringify(current);
}

/**
 * Add item to table
 */
export function addItem(item) {
    currentItems.push(item);
    refreshItemsTable();
    setState('hasFormChanged', true);
}

/**
 * Update item in table
 */
export function updateItem(index, item) {
    if (currentItems[index]) {
        currentItems[index] = { ...currentItems[index], ...item };
        refreshItemsTable();
        setState('hasFormChanged', true);
    }
}

/**
 * Remove item from table
 */
export function removeItem(index) {
    if (index >= 0 && index < currentItems.length) {
        currentItems.splice(index, 1);
        refreshItemsTable();
        setState('hasFormChanged', true);
    }
}

/**
 * Get current items
 */
export function getItems() {
    return currentItems;
}

/**
 * Set items
 */
export function setItems(items) {
    currentItems = items || [];
    refreshItemsTable();
}

/**
 * Refresh items table display
 */
function refreshItemsTable() {
    const tbody = document.getElementById('itemTableBody');
    if (!tbody) return;

    if (currentItems.length === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="6" class="text-center text-gray-500">No items added yet</td>
            </tr>
        `;
        return;
    }

    tbody.innerHTML = currentItems.map((item, index) => `
        <tr>
            <td class="text-center">${index + 1}</td>
            <td>${item.ItemCode}</td>
            <td>${item.ItemName || '-'}</td>
            <td class="text-right">${item.QtyTotal}</td>
            <td>${item.UomContent || 'PCS'}</td>
            <td class="text-center">
                <button onclick="window.editItemRow(${index})" 
                        class="text-blue-600 hover:text-blue-800" title="Edit">
                    <i class="fas fa-edit"></i>
                </button>
                <button onclick="window.deleteItemRow(${index})" 
                        class="text-red-600 hover:text-red-800 ml-2" title="Delete">
                    <i class="fas fa-trash"></i>
                </button>
            </td>
        </tr>
    `).join('');
}

/**
 * Calculate totals
 */
export function calculateTotals() {
    const totalQty = currentItems.reduce((sum, item) => sum + (parseFloat(item.QtyTotal) || 0), 0);
    const totalValue = currentItems.reduce((sum, item) => {
        const qty = parseFloat(item.QtyTotal) || 0;
        const price = parseFloat(item.Price) || 0;
        return sum + (qty * price);
    }, 0);

    return {
        totalItems: currentItems.length,
        totalQty,
        totalValue
    };
}

/**
 * Update totals display
 */
export function updateTotalsDisplay() {
    const totals = calculateTotals();
    
    const totalItemsEl = document.getElementById('totalItems');
    const totalQtyEl = document.getElementById('totalQty');
    const totalValueEl = document.getElementById('totalValue');

    if (totalItemsEl) totalItemsEl.textContent = totals.totalItems;
    if (totalQtyEl) totalQtyEl.textContent = totals.totalQty.toFixed(2);
    if (totalValueEl) totalValueEl.textContent = 'Rp ' + totals.totalValue.toLocaleString('id-ID');
}

// Expose functions globally for onclick handlers
window.editItemRow = function(index) {
    // TODO: Open edit item modal
    customAlert('Edit item functionality coming soon', 'Info');
};

window.deleteItemRow = function(index) {
    removeItem(index);
    updateTotalsDisplay();
};

export default {
    validateForm,
    collectFormData,
    collectItemsData,
    populateForm,
    clearForm,
    trackFormChanges,
    hasUnsavedChanges,
    addItem,
    updateItem,
    removeItem,
    getItems,
    setItems,
    calculateTotals,
    updateTotalsDisplay
};
