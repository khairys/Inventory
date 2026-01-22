/**
 * Material Issued - Form Handler untuk Create & Edit Page
 * Menangani form create.blade.php dan edit.blade.php
 */

let formHasChanges = false;
let selectedItems = []; // Store selected items from table

/**
 * Initialize Form Page (Create/Edit)
 */
document.addEventListener('DOMContentLoaded', function() {
    if (!window.PAGE_MODE || (window.PAGE_MODE !== 'create' && window.PAGE_MODE !== 'edit')) {
        return; // Hanya jalankan di halaman create/edit
    }
    
    console.log('Form Handler initialized - Mode:', window.PAGE_MODE);
    
    // Initialize departments
    loadDepartments();
    
    // Initialize form based on mode
    if (window.PAGE_MODE === 'create') {
        initializeCreateForm();
    } else if (window.PAGE_MODE === 'edit') {
        initializeEditForm();
    }
    
    // Load document types
    loadDocumentTypes();
    
    // Initialize event handlers
    initializeEventHandlers();
});

/**
 * Initialize Create Form
 */
function initializeCreateForm() {
    console.log('Initializing Create Form');
    
    // Set default department from user session
    const fromDeptSelect = document.getElementById('fromDeptSelect');
    if (fromDeptSelect && window.APP_USER.deptId) {
        fromDeptSelect.value = window.APP_USER.deptId;
    }
    
    // Set default date to today
    const docDateInput = document.getElementById('docDateInput');
    if (docDateInput) {
        docDateInput.value = new Date().toISOString().split('T')[0];
    }
    
    // Generate doc number on doc type change
    const docTypeSelect = document.getElementById('docTypeSelect');
    if (docTypeSelect) {
        docTypeSelect.addEventListener('change', function() {
            if (this.value) {
                generateDocumentNumber(this.value);
            }
        });
    }
}

/**
 * Initialize Edit Form
 */
function initializeEditForm() {
    console.log('Initializing Edit Form with data:', window.DOCUMENT_DATA);
    
    if (!window.DOCUMENT_DATA) {
        console.error('DOCUMENT_DATA not found');
        return;
    }
    
    const data = window.DOCUMENT_DATA;
    
    // Populate basic fields with null checks
    const docNoInput = document.getElementById('docNoInput');
    const docDateInput = document.getElementById('docDateInput');
    const refNoInput = document.getElementById('refNoInput');
    const remarksInput = document.getElementById('remarksInput');
    const vehicleInput = document.getElementById('vehicleInput');
    
    if (docNoInput) docNoInput.value = data.docNo || '';
    if (docDateInput) docDateInput.value = data.docDate ? data.docDate.split(' ')[0] : '';
    if (refNoInput) refNoInput.value = data.refNo || '';
    if (remarksInput) remarksInput.value = data.remarks || '';
    if (vehicleInput) vehicleInput.value = data.vehicle || '';
    
    // Set status badge
    updateStatusBadge(data.dataStatus || 'Open Data');
    
    // Set doc type
    const docTypeSelect = document.getElementById('docTypeSelect');
    if (docTypeSelect && data.docType) {
        docTypeSelect.value = data.docType;
        docTypeSelect.disabled = true; // Disable doc type change on edit
    }
    
    // Load detail items
    loadDetailItems(window.TRX_UID);
}

/**
 * Load Departments
 */
function loadDepartments() {
    fetch('/material/issued/departments', {
        method: 'GET',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        }
    })
    .then(response => response.json())
    .then(result => {
        if (result.success) {
            populateDepartmentSelects(result.departments);
        }
    })
    .catch(error => console.error('Error loading departments:', error));
}

/**
 * Populate Department Select Elements
 */
