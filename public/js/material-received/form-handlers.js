/**
 * Material Received - Form Handlers Module
 * Open detail, save, cancel, back handlers and form operations
 */

/**
 * Open Detail View for Edit/Create
 */
async function openDetail(docNo = null) {
    console.log('📝 Opening detail for DocNo:', docNo);
    isEditMode = !!docNo;
    
    // Show detail section, hide list section
    const listSection = document.getElementById('listSection');
    const detailSection = document.getElementById('detailSection');
    
    if (listSection) listSection.style.display = 'none';
    if (detailSection) detailSection.style.display = 'block';
    
    // Reset form
    resetDetailForm();
    
    if (isEditMode) {
        // Load existing document
        await loadDocumentDetail(docNo);
    } else {
        // New document
        await initNewDocument();
    }
}

/**
 * Reset Detail Form
 */
function resetDetailForm() {
    const form = document.getElementById('detailForm');
    if (form) form.reset();
    
    currentItems = [];
    hasChanges = false;
    selectedDocType = null;
    
    // Clear item table
    const tbody = document.getElementById('itemTableBody');
    if (tbody) {
        tbody.innerHTML = '<tr><td colspan="11" class="px-4 py-8 text-center text-gray-400 text-xs">No items selected. Select items from Item PO/PR to begin.</td></tr>';
    }
    
    // Reset doc type button
    const docTypeBtn = document.getElementById('docTypeButtonText');
    if (docTypeBtn) docTypeBtn.textContent = 'Select Type';
}

/**
 * Initialize New Document
 */
async function initNewDocument() {
    // Set current date
    const dateInput = document.getElementById('docDateInput');
    if (dateInput) {
        dateInput.value = new Date().toISOString().split('T')[0];
    }
    
    // Load document series
    await loadDocumentSeries();
    
    // Load departments
    await loadDepartments();
}

/**
 * Load Document Detail for Editing
 */
async function loadDocumentDetail(docNo) {
    try {
        showLoadingOverlay('Loading document...');
        
        const response = await fetch(`${window.APP_ROUTES.materialReceivedShow.replace('__ID__', docNo)}`);
        
        if (!response.ok) {
            hideLoadingOverlay();
            await customAlert(`Failed to load document: Server returned ${response.status}`, 'Error');
            handleBack();
            return;
        }
        
        const data = await response.json();
        hideLoadingOverlay();
        
        if (data.success) {
            // The API returns data.document and data.items
            // We pass it to populateForm as header and items for consistency
            populateForm(data.document, data.items);
            originalData = { header: data.document, items: data.items };
        } else {
            await customAlert('Failed to load document: ' + (data.message || 'Unknown error'), 'Error');
            handleBack();
        }
    } catch (error) {
        hideLoadingOverlay();
        console.error('Error loading document:', error);
        await customAlert('Error loading document: ' + error.message, 'Error');
        handleBack();
    }
}

/**
 * Populate Form with Data
 */
function populateForm(header, items) {
    // Populate header fields
    if (header) {
        const docNoInput = document.getElementById('docNoInput');
        const docDateInput = document.getElementById('docDateInput');
        const refNumberInput = document.getElementById('refNumberInput');
        const supplierInput = document.getElementById('supplierInput');
        const remarkInput = document.getElementById('remarkInput');
        const toDeptSelect = document.getElementById('toDeptSelect');
        
        if (docNoInput) docNoInput.value = header.DocNo || '';
        if (docDateInput) docDateInput.value = header.TrxDate || header.DocDate || '';
        if (refNumberInput) refNumberInput.value = header.RefNumber || '';
        if (supplierInput) supplierInput.value = header.Supplier || '';
        if (remarkInput) remarkInput.value = header.Remark || '';
        if (toDeptSelect) toDeptSelect.value = header.DeptId || '';
        
        // Set document type
        if (header.DocType) {
            const docTypeBtn = document.getElementById('docTypeButtonText');
            if (docTypeBtn) docTypeBtn.textContent = header.DocType;
            selectedDocType = { series: header.Series, name: header.DocType };
        }
    }
    
    // Populate items
    if (items && items.length > 0) {
        populateItemsTable(items);
    }
}

