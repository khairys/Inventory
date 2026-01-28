/**
 * Material Issued - Table Manager Module
 * 
 * Handles item table operations: add, delete, update rows
 * 
 * @module table-manager
 */

import { state, log, warn } from './config.js';
import { customConfirm, formatNumber, parseFormattedNumber } from './ui-helpers.js';

// ================================
// TABLE INITIALIZATION
// ================================

/**
 * Initialize item table
 */
export function initializeItemTable() {
    const tbody = document.getElementById('itemTableBody');
    if (!tbody) {
        warn('Item table body not found');
        return;
    }

    // Clear existing rows
    tbody.innerHTML = '';
    
    // Add one empty row
    addEmptyRow();
    
    log('Item table initialized');
}

// ================================
// ROW OPERATIONS
// ================================

/**
 * Add empty row to item table
 */
export function addEmptyRow() {
    const tbody = document.getElementById('itemTableBody');
    if (!tbody) return;

    const newRow = tbody.insertRow();
    newRow.className = 'hover:bg-gray-50 transition-colors';
    newRow.dataset.uomOutId = '1'; // Default UOM ID
    
    newRow.innerHTML = `
        <td class="px-3 py-2.5 text-center border-r border-gray-200">
            <button type="button" class="p-1.5 rounded-md hover:bg-blue-100 text-blue-600 transition-all duration-200" 
                    onclick="window.openStockRMLookup()" title="Add Item from Stock RM">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
            </button>
        </td>
        <td class="px-3 py-2.5 text-center border-r border-gray-200">
            <button type="button" class="delete-btn p-1.5 rounded-md hover:bg-red-100 text-red-600 transition-all duration-200" 
                    onclick="window.deleteRow(this)" title="Delete Row">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                          d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                </svg>
            </button>
        </td>
        <td class="px-3 py-2 border-r border-gray-200">
            <input type="text" class="table-input w-full" value="" placeholder="Job Order">
        </td>
        <td class="px-3 py-2 text-center border-r border-gray-200">
            <span class="text-gray-400">-</span>
        </td>
        <td class="px-3 py-2 border-r border-gray-200">
            <span class="text-gray-400">-</span>
        </td>
        <td class="px-3 py-2 text-center border-r border-gray-200">
            <span class="text-gray-400">--</span>
        </td>
        <td class="px-3 py-2 border-r border-gray-200">
            <input type="number" class="table-input w-full text-right" value="0" step="0.01" min="0">
        </td>
        <td class="px-3 py-2 text-center border-r border-gray-200">
            <span class="text-gray-700">Pcs</span>
        </td>
        <td class="px-3 py-2">
            <input type="text" class="table-input w-full" value="" placeholder="Add remark...">
        </td>
    `;
    
    log('Empty row added');
    return newRow;
}

/**
 * Add item row from stock RM data
 */
export function addItemRow(itemData) {
    const tbody = document.getElementById('itemTableBody');
    if (!tbody) return;

    const newRow = tbody.insertRow();
    newRow.className = 'hover:bg-gray-50 transition-colors';
    
    // Store item data in row dataset
    newRow.dataset.itemCode = itemData.ItemCode || '';
    newRow.dataset.uomOutId = itemData.UomOut || itemData.UomId || 1;
    
    newRow.innerHTML = `
        <td class="px-3 py-2.5 text-center border-r border-gray-200">
            <button type="button" class="p-1.5 rounded-md hover:bg-blue-100 text-blue-600 transition-all duration-200" 
                    onclick="window.openStockRMLookup()" title="Add Item from Stock RM">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
            </button>
        </td>
        <td class="px-3 py-2.5 text-center border-r border-gray-200">
            <button type="button" class="delete-btn p-1.5 rounded-md hover:bg-red-100 text-red-600 transition-all duration-200" 
                    onclick="window.deleteRow(this)" title="Delete Row">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                          d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                </svg>
            </button>
        </td>
        <td class="px-3 py-2 border-r border-gray-200">
            <input type="text" class="table-input w-full" value="${itemData.JobOrder || ''}" placeholder="Job Order">
        </td>
        <td class="px-3 py-2 text-center border-r border-gray-200">
            <span class="text-blue-600 font-medium">${itemData.ItemCode || ''}</span>
        </td>
        <td class="px-3 py-2 border-r border-gray-200">
            <span class="text-gray-700">${itemData.ItemName || ''}</span>
        </td>
        <td class="px-3 py-2 text-center border-r border-gray-200">
            <span class="text-gray-600">${itemData.Brand || '--'}</span>
        </td>
        <td class="px-3 py-2 border-r border-gray-200">
            <input type="number" class="table-input w-full text-right" 
                   value="${itemData.QtyOut || itemData.Qty || 0}" step="0.01" min="0" 
                   onchange="window.markFormChanged()">
        </td>
        <td class="px-3 py-2 text-center border-r border-gray-200">
            <span class="text-gray-700">${itemData.UnitContent || itemData.Uom || 'Pcs'}</span>
        </td>
        <td class="px-3 py-2">
            <input type="text" class="table-input w-full" 
                   value="${itemData.LineRemark || itemData.Remark || ''}" 
                   placeholder="Add remark..." 
                   onchange="window.markFormChanged()">
        </td>
    `;
    
    log('Item row added:', itemData.ItemCode);
    return newRow;
}

/**
 * Delete row from table
 */
