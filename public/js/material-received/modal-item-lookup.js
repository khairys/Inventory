/**
 * Material Received - Item Lookup Modal Module
 * Item search and selection for reference number
 */

/**
 * Open Item Lookup Modal
 */
function openItemLookupModal() {
    document.getElementById('itemLookupModal').style.display = 'flex';
    document.getElementById('itemLookupSearch').value = '';
    selectedItems = [];
    updateItemCounter();
    searchItemsLookup();
}

/**
 * Search Items Lookup
 */
async function searchItemsLookup() {
    const searchText = document.getElementById('itemLookupSearch').value.trim();
    const tbody = document.getElementById('itemLookupBody');
    
    tbody.innerHTML = '<tr><td colspan="3" class="px-4 py-8 text-center"><div class="flex flex-col items-center gap-3"><svg class="w-8 h-8 text-gray-300 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg><span class="text-gray-400 text-sm">Loading items...</span></div></td></tr>';
    
    try {
        const searchParam = searchText || '%';
        console.log('Searching items with keyword:', searchParam);
        
        const response = await fetch(`${window.APP_ROUTES.materialReceivedSearchItems}?search=${encodeURIComponent(searchParam)}`);
        const data = await response.json();
        
        console.log('API Response:', data);
        
        if (data.success && data.items && data.items.length > 0) {
            tbody.innerHTML = '';
            data.items.forEach((item, index) => {
                const row = document.createElement('tr');
                row.className = 'hover:bg-blue-50 transition-colors cursor-pointer';
                row.innerHTML = `
                    <td class="px-2 py-2 text-center">
                        <input type="checkbox" 
                            class="w-3.5 h-3.5 text-blue-600 border-gray-300 rounded focus:ring-blue-500 cursor-pointer"
                            onchange="toggleItemSelection('${item.ItemCode || ''}', '${(item.ItemName || '').replace(/'/g, "\\'")}', this.checked)"
                            id="item_${index}">
                    </td>
                    <td class="px-2 py-2 text-gray-700">${item.ItemCode || ''}</td>
                    <td class="px-2 py-2 text-gray-600">${item.ItemName || ''}</td>
                `;
                tbody.appendChild(row);
            });
            
            updateItemCounter();
        } else {
            tbody.innerHTML = `
                <tr>
                    <td colspan="3" class="px-4 py-12 text-center">
                        <div class="flex flex-col items-center gap-3">
                            <svg class="w-16 h-16 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                            </svg>
                            <div class="text-center">
                                <p class="text-gray-500 font-medium mb-1">No items found</p>
                                <p class="text-gray-400 text-sm">Try searching with different keywords or use '%' to show all items</p>
                            </div>
                        </div>
                    </td>
                </tr>
            `;
        }
    } catch (error) {
        console.error('Error searching items:', error);
        tbody.innerHTML = `
            <tr>
                <td colspan="3" class="px-4 py-12 text-center">
                    <div class="flex flex-col items-center gap-3">
                        <svg class="w-16 h-16 text-red-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <div class="text-center">
                            <p class="text-red-500 font-medium mb-1">Error loading items</p>
                            <p class="text-gray-400 text-sm">${error.message || 'Please try again'}</p>
                        </div>
                    </div>
                </td>
            </tr>
        `;
    }
}

/**
 * Clear Item Lookup Search
 */
function clearItemLookupSearch() {
    document.getElementById('itemLookupSearch').value = '';
    searchItemsLookup();
}

/**
 * Toggle Item Selection
 */
function toggleItemSelection(itemCode, itemName, isChecked) {
    if (isChecked) {
        if (!selectedItems.find(item => item.code === itemCode)) {
            selectedItems.push({ code: itemCode, name: itemName });
        }
    } else {
        selectedItems = selectedItems.filter(item => item.code !== itemCode);
    }
    updateItemCounter();
}

/**
 * Choice All Items
 */
function choiceAllItems() {
    const checkboxes = document.querySelectorAll('#itemLookupBody input[type="checkbox"]');
    const allChecked = Array.from(checkboxes).every(cb => cb.checked);
    
    checkboxes.forEach(cb => {
        cb.checked = !allChecked;
        cb.dispatchEvent(new Event('change'));
    });
}

/**
 * Update Item Counter
 */
function updateItemCounter() {
    const counter = document.getElementById('itemLookupCounter');
    counter.textContent = selectedItems.length;
}

/**
 * Confirm Item Selection
 */
function confirmItemSelection() {
    if (selectedItems.length === 0) {
        alert('Please select at least one item');
        return;
    }
    
    const refNo = selectedItems.map(item => item.code).join(', ');
    document.getElementById('refNumberInput').value = refNo;
    
    closeItemLookupModal();
    markFormChanged();
}

/**
 * Close Item Lookup Modal
 */
function closeItemLookupModal() {
    document.getElementById('itemLookupModal').style.display = 'none';
    selectedItems = [];
}

/**
 * Export Items to Excel
 */
function exportItemsToExcel() {
    alert('Excel export feature - Coming soon');
}

/**
 * Show Attachments
 */
function showAttachments() {
    alert('Attachment viewer - Coming soon');
}

// Export to global scope
window.openItemLookupModal = openItemLookupModal;
window.searchItemsLookup = searchItemsLookup;
window.clearItemLookupSearch = clearItemLookupSearch;
window.toggleItemSelection = toggleItemSelection;
window.choiceAllItems = choiceAllItems;
window.updateItemCounter = updateItemCounter;
window.confirmItemSelection = confirmItemSelection;
window.closeItemLookupModal = closeItemLookupModal;
window.exportItemsToExcel = exportItemsToExcel;
window.showAttachments = showAttachments;
