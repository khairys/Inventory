/**
 * Material Received - Table Handlers Module
 * Row selection, toggling details, table operations
 */

// Track currently expanded row
let expandedRowId = null;

/**
 * Select Row in Table
 */
function selectRow(element, trxUid) {
    // Remove previous selection
    document.querySelectorAll('.row-selectable').forEach(row => {
        row.classList.remove('selected-row');
    });
    
    // Add selection to clicked row
    element.classList.add('selected-row');
    
    // Store selected row data
    window.selectedTrxUid = trxUid;
    window.selectedRowElement = element;
    window.selectedRowData = {
        trxUid: trxUid,
        docNo: element.dataset.docno || '',
        dataStatus: element.dataset.status || 'Open Data'
    };
    
    console.log('Row selected:', window.selectedRowData);
}

/**
 * Toggle Details Row (expandable)
 */
function toggleDetails(event, button, trxUid) {
    event.stopPropagation();
    
    const row = button.closest('tr');
    const detailsRow = row.nextElementSibling;
    const icon = button.querySelector('.icon-expand');
    
    // Check if details row exists and is a details container
    if (detailsRow && detailsRow.classList.contains('details-row')) {
        // Toggle existing row
        if (detailsRow.style.display === 'none') {
            detailsRow.style.display = 'table-row';
            if (icon) icon.style.transform = 'rotate(90deg)';
            expandedRowId = trxUid;
            loadItemDetails(trxUid, detailsRow.querySelector('.details-container'));
        } else {
            detailsRow.style.display = 'none';
            if (icon) icon.style.transform = 'rotate(0deg)';
            expandedRowId = null;
        }
    } else {
        // Create new details row
        const newDetailsRow = document.createElement('tr');
        newDetailsRow.className = 'details-row';
        newDetailsRow.innerHTML = `
            <td colspan="12" class="p-0">
                <div class="details-container bg-gray-50 border-t border-b border-gray-200 p-4">
                    <div class="flex items-center justify-center py-4">
                        <svg class="animate-spin h-6 w-6 text-blue-600" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <span class="ml-2 text-gray-600">Loading details...</span>
                    </div>
                </div>
            </td>
        `;
        row.after(newDetailsRow);
        if (icon) icon.style.transform = 'rotate(90deg)';
        expandedRowId = trxUid;
        loadItemDetails(trxUid, newDetailsRow.querySelector('.details-container'));
    }
}

/**
 * Load Item Details for Expanded Row
 */
async function loadItemDetails(trxUid, container) {
    try {
        const url = window.APP_ROUTES.materialReceivedDetails.replace('__ID__', trxUid);
        console.log('📦 Loading details from:', url);
        
        const response = await fetch(url);
        
        if (!response.ok) {
            throw new Error(`HTTP ${response.status}: ${response.statusText}`);
        }
        
        const data = await response.json();
        console.log('📦 Details response:', data);
        
        // API returns 'details' not 'items'
        const items = data.details || data.items || [];
        
        if (data.success && items.length > 0) {
            let html = `
                <div class="overflow-x-auto">
                    <table class="min-w-full text-xs">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="px-3 py-2 text-left text-gray-600 font-semibold">Item Code</th>
                                <th class="px-3 py-2 text-left text-gray-600 font-semibold">Item Name</th>
                                <th class="px-3 py-2 text-left text-gray-600 font-semibold">Brand</th>
                                <th class="px-3 py-2 text-right text-gray-600 font-semibold">Qty</th>
                                <th class="px-3 py-2 text-left text-gray-600 font-semibold">Unit</th>
                                <th class="px-3 py-2 text-left text-gray-600 font-semibold">Remark</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
            `;
            
            items.forEach(item => {
                html += `
                    <tr class="hover:bg-white">
                        <td class="px-3 py-2 text-blue-600 font-medium">${item.ItemCode || ''}</td>
                        <td class="px-3 py-2 text-gray-700">${item.ItemName || ''}</td>
                        <td class="px-3 py-2 text-gray-600">${item.Brand || ''}</td>
                        <td class="px-3 py-2 text-right text-gray-700">${parseFloat(item.QtyTotal || item.Qty || 0).toFixed(2)}</td>
                        <td class="px-3 py-2 text-gray-600">${item.UnitContent || item.Unit || ''}</td>
                        <td class="px-3 py-2 text-gray-500">${item.LineRemark || item.Remark || '-'}</td>
                    </tr>
                `;
            });
            
            html += `
                        </tbody>
                    </table>
                </div>
            `;
            
            container.innerHTML = html;
        } else {
            container.innerHTML = `
                <div class="text-center py-4 text-gray-500">
                    <svg class="w-8 h-8 mx-auto mb-2 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                    </svg>
                    No items found for this document
                </div>
            `;
        }
    } catch (error) {
        console.error('Error loading item details:', error);
        container.innerHTML = `
            <div class="text-center py-4 text-red-500">
                <svg class="w-8 h-8 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                Error loading details: ${error.message}
            </div>
        `;
    }
}

