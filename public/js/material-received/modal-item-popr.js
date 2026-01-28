/**
 * Material Received - Modal Handlers Module
 * Item POPR Modal, Supplier Modal, Period Modal, Item Lookup Modal, Transaction Log Modal
 */

// ===== ITEM POPR MODAL =====
let itemPOPRData = [];
let selectedItemPOPR = new Set();

/**
 * Open Item POPR Modal
 */
async function openItemPOPRLookup() {
    const modal = document.getElementById('itemPOPRModal');
    if (!modal) {
        console.error('Item POPR Modal not found');
        return;
    }
    
    if (!selectedDocType || !selectedDocType.series) {
        await customAlert('Please select a document type first', 'Warning');
        return;
    }
    
    modal.style.display = 'flex';
    selectedItemPOPR.clear();
    updateItemPOPRSelectedCount();
    updateToggleButtonState();
    
    const toDept = document.getElementById('toDeptSelect')?.value || '';
    const docSeries = selectedDocType.series || '';
    await loadItemPOPRData('', toDept, docSeries);
}

/**
 * Close Item POPR Modal
 */
function closeItemPOPRLookup() {
    const modal = document.getElementById('itemPOPRModal');
    if (modal) {
        modal.style.display = 'none';
        selectedItemPOPR.clear();
        updateItemPOPRSelectedCount();
        updateToggleButtonState();
    }
}

/**
 * Load Item POPR Data
 */
async function loadItemPOPRData(search = '', deptId = '', docSeries = '') {
    try {
        const tbody = document.getElementById('itemPOPRTableBody');
        if (!tbody) return;
        
        tbody.innerHTML = `
            <tr>
                <td colspan="14" class="px-4 py-8 text-center text-gray-400">
                    <div class="flex items-center justify-center gap-2">
                        <svg class="animate-spin h-5 w-5 text-blue-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <span>Loading item data...</span>
                    </div>
                </td>
            </tr>
        `;
        
        const url = `${window.APP_ROUTES.materialReceivedGetItemPOPR}?search=${encodeURIComponent(search)}&dept_id=${deptId}&doc_series=${encodeURIComponent(docSeries)}`;
        const response = await fetch(url);
        
        if (!response.ok) {
            throw new Error(`HTTP ${response.status}: ${response.statusText}`);
        }
        
        const data = await response.json();
        
        if (data.success && data.items) {
            const validItems = data.items.filter(item => {
                return item && item.ItemCode && typeof item.ItemCode === 'string' && item.ItemCode.trim() !== '';
            });
            
            validItems.forEach((item, index) => {
                if (item.ItemCode) item.ItemCode = item.ItemCode.trim();
                item._rowId = index;
            });
            
            itemPOPRData = validItems;
            displayItemPOPRData(itemPOPRData);
        } else {
            itemPOPRData = [];
            tbody.innerHTML = `<tr><td colspan="14" class="px-4 py-8 text-center text-gray-400">No items found</td></tr>`;
        }
    } catch (error) {
        console.error('Error loading item POPR data:', error);
        const tbody = document.getElementById('itemPOPRTableBody');
        if (tbody) {
            tbody.innerHTML = `<tr><td colspan="14" class="px-4 py-8 text-center text-red-500">Error loading data: ${error.message}</td></tr>`;
        }
    }
}

/**
 * Display Item POPR Data
 */
