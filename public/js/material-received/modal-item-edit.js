/**
 * Material Received - Item Edit Modal Module
 * Edit item details within the form
 */

let editingItemIndex = -1;

/**
 * Open Item Edit Modal
 */
function openItemEditModal(index) {
    editingItemIndex = index;
    const item = currentItems[index];
    
    if (!item) {
        console.error('Item not found at index:', index);
        return;
    }
    
    // Populate modal fields
    document.getElementById('editItemCode').textContent = item.ItemCode || '';
    document.getElementById('editItemName').textContent = item.ItemName || '';
    document.getElementById('editItemBrand').textContent = item.Brand || '';
    document.getElementById('editItemQty').value = item.QtyTotal || 0;
    document.getElementById('editItemUnit').textContent = item.UnitContent || '';
    document.getElementById('editItemRemark').value = item.LineRemark || '';
    
    // Show modal
    document.getElementById('itemEditModal').style.display = 'flex';
}

/**
 * Save Item Edit Changes
 */
function saveItemEditChanges() {
    if (editingItemIndex < 0 || editingItemIndex >= currentItems.length) {
        console.error('Invalid editing index:', editingItemIndex);
        return;
    }
    
    const qty = parseFloat(document.getElementById('editItemQty').value) || 0;
    const remark = document.getElementById('editItemRemark').value || '';
    
    // Update currentItems array
    currentItems[editingItemIndex].QtyTotal = qty;
    currentItems[editingItemIndex].LineRemark = remark;
    
    // Update table row
    const tbody = document.getElementById('itemTableBody');
    if (tbody) {
        const row = tbody.children[editingItemIndex];
        if (row) {
            const qtyInput = row.querySelector('.qty-receive');
            const remarkInput = row.querySelector('.item-remark');
            
            if (qtyInput) qtyInput.value = qty.toFixed(2);
            if (remarkInput) remarkInput.value = remark;
        }
    }
    
    closeItemEditModal();
    markFormChanged();
    showNotification('Item updated successfully', 'success');
}

/**
 * Close Item Edit Modal
 */
function closeItemEditModal() {
    document.getElementById('itemEditModal').style.display = 'none';
    editingItemIndex = -1;
}

/**
 * Save Detail Changes (alias for compatibility)
 */
function saveDetailChanges() {
    saveItemEditChanges();
}

// Export to global scope
window.openItemEditModal = openItemEditModal;
window.saveItemEditChanges = saveItemEditChanges;
window.closeItemEditModal = closeItemEditModal;
window.saveDetailChanges = saveDetailChanges;
