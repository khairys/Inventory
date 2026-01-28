/**
 * Material Received - Supplier Modal Module
 * Supplier lookup and selection
 */

/**
 * Open Supplier Modal
 */
function openSupplierModal() {
    document.getElementById('supplierModal').style.display = 'flex';
    document.getElementById('supplierSearch').value = '';
    document.getElementById('supplierSearch').focus();
}

/**
 * Search Suppliers
 */
async function searchSuppliers() {
    const searchText = document.getElementById('supplierSearch').value;
    const tbody = document.getElementById('supplierModalBody');
    
    tbody.innerHTML = '<tr><td colspan="3" class="px-4 py-4 text-center text-gray-400">Loading...</td></tr>';
    
    try {
        const response = await fetch(`${window.APP_ROUTES.materialReceivedSuppliers}?search=${encodeURIComponent(searchText)}`);
        const data = await response.json();
        
        if (data.success && data.data.length > 0) {
            tbody.innerHTML = '';
            data.data.forEach(supplier => {
                const row = document.createElement('tr');
                row.className = 'hover:bg-blue-50 cursor-pointer';
                row.onclick = () => selectSupplier(supplier);
                row.innerHTML = `
                    <td class="px-4 py-2">${supplier.BP_Code || ''}</td>
                    <td class="px-4 py-2">${supplier.Name || ''}</td>
                    <td class="px-4 py-2">${supplier.Address || ''}</td>
                `;
                tbody.appendChild(row);
            });
        } else {
            tbody.innerHTML = '<tr><td colspan="3" class="px-4 py-8 text-center text-gray-400">No suppliers found</td></tr>';
        }
    } catch (error) {
        console.error('Error searching suppliers:', error);
        tbody.innerHTML = '<tr><td colspan="3" class="px-4 py-8 text-center text-red-500">Error loading suppliers</td></tr>';
    }
}

/**
 * Select Supplier
 */
function selectSupplier(supplier) {
    document.getElementById('supplierInput').value = supplier.Name || '';
    closeSupplierModal();
    markFormChanged();
}

/**
 * Close Supplier Modal
 */
function closeSupplierModal() {
    document.getElementById('supplierModal').style.display = 'none';
}

// Export to global scope
window.openSupplierModal = openSupplierModal;
window.searchSuppliers = searchSuppliers;
window.selectSupplier = selectSupplier;
window.closeSupplierModal = closeSupplierModal;