function displayItemPOPRData(items) {
    const tbody = document.getElementById('itemPOPRTableBody');
    if (!tbody) return;
    
    if (!items || items.length === 0) {
        tbody.innerHTML = `<tr><td colspan="14" class="px-4 py-8 text-center text-gray-400">No items found</td></tr>`;
        return;
    }
    
    const validItems = items.filter(item => item && item.ItemCode && typeof item.ItemCode === 'string' && item.ItemCode.trim() !== '');
    
    tbody.innerHTML = '';
    validItems.forEach((item, index) => {
        const row = document.createElement('tr');
        row.className = index % 2 === 0 ? 'bg-white hover:bg-blue-50' : 'bg-gray-50 hover:bg-blue-50';
        row.className += ' border-b border-gray-200 transition-colors cursor-pointer';
        row.setAttribute('data-row-id', item._rowId);
        
        const itemCode = (item.ItemCode || '').trim();
        const rowId = item._rowId;
        
        const itemExistsInDetail = currentItems.some(detailItem => detailItem.ItemCode === itemCode);
        if (itemExistsInDetail && !selectedItemPOPR.has(rowId)) {
            selectedItemPOPR.add(rowId);
        }
        
        const isSelected = selectedItemPOPR.has(rowId);
        
        row.onclick = function(e) {
            if (e.target.type !== 'checkbox') {
                const checkbox = this.querySelector('.item-popr-checkbox');
                if (checkbox) {
                    checkbox.checked = !checkbox.checked;
                    toggleItemPOPRSelection(rowId);
                }
            }
        };
        
        row.innerHTML = `
            <td class="px-2 py-1.5 text-center border border-gray-300" onclick="event.stopPropagation()">
                <input type="checkbox" class="item-popr-checkbox cursor-pointer w-4 h-4" data-row-id="${rowId}" data-item-code="${itemCode}" onchange="toggleItemPOPRSelection(${rowId})" ${isSelected ? 'checked' : ''}>
            </td>
            <td class="px-2 py-1.5 text-center text-gray-700 border border-gray-300">${itemCode}</td>
            <td class="px-2 py-1.5 text-left text-gray-700 border border-gray-300">${item.ItemName || ''}</td>
            <td class="px-2 py-1.5 text-center text-gray-700 border border-gray-300">${item.Brand || ''}</td>
            <td class="px-2 py-1.5 text-left text-gray-700 border border-gray-300">${item.AddSpecification || ''}</td>
            <td class="px-2 py-1.5 text-center text-gray-700 border border-gray-300">${parseFloat(item.QtyPO || 0).toFixed(2)}</td>
            <td class="px-2 py-1.5 text-center text-gray-700 border border-gray-300">${parseFloat(item.QtyReceived || 0).toFixed(2)}</td>
            <td class="px-2 py-1.5 text-center font-semibold text-blue-600 border border-gray-300">${parseFloat(item.Outstanding || 0).toFixed(2)}</td>
            <td class="px-2 py-1.5 text-center text-gray-700 border border-gray-300">${item.UnitPO || ''}</td>
            <td class="px-2 py-1.5 text-left text-gray-700 border border-gray-300">${item.Vendor || ''}</td>
            <td class="px-2 py-1.5 text-center text-gray-700 border border-gray-300">${item.DocPurchase || ''}</td>
            <td class="px-2 py-1.5 text-left text-gray-700 border border-gray-300">${item.ItemRemarks || ''}</td>
            <td class="px-2 py-1.5 text-center text-gray-700 border border-gray-300">${item.Cur || ''}</td>
            <td class="px-2 py-1.5 text-right text-gray-700 border border-gray-300">${parseFloat(item.Price || 0).toFixed(2)}</td>
        `;
        
        tbody.appendChild(row);
    });
    
    updateItemPOPRSelectedCount();
    updateToggleButtonState();
}

/**
 * Toggle Item POPR Selection
 */
function toggleItemPOPRSelection(itemCode) {
    if (selectedItemPOPR.has(itemCode)) {
        selectedItemPOPR.delete(itemCode);
    } else {
        selectedItemPOPR.add(itemCode);
    }
    updateItemPOPRSelectedCount();
    updateToggleButtonState();
}

/**
 * Update Selected Count
 */
function updateItemPOPRSelectedCount() {
    const countEl = document.getElementById('itemPOPRSelectedCount');
    if (countEl) {
        countEl.innerHTML = `Selected: <strong class="text-blue-500">${selectedItemPOPR.size}</strong> items`;
    }
}

/**
 * Filter Item POPR
 */