function populateDepartmentSelects(departments) {
    const fromDeptSelect = document.getElementById('fromDeptSelect');
    const toDeptSelect = document.getElementById('toDeptSelect');
    
    if (!fromDeptSelect || !toDeptSelect) {
        console.error('Department select elements not found');
        return;
    }
    
    // Populate From Dept (only for create mode)
    if (window.PAGE_MODE === 'create') {
        fromDeptSelect.innerHTML = '<option value="">- Select Department -</option>';
        departments.forEach(dept => {
            const option = document.createElement('option');
            option.value = dept.Id;
            option.textContent = dept.Department;
            fromDeptSelect.appendChild(option);
        });
        
        // Set default from user session
        if (window.APP_USER.deptId) {
            fromDeptSelect.value = window.APP_USER.deptId;
        }
    } else if (window.PAGE_MODE === 'edit' && window.DOCUMENT_DATA) {
        // For edit mode, just show current From Dept (disabled)
        fromDeptSelect.innerHTML = '';
        const option = document.createElement('option');
        option.value = window.DOCUMENT_DATA.fromDept || '';
        option.textContent = window.DOCUMENT_DATA.fromDeptName || 'N/A';
        option.selected = true;
        fromDeptSelect.appendChild(option);
    }
    
    // Populate To Dept (editable in both modes)
    toDeptSelect.innerHTML = '<option value="">- Select Department -</option>';
    departments.forEach(dept => {
        const option = document.createElement('option');
        option.value = dept.Id;
        option.textContent = dept.Department;
        toDeptSelect.appendChild(option);
    });
    
    // Set To Dept value in edit mode
    if (window.PAGE_MODE === 'edit' && window.DOCUMENT_DATA && window.DOCUMENT_DATA.toDept) {
        toDeptSelect.value = window.DOCUMENT_DATA.toDept;
    }
}

/**
 * Load Document Types
 */
function loadDocumentTypes() {
    const docTypeSelect = document.getElementById('docTypeSelect');
    if (!docTypeSelect) return;
    
    const documentTypes = [
        { code: 'MEI', name: '📦 Penyerahan Barang Ke Gudang Lain (MEI)', series: 235 },
        { code: 'SKI-SKC', name: '🚛 Pengiriman Antar Plant (SKI-SKC)', series: 242 },
        { code: 'MEI-PROSES', name: '🏭 Pengeluaran Barang Untuk Proses', series: 243 },
        { code: 'MEI-ADJ', name: '⚙️ Adjustment RM Stock OUT (MEI)', series: 244 },
        { code: 'NON-PO', name: '📋 Pengeluaran Barang Non Pembelian', series: 247 },
        { code: 'WIP-FG', name: '✅ Penyerahan Hasil Produksi (WIP/FG)', series: 273 },
        { code: 'RTR', name: '🔄 Pengeluaran Barang (Retur/Dll)', series: 275 }
    ];
    
    docTypeSelect.innerHTML = '<option value="">- Select Document Type -</option>';
    documentTypes.forEach(type => {
        const option = document.createElement('option');
        option.value = type.code;
        option.textContent = type.name;
        option.dataset.series = type.series;
        docTypeSelect.appendChild(option);
    });
}

/**
 * Generate Document Number
 */
function generateDocumentNumber(docType) {
    const docDateInput = document.getElementById('docDateInput');
    const docDate = docDateInput ? docDateInput.value : new Date().toISOString().split('T')[0];
    
    fetch('/material/issued/generate-docno', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({
            type: docType,
            date: docDate
        })
    })
    .then(response => response.json())
    .then(result => {
        if (result.success) {
            document.getElementById('docNoInput').value = result.docNo;
        } else {
            showAlert('error', 'Failed to generate document number: ' + result.message);
        }
    })
    .catch(error => {
        console.error('Error generating doc number:', error);
        showAlert('error', 'Error generating document number');
    });
}

/**
 * Load Detail Items (Edit Mode)
 */
function loadDetailItems(trxUid) {
    if (!trxUid) return;
    
    fetch(`/material/issued/detail-items/${trxUid}`, {
        method: 'GET',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        }
    })
    .then(response => response.json())
    .then(result => {
        if (result.success && result.items) {
            selectedItems = result.items;
            renderItemsTable();
        }
    })
    .catch(error => console.error('Error loading detail items:', error));
}

/**
 * Render Items Table
 */