/**
 * Open Detail with Status Check
 */
async function openDetailWithStatusCheck(trxUid, status) {
    console.log('📝 Opening detail for:', trxUid, 'Status:', status);
    
    // Check if status is Posted/Closed
    if (status && (status.toLowerCase() === 'posted' || status.toLowerCase() === 'closed')) {
        await customAlert('This document has been posted and cannot be edited.', 'Information');
        return;
    }
    
    openDetail(trxUid);
}

/**
 * Edit Selected Row
 */
function editSelectedRow() {
    // Check if a row is selected
    if (!window.selectedTrxUid || !window.selectedRowData) {
        customAlert('Please select a row to edit', 'Warning');
        return;
    }
    
    const trxUid = window.selectedTrxUid;
    const status = window.selectedRowData.dataStatus || 'Open Data';
    
    console.log('📝 Edit selected row:', trxUid, 'Status:', status);
    
    // Use openDetailWithStatusCheck to handle status validation
    openDetailWithStatusCheck(trxUid, status);
}

/**
 * Delete Row from Item Table
 */
function deleteRow(button) {
    const row = button.closest('tr');
    if (row) {
        const itemCode = row.querySelector('td:nth-child(5) span')?.textContent || '';
        
        // Remove from currentItems array
        if (itemCode) {
            currentItems = currentItems.filter(item => item.ItemCode !== itemCode);
        }
        
        row.remove();
        
        // Check if table is now empty
        const tbody = document.getElementById('itemTableBody');
        if (tbody && tbody.querySelectorAll('tr').length === 0) {
            tbody.innerHTML = '<tr><td colspan="11" class="px-4 py-8 text-center text-gray-400 text-xs">No items selected. Select items from Item PO/PR to begin.</td></tr>';
        }
        
        markFormChanged();
    }
}

/**
 * Update Item Quantity
 */
function updateItemQty(index, value) {
    if (currentItems[index]) {
        currentItems[index].QtyTotal = parseFloat(value) || 0;
        markFormChanged();
    }
}

/**
 * Update Item Remark
 */
function updateItemRemark(index, value) {
    if (currentItems[index]) {
        currentItems[index].LineRemark = value;
        markFormChanged();
    }
}

// Export to global scope
window.MaterialReceived = window.MaterialReceived || {};
window.MaterialReceived.TableHandlers = {
    selectRow,
    toggleDetails,
    loadItemDetails,
    openDetailWithStatusCheck,
    editSelectedRow,
    deleteRow,
    updateItemQty,
    updateItemRemark
};

// Direct exports for backward compatibility
window.selectRow = selectRow;
window.toggleDetails = toggleDetails;
window.loadItemDetails = loadItemDetails;
window.openDetailWithStatusCheck = openDetailWithStatusCheck;
window.editSelectedRow = editSelectedRow;
window.deleteRow = deleteRow;
window.updateItemQty = updateItemQty;
window.updateItemRemark = updateItemRemark;