function filterItemPOPR() {
    const search = document.getElementById('itemPOPRSearch')?.value || '';
    const toDept = document.getElementById('toDeptSelect')?.value || '';
    const docSeries = selectedDocType?.series || '';
    loadItemPOPRData(search, toDept, docSeries);
}

/**
 * Clear Search
 */
function clearItemPOPRSearch() {
    document.getElementById('itemPOPRSearch').value = '';
    filterItemPOPR();
}

/**
 * Toggle Select All / Unselect All
 */
function toggleSelectAllItemPOPR() {
    if (!itemPOPRData || itemPOPRData.length === 0) {
        customAlert('No items available', 'Warning');
        return;
    }
    
    const totalRows = itemPOPRData.length;
    const allSelected = selectedItemPOPR.size >= totalRows;
    
    if (allSelected) {
        unselectAllItemPOPR();
    } else {
        selectAllItemPOPR();
    }
}

function selectAllItemPOPR() {
    if (!itemPOPRData || itemPOPRData.length === 0) {
        customAlert('No items to select', 'Warning');
        return;
    }
    
    selectedItemPOPR.clear();
    itemPOPRData.forEach((item) => {
        selectedItemPOPR.add(item._rowId);
    });
    
    const checkboxes = document.querySelectorAll('.item-popr-checkbox');
    checkboxes.forEach(cb => { cb.checked = true; });
    
    updateItemPOPRSelectedCount();
    updateToggleButtonState();
}

function unselectAllItemPOPR() {
    selectedItemPOPR.clear();
    
    const checkboxes = document.querySelectorAll('.item-popr-checkbox');
    checkboxes.forEach(cb => { cb.checked = false; });
    
    updateItemPOPRSelectedCount();
    updateToggleButtonState();
}

function updateToggleButtonState() {
    const btn = document.getElementById('btnToggleSelectAllItemPOPR');
    const btnText = document.getElementById('btnToggleSelectAllItemPOPRText');
    
    if (!btn || !btnText || !itemPOPRData || itemPOPRData.length === 0) return;
    
    const totalRows = itemPOPRData.length;
    const selectedCount = selectedItemPOPR.size;
    
    if (selectedCount >= totalRows && selectedCount > 0) {
        btnText.textContent = 'Unchoice All';
        btn.className = 'px-3 py-1.5 bg-red-600 text-white rounded hover:bg-red-700 text-xs font-medium transition-colors flex items-center gap-1';
        btn.querySelector('svg').innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>';
    } else {
        btnText.textContent = 'Choice All';
        btn.className = 'px-3 py-1.5 bg-emerald-600 text-white rounded hover:bg-emerald-700 text-xs font-medium transition-colors flex items-center gap-1';
        btn.querySelector('svg').innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>';
    }
}

/**
 * Add Selected Items to Detail Table
 */