function renderItemsTable() {
    const tbody = document.getElementById('itemTableBody');
    if (!tbody) {
        console.error('itemTableBody element not found!');
        return;
    }
    
    tbody.innerHTML = '';
    
    if (selectedItems.length === 0) {
        tbody.innerHTML = '<tr><td colspan="8" class="px-4 py-8 text-center text-gray-400 text-xs">No items added yet</td></tr>';
        return;
    }
    
    selectedItems.forEach((item, index) => {
        const row = document.createElement('tr');
        row.className = 'hover:bg-gray-50 transition-colors';
        row.innerHTML = `
            <td class="px-3 py-2 text-center border-r border-gray-200">
                <button onclick="removeItem(${index})" class="text-red-600 hover:text-red-800 transition-colors" title="Remove item">
                    <svg class="w-4 h-4 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                </button>
            </td>
            <td class="px-3 py-2 text-xs text-gray-700 border-r border-gray-200">${item.JobOrder || item.JO_No || '-'}</td>
            <td class="px-3 py-2 text-xs text-gray-900 font-medium border-r border-gray-200">${item.ItemCode || ''}</td>
            <td class="px-3 py-2 text-xs text-gray-700 border-r border-gray-200" style="max-width: 250px; overflow: hidden; text-overflow: ellipsis;" title="${item.ItemName || ''}">${item.ItemName || ''}</td>
            <td class="px-3 py-2 text-xs text-gray-700 border-r border-gray-200">${item.Brand || '-'}</td>
            <td class="px-3 py-2 text-xs text-right font-medium text-gray-900 border-r border-gray-200">${parseFloat(item.QtyOut || 0).toFixed(2)}</td>
            <td class="px-3 py-2 text-xs text-center text-gray-700 border-r border-gray-200">${item.UnitContent || ''}</td>
            <td class="px-3 py-2 text-xs text-gray-700">
                <input type="text" value="${item.LineRemark || ''}" 
                       onchange="updateItemRemark(${index}, this.value)"
                       class="w-full px-2 py-1 border border-gray-300 rounded text-xs focus:ring-1 focus:ring-blue-500 focus:border-blue-500"
                       placeholder="Line remark...">
            </td>
        `;
        tbody.appendChild(row);
    });
}

/**
 * Remove Item from Table
 */
function removeItem(index) {
    if (confirm('Remove this item from the list?')) {
        selectedItems.splice(index, 1);
        renderItemsTable();
        markFormChanged();
    }
}

/**
 * Update Item Remark
 */
function updateItemRemark(index, value) {
    if (selectedItems[index]) {
        selectedItems[index].LineRemark = value;
        markFormChanged();
    }
}

/**
 * Mark Form as Changed
 */
function markFormChanged() {
    formHasChanges = true;
}

/**
 * Handle Back Button
 */
function handleBack() {
    if (formHasChanges) {
        if (confirm('You have unsaved changes. Are you sure you want to leave?')) {
            window.location.href = window.APP_ROUTES.materialIssuedIndex;
        }
    } else {
        window.location.href = window.APP_ROUTES.materialIssuedIndex;
    }
}

/**
 * Handle Cancel
 */
function handleCancel() {
    if (formHasChanges) {
        if (confirm('Discard changes?')) {
            window.location.href = window.APP_ROUTES.materialIssuedIndex;
        }
    } else {
        window.location.href = window.APP_ROUTES.materialIssuedIndex;
    }
}

/**
 * Handle Save
 */
function handleSave() {
    // Validate form
    if (!validateForm()) {
        return;
    }
    
    // Prepare data
    const formData = collectFormData();
    
    // Send to backend
    const url = window.PAGE_MODE === 'create' 
        ? '/material/issued/store' 
        : `/material/issued/update/${window.TRX_UID}`;
    
    const method = window.PAGE_MODE === 'create' ? 'POST' : 'PUT';
    
    fetch(url, {
        method: method,
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify(formData)
    })
    .then(response => response.json())
    .then(result => {
        if (result.success) {
            showAlert('success', 'Document saved successfully', () => {
                window.location.href = window.APP_ROUTES.materialIssuedIndex;
            });
        } else {
            showAlert('error', result.message || 'Failed to save document');
        }
    })
    .catch(error => {
        console.error('Error saving document:', error);
        showAlert('error', 'Error saving document');
    });
}

/**
 * Validate Form
 */