/**
 * Populate Items Table
 */
function populateItemsTable(items) {
    const tbody = document.getElementById('itemTableBody');
    if (!tbody) return;
    
    tbody.innerHTML = '';
    currentItems = [];
    
    items.forEach((item, index) => {
        currentItems.push({
            ItemCode: item.ItemCode,
            ItemName: item.ItemName,
            Brand: item.Brand || '',
            QtyTotal: item.QtyTotal || 0,
            OutReceive: item.OutReceive || 0,
            UnitContent: item.UnitContent || '',
            LineRemark: item.LineRemark || '',
            LineUIDPO: item.LineUIDPO || '',
            Price: item.Price || 0,
            Cur: item.Cur || '',
            DocPurchase: item.DocPurchase || ''
        });
        
        const tr = document.createElement('tr');
        tr.className = 'hover:bg-blue-50 transition-colors group cursor-pointer';
        tr.dataset.itemCode = item.ItemCode || '';
        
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
                <input type="number" class="w-20 px-2 py-1 border border-gray-300 rounded text-right text-xs qty-receive" value="${parseFloat(item.QtyTotal || 0).toFixed(2)}" step="0.01" min="0" onclick="event.stopPropagation()" onchange="updateItemQty(${index}, this.value)" title="Received Quantity">
            </td>
            <td class="px-3 py-2.5 text-center border-r border-gray-200">
                <span class="text-xs text-orange-600 font-medium">${parseFloat(item.OutReceive || 0).toFixed(2)}</span>
            </td>
            <td class="px-3 py-2.5 text-center border-r border-gray-200">
                <span class="text-xs text-gray-700">${item.UnitContent || ''}</span>
            </td>
            <td class="px-3 py-2.5">
                <input type="text" class="w-full px-2 py-1 border border-gray-300 rounded text-xs item-remark" value="${item.LineRemark || ''}" placeholder="Item Remark" onclick="event.stopPropagation()" onchange="updateItemRemark(${index}, this.value)">
            </td>
        `;
        
        tbody.appendChild(tr);
    });
}

/**
 * Load Departments
 */
async function loadDepartments() {
    try {
        const response = await fetch(window.APP_ROUTES.materialReceivedDepartments);
        const data = await response.json();
        
        if (data.success && data.departments) {
            const select = document.getElementById('toDeptSelect');
            if (select) {
                select.innerHTML = '<option value="">Select Department</option>';
                data.departments.forEach(dept => {
                    const option = document.createElement('option');
                    option.value = dept.DeptId || dept.id;
                    option.textContent = dept.DeptName || dept.name;
                    select.appendChild(option);
                });
            }
        }
    } catch (error) {
        console.error('Error loading departments:', error);
    }
}

/**
 * Generate New Document Number
 */
async function generateNewDocNo() {
    if (!selectedDocType || !selectedDocType.series) {
        console.log('⚠️ No document type selected');
        return;
    }
    
    try {
        const response = await fetch(`${window.APP_ROUTES.materialReceivedGenerateDocNo}?series=${encodeURIComponent(selectedDocType.series)}`);
        const data = await response.json();
        
        if (data.success && data.docNo) {
            const docNoInput = document.getElementById('docNoInput');
            if (docNoInput) docNoInput.value = data.docNo;
            console.log('✅ Generated Doc No:', data.docNo);
        }
    } catch (error) {
        console.error('Error generating doc no:', error);
    }
}

/**
 * Handle Back Button
 */
function handleBack() {
    if (hasChanges) {
        showConfirmModal(
            'Unsaved Changes',
            'You have unsaved changes. Are you sure you want to go back?',
            () => {
                doBack();
            }
        );
    } else {
        doBack();
    }
}

function doBack() {
    const listSection = document.getElementById('listSection');
    const detailSection = document.getElementById('detailSection');
    
    if (listSection) listSection.style.display = 'block';
    if (detailSection) detailSection.style.display = 'none';
    
    hasChanges = false;
    isEditMode = false;
}

/**
 * Handle Save Button
 */
async function handleSave() {
    // Validate required fields
    const docNo = document.getElementById('docNoInput')?.value;
    const docDate = document.getElementById('docDateInput')?.value;
    const toDept = document.getElementById('toDeptSelect')?.value;
    
    if (!docNo) {
        await customAlert('Document number is required', 'Warning');
        return;
    }
    
    if (!docDate) {
        await customAlert('Document date is required', 'Warning');
        return;
    }
    
    if (!toDept) {
        await customAlert('Department is required', 'Warning');
        return;
    }
    
    if (currentItems.length === 0) {
        await customAlert('Please add at least one item', 'Warning');
        return;
    }
    
    // Confirm save
    showConfirmModal(
        'Save Document',
        'Are you sure you want to save this document?',
        () => {
            doSave();
        }
    );
}

async function doSave() {
    try {
        showLoadingOverlay('Saving document...');
        
        const payload = {
            doc_no: document.getElementById('docNoInput')?.value,
            doc_date: document.getElementById('docDateInput')?.value,
            ref_number: document.getElementById('refNumberInput')?.value,
            supplier: document.getElementById('supplierInput')?.value,
            remark: document.getElementById('remarkInput')?.value,
            dept_id: document.getElementById('toDeptSelect')?.value,
            doc_type: selectedDocType?.name || '',
            series: selectedDocType?.series || '',
            items: currentItems
        };
        
        const url = isEditMode 
            ? window.APP_ROUTES.materialReceivedUpdate 
            : window.APP_ROUTES.materialReceivedStore;
            
        const response = await fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify(payload)
        });
        
        hideLoadingOverlay();
        
        const data = await response.json();
        
        if (data.success) {
            await customAlert('Document saved successfully', 'Success');
            hasChanges = false;
            handleBack();
            // Reload list
            window.location.reload();
        } else {
            await customAlert('Failed to save: ' + (data.message || 'Unknown error'), 'Error');
        }
    } catch (error) {
        hideLoadingOverlay();
        console.error('Error saving document:', error);
        await customAlert('Error saving document: ' + error.message, 'Error');
    }
}

/**
 * Handle Cancel Button
 */
function handleCancel() {
    if (hasChanges) {
        showConfirmModal(
            'Discard Changes',
            'Are you sure you want to discard your changes?',
            () => {
                hasChanges = false;
                handleBack();
            }
        );
    } else {
        handleBack();
    }
}

/**
 * Auto-generate RefNumber with format: NNNN/DEPT/MONTH/YEAR
 */
async function generateRefNumber() {
    const deptId = document.getElementById('toDeptSelect')?.value;
    const trxDate = document.getElementById('docDateInput')?.value;
    
    if (!deptId || !trxDate) {
        console.log('⚠️ Cannot generate RefNumber: Department or date missing');
        return;
    }
    
    try {
        const response = await fetch(window.APP_ROUTES.materialReceivedGetNextRefNumber, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({
                dept_id: deptId,
                trx_date: trxDate
            })
        });
        
        const data = await response.json();
        
        if (data.success) {
            document.getElementById('refNumberInput').value = data.refNumber;
            console.log('✅ RefNumber generated:', data.refNumber, data.components);
        } else {
            console.error('❌ Failed to generate RefNumber:', data.message);
            await customAlert('Failed to generate Ref Number: ' + data.message, 'Error');
        }
    } catch (error) {
        console.error('❌ Error generating RefNumber:', error);
        await customAlert('Error generating Ref Number', 'Error');
    }
}

// Export to global scope
window.MaterialReceived = window.MaterialReceived || {};
window.MaterialReceived.FormHandlers = {
    openDetail,
    resetDetailForm,
    initNewDocument,
    loadDocumentDetail,
    populateForm,
    populateItemsTable,
    loadDepartments,
    generateNewDocNo,
    generateRefNumber,
    handleBack,
    handleSave,
    handleCancel
};

// Direct exports for backward compatibility
window.openDetail = openDetail;
window.populateForm = populateForm;
window.populateItemsTable = populateItemsTable;
window.loadDepartments = loadDepartments;
window.generateNewDocNo = generateNewDocNo;
window.generateRefNumber = generateRefNumber;
window.handleBack = handleBack;
window.handleSave = handleSave;
window.handleCancel = handleCancel;