function addSelectedItemPOPR() {
    if (selectedItemPOPR.size === 0) {
        customAlert('Please select at least one item', 'Warning');
        return;
    }
    
    const tbody = document.getElementById('itemTableBody');
    if (!tbody) return;
    
    if (currentItems.length === 0) {
        tbody.innerHTML = '';
    }
    
    let addedCount = 0;
    let duplicateCount = 0;
    
    selectedItemPOPR.forEach(rowId => {
        const item = itemPOPRData.find(i => i._rowId === rowId);
        if (item) {
            const isDuplicate = currentItems.some(existingItem => existingItem.ItemCode === item.ItemCode);
            
            if (isDuplicate) {
                duplicateCount++;
                return;
            }
            
            currentItems.push({
                ItemCode: item.ItemCode,
                ItemName: item.ItemName,
                Brand: item.Brand,
                QtyTotal: item.Outstanding || 0,
                OutReceive: item.Outstanding || 0,
                UnitContent: item.UnitPO || '',
                LineRemark: item.ItemRemarks || '',
                LineUIDPO: item.LineUIDPO || '',
                Price: item.Price || 0,
                Cur: item.Cur || '',
                DocPurchase: item.DocPurchase || ''
            });
            
            const tr = document.createElement('tr');
            tr.className = 'hover:bg-blue-50 transition-colors group cursor-pointer';
            tr.dataset.itemCode = item.ItemCode || '';
            
            tr.addEventListener('dblclick', function(e) {
                if (e.target.tagName === 'INPUT' || e.target.tagName === 'BUTTON' || e.target.closest('button')) {
                    return;
                }
                const index = Array.from(tbody.children).indexOf(tr);
                openItemEditModal(index);
            });
            
            tr.innerHTML = `
                <td class="px-3 py-2.5 text-center border-r border-gray-200">
                    <button type="button" class="p-1.5 rounded-md hover:bg-blue-100 text-blue-600 transition-all duration-200" onclick="event.stopPropagation(); openItemPOPRLookup()" title="Add Item">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    </button>
                </td>
                <td class="px-3 py-2.5 text-center border-r border-gray-200">
                    <button type="button" class="delete-btn p-1.5 rounded-md hover:bg-red-100 text-red-600 transition-all duration-200" onclick="event.stopPropagation(); deleteRow(this)" title="Delete item">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    </button>
                </td>
                <td class="px-3 py-2.5 border-r border-gray-200">
                    <span class="text-xs text-gray-700">${item.DocPurchase || ''}</span>
                </td>
                <td class="px-3 py-2.5 border-r border-gray-200">
                    <span class="text-xs text-blue-600 font-medium">${item.ItemCode || ''}</span>
                </td>
                <td class="px-3 py-2.5 border-r border-gray-200">
                    <span class="text-xs text-gray-700">${item.ItemName || ''}</span>
                </td>
                <td class="px-3 py-2.5 text-center border-r border-gray-200">
                    <span class="text-xs text-gray-600">${item.Brand || ''}</span>
                </td>
                <td class="px-3 py-2.5 text-center border-r border-gray-200">
                    <input type="number" class="w-20 px-2 py-1 border border-gray-300 rounded text-right text-xs qty-receive" value="${parseFloat(item.Outstanding || 0).toFixed(2)}" step="0.01" min="0" onclick="event.stopPropagation()" onchange="updateItemQty(${currentItems.length - 1}, this.value)" title="Received Quantity">
                </td>
                <td class="px-3 py-2.5 text-center border-r border-gray-200">
                    <span class="text-xs text-orange-600 font-medium">${parseFloat(item.Outstanding || 0).toFixed(2)}</span>
                </td>
                <td class="px-3 py-2.5 text-center border-r border-gray-200">
                    <span class="text-xs text-gray-700">${item.UnitPO || ''}</span>
                </td>
                <td class="px-3 py-2.5">
                    <input type="text" class="w-full px-2 py-1 border border-gray-300 rounded text-xs item-remark" value="${item.ItemRemarks || ''}" placeholder="Item Remark" onclick="event.stopPropagation()" onchange="updateItemRemark(${currentItems.length - 1}, this.value)">
                </td>
            `;
            
            tbody.appendChild(tr);
            addedCount++;
        }
    });
    
    closeItemPOPRLookup();
    
    if (addedCount === 0 && duplicateCount > 0) {
        customAlert('All selected items already exist in the table.', 'Warning');
    }
    
    markFormChanged();
}

/**
 * Sort Item POPR Table
 */
let itemPOPRSortState = { column: -1, ascending: true };