function validateForm() {
    const docType = document.getElementById('docTypeSelect')?.value;
    const docNo = document.getElementById('docNoInput')?.value;
    const docDate = document.getElementById('docDateInput')?.value;
    const fromDept = document.getElementById('fromDeptSelect')?.value;
    
    if (!docType) {
        showAlert('error', 'Please select Document Type');
        return false;
    }
    
    if (!docNo) {
        showAlert('error', 'Document Number is required');
        return false;
    }
    
    if (!docDate) {
        showAlert('error', 'Document Date is required');
        return false;
    }
    
    if (!fromDept) {
        showAlert('error', 'From Department is required');
        return false;
    }
    
    if (selectedItems.length === 0) {
        showAlert('error', 'Please add at least one item');
        return false;
    }
    
    return true;
}

/**
 * Collect Form Data
 */
function collectFormData() {
    return {
        doc_type: document.getElementById('docTypeSelect')?.value,
        doc_no: document.getElementById('docNoInput')?.value,
        doc_date: document.getElementById('docDateInput')?.value,
        from_dept: document.getElementById('fromDeptSelect')?.value,
        to_dept: document.getElementById('toDeptSelect')?.value,
        ship_to: document.getElementById('shipToInput')?.value,
        vehicle: document.getElementById('vehicleInput')?.value,
        driver: document.getElementById('driverInput')?.value,
        ref_no: document.getElementById('refNoInput')?.value,
        remarks: document.getElementById('remarksInput')?.value,
        items: selectedItems
    };
}

/**
 * Update Status Badge
 */
function updateStatusBadge(status) {
    const badge = document.getElementById('statusBadge');
    if (badge) {
        badge.textContent = 'Status: ' + status;
        
        // Update color based on status
        badge.className = 'inline-block px-2.5 py-1 rounded text-xs font-semibold';
        
        if (status === 'Open Data') {
            badge.className += ' bg-emerald-100 text-emerald-700 border border-emerald-300';
        } else if (status === 'Closed') {
            badge.className += ' bg-gray-100 text-gray-700 border border-gray-300';
        } else {
            badge.className += ' bg-blue-100 text-blue-700 border border-blue-300';
        }
    }
}

/**
 * Show Alert
 */
function showAlert(type, message, callback = null) {
    const alertModal = document.getElementById('alertModal');
    const alertTitle = document.getElementById('alertTitle');
    const alertMessage = document.getElementById('alertMessage');
    const alertIcon = document.getElementById('alertIcon');
    
    if (!alertModal) {
        alert(message);
        if (callback) callback();
        return;
    }
    
    // Set icon based on type
    if (type === 'success') {
        alertIcon.innerHTML = '<i class="fas fa-check-circle text-4xl text-green-500"></i>';
        alertTitle.textContent = 'Success';
    } else if (type === 'error') {
        alertIcon.innerHTML = '<i class="fas fa-exclamation-circle text-4xl text-red-500"></i>';
        alertTitle.textContent = 'Error';
    } else {
        alertIcon.innerHTML = '<i class="fas fa-info-circle text-4xl text-blue-500"></i>';
        alertTitle.textContent = 'Information';
    }
    
    alertMessage.textContent = message;
    alertModal.style.display = 'flex';
    
    // Store callback
    window.alertCallback = callback;
}

/**
 * Close Alert
 */
function closeAlert() {
    const alertModal = document.getElementById('alertModal');
    if (alertModal) {
        alertModal.style.display = 'none';
    }
    
    if (window.alertCallback) {
        window.alertCallback();
        window.alertCallback = null;
    }
}

/**
 * Initialize Event Handlers
 */
function initializeEventHandlers() {
    // Monitor form changes
    const formInputs = document.querySelectorAll('input, select, textarea');
    formInputs.forEach(input => {
        input.addEventListener('change', markFormChanged);
    });
    
    // Warn on page unload
    window.addEventListener('beforeunload', (e) => {
        if (formHasChanges) {
            e.preventDefault();
            e.returnValue = '';
        }
    });
}

// Export functions to window scope
window.removeItem = removeItem;
window.updateItemRemark = updateItemRemark;
window.handleBack = handleBack;
window.handleSave = handleSave;
window.handleCancel = handleCancel;
window.openStockRMLookup = openStockRMLookup;
window.openVehicleLookup = openVehicleLookup;
window.openDriverLookup = openDriverLookup;
window.openCustomerLookup = openCustomerLookup;
window.closeAlert = closeAlert;