export async function deleteRow(button) {
    const row = button.closest('tr');
    if (!row) return;

    const tbody = document.getElementById('itemTableBody');
    const rowCount = tbody?.getElementsByTagName('tr').length || 0;

    // Don't allow deleting the last row
    if (rowCount <= 1) {
        // Instead of deleting, clear the row data
        clearRow(row);
        return;
    }

    // Ask for confirmation
    const confirmed = await customConfirm(
        'Are you sure you want to delete this item?',
        'Delete Item'
    );

    if (confirmed) {
        row.remove();
        log('Row deleted');
        
        // Mark form as changed
        if (window.markFormChanged) {
            window.markFormChanged();
        }
    }
}

/**
 * Clear row data but keep the row
 */
function clearRow(row) {
    // Reset item code and UOM
    row.dataset.itemCode = '';
    row.dataset.uomOutId = '1';
    
    // Clear all input fields
    const inputs = row.querySelectorAll('input[type="text"], input[type="number"]');
    inputs.forEach(input => {
        if (input.type === 'number') {
            input.value = '0';
        } else {
            input.value = '';
        }
    });
    
    // Reset display spans
    const spans = row.querySelectorAll('span');
    spans.forEach((span, index) => {
        if (index === 0) { // Item Code
            span.textContent = '-';
            span.className = 'text-gray-400';
        } else if (index === 1) { // Item Name
            span.textContent = '-';
            span.className = 'text-gray-400';
        } else if (index === 2) { // Brand
            span.textContent = '--';
            span.className = 'text-gray-400';
        } else if (index === 3) { // UOM
            span.textContent = 'Pcs';
            span.className = 'text-gray-700';
        }
    });
    
    log('Row cleared');
}

// Make deleteRow global for onclick handlers
window.deleteRow = deleteRow;

// ================================
// DATA COLLECTION
// ================================

/**
 * Collect all items from table
 */
export function collectTableItems() {
    const tbody = document.getElementById('itemTableBody');
    if (!tbody) return [];

    const rows = tbody.getElementsByTagName('tr');
    const items = [];

    for (let i = 0; i < rows.length; i++) {
        const row = rows[i];
        const cells = row.cells;

        // Get item code from dataset or span
        const itemCodeSpan = cells[3]?.querySelector('span');
        const itemCode = row.dataset.itemCode || itemCodeSpan?.textContent.trim();

        // Skip empty rows (no item code or item code is "-")
        if (!itemCode || itemCode === '-' || itemCode === '') {
            continue;
        }

        // Get item name
        const itemNameSpan = cells[4]?.querySelector('span');
        const itemName = itemNameSpan?.textContent.trim() || '';

        // Get quantity
        const qtyInput = cells[6]?.querySelector('input[type="number"]');
        const qty = parseFloat(qtyInput?.value || 0);

        // Skip if quantity is 0
        if (qty <= 0) {
            continue;
        }

        // Get UOM ID from dataset
        const uomOutId = parseInt(row.dataset.uomOutId || 1);

        // Get line remark
        const remarkInput = cells[8]?.querySelector('input[type="text"]');
        const lineRemark = remarkInput?.value.trim() || '';

        // Get job order
        const jobOrderInput = cells[2]?.querySelector('input[type="text"]');
        const jobOrder = jobOrderInput?.value.trim() || '';

        items.push({
            item_code: itemCode,
            item_name: itemName,
            qty_total: qty,
            uom_out_id: uomOutId,
            line_remark: lineRemark,
            job_order: jobOrder,
            qty_pack: 0,
            uom_pack: '',
            qty_per_pack: 1,
            currency_id: 1,
            price: 0,
            line_uid_po: ''
        });
    }

    log('Collected items:', items.length);
    return items;
}

/**
 * Get table item count
 */
export function getItemCount() {
    const items = collectTableItems();
    return items.length;
}

/**
 * Validate table items
 */
export function validateTableItems() {
    const items = collectTableItems();

    if (items.length === 0) {
        return {
            valid: false,
            message: 'Please add at least one item'
        };
    }

    // Check for duplicate item codes
    const itemCodes = items.map(item => item.item_code);
    const duplicates = itemCodes.filter((code, index) => itemCodes.indexOf(code) !== index);

    if (duplicates.length > 0) {
        return {
            valid: false,
            message: `Duplicate items found: ${duplicates.join(', ')}`
        };
    }

    return {
        valid: true,
        items: items
    };
}

// ================================
// TABLE UTILITIES
// ================================

/**
 * Clear all table rows
 */
export function clearTable() {
    const tbody = document.getElementById('itemTableBody');
    if (!tbody) return;

    tbody.innerHTML = '';
    addEmptyRow();
    
    log('Table cleared');
}

/**
 * Load items into table
 */
export function loadItemsToTable(items) {
    if (!Array.isArray(items) || items.length === 0) {
        initializeItemTable();
        return;
    }

    const tbody = document.getElementById('itemTableBody');
    if (!tbody) return;

    tbody.innerHTML = '';

    items.forEach(item => {
        addItemRow(item);
    });

    log('Items loaded to table:', items.length);
}

/**
 * Get table state for comparison
 */
export function getTableState() {
    const tbody = document.getElementById('itemTableBody');
    if (!tbody) return { rowCount: 0, items: [] };

    return {
        rowCount: tbody.getElementsByTagName('tr').length,
        items: collectTableItems()
    };
}

export default {
    initializeItemTable,
    addEmptyRow,
    addItemRow,
    deleteRow,
    collectTableItems,
    getItemCount,
    validateTableItems,
    clearTable,
    loadItemsToTable,
    getTableState
};