function sortItemPOPRTable(colIndex) {
    if (!itemPOPRData || itemPOPRData.length === 0) return;
    
    if (itemPOPRSortState.column === colIndex) {
        itemPOPRSortState.ascending = !itemPOPRSortState.ascending;
    } else {
        itemPOPRSortState.column = colIndex;
        itemPOPRSortState.ascending = true;
    }
    
    const columnMap = {
        1: 'ItemCode',
        2: 'ItemName',
        3: 'Brand',
        5: 'QtyPO',
        6: 'QtyReceived',
        7: 'Outstanding'
    };
    
    const sortKey = columnMap[colIndex];
    if (!sortKey) return;
    
    const isNumeric = [5, 6, 7].includes(colIndex);
    
    itemPOPRData.sort((a, b) => {
        let valA = a[sortKey];
        let valB = b[sortKey];
        
        if (isNumeric) {
            valA = parseFloat(valA) || 0;
            valB = parseFloat(valB) || 0;
        } else {
            valA = (valA || '').toString().toLowerCase();
            valB = (valB || '').toString().toLowerCase();
        }
        
        let comparison = 0;
        if (valA > valB) comparison = 1;
        if (valA < valB) comparison = -1;
        
        return itemPOPRSortState.ascending ? comparison : -comparison;
    });
    
    displayItemPOPRData(itemPOPRData);
}

/**
 * Export Item POPR to Excel
 */
function exportItemPOPRToExcel() {
    if (!itemPOPRData || itemPOPRData.length === 0) {
        customAlert('No data to export', 'Warning');
        return;
    }
    
    try {
        const headers = [
            'Item Code', 'Item Name', 'Brand', 'Add Specification',
            'Qty PO', 'Qty Received', 'Outstanding', 'Uom PO', 'Unit PO',
            'Vendor', 'Doc Purchase', 'Item Remarks', 'Line UIDPO', 'Currency', 'Price', 'Dept Id'
        ];
        
        let csvContent = headers.join('\t') + '\n';
        
        itemPOPRData.forEach(item => {
            const row = [
                item.ItemCode || '', item.ItemName || '', item.Brand || '', item.AddSpecification || '',
                parseFloat(item.QtyPO || 0).toFixed(2), parseFloat(item.QtyReceived || 0).toFixed(7),
                parseFloat(item.Outstanding || 0).toFixed(7), item.UomPO || '', item.UnitPO || '',
                item.Vendor || '', item.DocPurchase || '', item.ItemRemarks || '',
                item.LineUIDPO || '', item.Cur || '', parseFloat(item.Price || 0).toFixed(4), item.DeptId || ''
            ];
            
            const escapedRow = row.map(field => {
                const str = String(field);
                if (str.includes('\t') || str.includes('"') || str.includes('\n')) {
                    return '"' + str.replace(/"/g, '""') + '"';
                }
                return str;
            });
            
            csvContent += escapedRow.join('\t') + '\n';
        });
        
        const blob = new Blob([csvContent], { type: 'text/tab-separated-values;charset=utf-8;' });
        const link = document.createElement('a');
        
        if (link.download !== undefined) {
            const url = URL.createObjectURL(blob);
            const fileName = `Item_POPR_${new Date().toISOString().slice(0,10)}_${Date.now()}.xls`;
            
            link.setAttribute('href', url);
            link.setAttribute('download', fileName);
            link.style.visibility = 'hidden';
            document.body.appendChild(link);
            link.click();
            URL.revokeObjectURL(url);
            document.body.removeChild(link);
        }
    } catch (error) {
        console.error('Error exporting to Excel:', error);
        alert('Failed to export data');
    } finally {
        closeItemPOPRLookup();
    }
}

// Export to global scope
window.openItemPOPRLookup = openItemPOPRLookup;
window.closeItemPOPRLookup = closeItemPOPRLookup;
window.loadItemPOPRData = loadItemPOPRData;
window.displayItemPOPRData = displayItemPOPRData;
window.toggleItemPOPRSelection = toggleItemPOPRSelection;
window.filterItemPOPR = filterItemPOPR;
window.clearItemPOPRSearch = clearItemPOPRSearch;
window.toggleSelectAllItemPOPR = toggleSelectAllItemPOPR;
window.selectAllItemPOPR = selectAllItemPOPR;
window.unselectAllItemPOPR = unselectAllItemPOPR;
window.addSelectedItemPOPR = addSelectedItemPOPR;
window.sortItemPOPRTable = sortItemPOPRTable;
window.exportItemPOPRToExcel = exportItemPOPRToExcel;
