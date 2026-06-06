// Material Issued Management

let alertCallback = null;

let selectedRowTrxUid = null;
let selectedRowDocNo = null;
let selectedRowStatus = null;
let currentDocStatus = 1;
let currentTRX_UID = null;

function isLockedAfterPrint(status) {
    // Handle numeric status: 2 = Printed, 3 = Verified/Approved → both are locked
    const numericStatus = parseInt(status, 10);
    if (!isNaN(numericStatus)) {
        return numericStatus >= 2;
    }
    // Handle string status
    const normalized = (status ?? '').toString().toLowerCase();
    return normalized.includes('printed') ||
        normalized.includes('verified') ||
        normalized.includes('approved') ||
        normalized.includes('locked');
}


// Set field disabled state
function setFieldDisabled(fieldId, disabled) {
    const field = document.getElementById(fieldId);
    if (!field) return;
    
    field.disabled = disabled;
    
    if (disabled) {
        field.classList.remove('bg-white');
        field.classList.add('bg-gray-100', 'cursor-not-allowed');
        field.style.backgroundColor = '#f3f4f6';
        field.style.cursor = 'not-allowed';
    } else {
        field.classList.remove('bg-gray-100', 'cursor-not-allowed');
        field.classList.add('bg-white');
        field.style.backgroundColor = '#ffffff';
        field.style.cursor = field.tagName === 'SELECT' ? 'pointer' : 'text';
    }
}

// Daftar tipe dokumen pengeluaran
const documentTypes = [
    {
        id: 'MEI',
        name: 'Penyerahan Barang Ke Gudang Lain (MEI)',
        code: 'MEI',
        series: 235,
        icon: '🏢'
    },
    {
        id: 'SKI-SKC',
        name: 'Pengiriman Antar Plant (SKI-SKC)',
        code: 'SKI-SKC',
        series: 242,
        icon: '🚚'
    },
    {
        id: 'MEI-PROSES',
        name: 'Pengeluaran Barang Untuk Proses (MEI)',
        code: 'MEI-PROSES',
        series: 243,
        icon: '⚙️'
    },
    {
        id: 'MEI-ADJ',
        name: 'Adjustment RM Stock OUT (MEI)',
        code: 'MEI-ADJ',
        series: 244,
        icon: '📊'
    },
    {
        id: 'NONPEMBELIAN',
        name: 'Pengeluaran Barang Non Pembelian',
        code: 'NON-PO',
        series: 247,
        icon: '📦'
    },
    {
        id: 'WIPFG',
        name: 'Penyerahan Hasil Produksi (WIP/FG)',
        code: 'WIP-FG',
        series: 273,
        icon: '🏭'
    },
    {
        id: 'RETUR',
        name: 'Pengeluaran Barang (Retur/Dll)',
        code: 'RTR',
        series: 275,
        icon: '↩️'
    }
];

// Toggle dropdown tipe dokumen
function toggleDocTypeDropdown(event) {
    if (event) {
        event.stopPropagation();
    }
    
    const dropdownMobile = document.getElementById('docTypeDropdown');
    const dropdownDesktop = document.getElementById('docTypeDropdownDesktop');
    
    const isMobile = window.innerWidth < 768;
    const dropdown = isMobile ? dropdownMobile : dropdownDesktop;
    
    if (!dropdown) {
        console.error('Dropdown element not found');
        return;
    }
    
    if (dropdown.classList.contains('hidden')) {
        const dropdownHTML = `
            <div style="padding: 10px 14px; background: linear-gradient(to right, #1e40af, #2563eb); border-bottom: 1px solid #e5e7eb;">
                <div style="color: white; font-size: 11px; font-weight: 600; letter-spacing: 0.5px; text-transform: uppercase;">Select Document Type</div>
                <div style="color: #dbeafe; font-size: 10px; margin-top: 2px;">Choose the type of material issued document</div>
            </div>
            ${documentTypes.map((docType, index) => `
                ${index > 0 ? '<div class="doc-type-divider"></div>' : ''}
                <div class="doc-type-item" onclick="window.selectDocumentType('${docType.id}')">
                    <div class="doc-type-icon">
                        <span style="font-size: 20px;">${docType.icon}</span>
                    </div>
                    <div class="doc-type-content">
                        <div class="doc-type-title">${docType.name}</div>
                        <div class="doc-type-code">Series: ${docType.series} | Code: ${docType.code}</div>
                    </div>
                </div>
            `).join('')}
        `;
        
        dropdown.innerHTML = dropdownHTML;
        dropdown.classList.remove('hidden');
        
        // Tutup dropdown saat klik di luar
        setTimeout(() => {
            document.addEventListener('click', closeDropdownOnClickOutside);
        }, 100);
    } else {
        dropdown.classList.add('hidden');
        document.removeEventListener('click', closeDropdownOnClickOutside);
    }
}

function closeDropdownOnClickOutside(event) {
    const dropdownMobile = document.getElementById('docTypeDropdown');
    const dropdownDesktop = document.getElementById('docTypeDropdownDesktop');
    const wrapperMobile = document.getElementById('newButtonWrapper');
    const wrapperDesktop = document.getElementById('newButtonWrapperDesktop');
    
    if (!wrapperMobile?.contains(event.target) && !wrapperDesktop?.contains(event.target)) {
        dropdownMobile?.classList.add('hidden');
        dropdownDesktop?.classList.add('hidden');
        document.removeEventListener('click', closeDropdownOnClickOutside);
    }
}

// Pilih tipe dokumen dan buka form
async function selectDocumentType(docTypeId) {
    const dropdownMobile = document.getElementById('docTypeDropdown');
    const dropdownDesktop = document.getElementById('docTypeDropdownDesktop');
    dropdownMobile?.classList.add('hidden');
    dropdownDesktop?.classList.add('hidden');
    document.removeEventListener('click', closeDropdownOnClickOutside);
    
    const selectedDocType = documentTypes.find(dt => dt.id === docTypeId);
    
    if (!selectedDocType) {
        await customAlert('Document type not found!', 'Error');
        return;
    }
    
    await openDetailWithDocType(selectedDocType);
}

// Pilih baris di grid
function selectRow(trxUid, docNo, status) {
    // Hapus seleksi dari semua baris
    document.querySelectorAll('.row-selectable').forEach(row => {
        row.classList.remove('bg-blue-100', 'selected-row');
    });
    
    // Tambah seleksi ke baris yang diklik
    const selectedRow = document.getElementById('row-' + trxUid);
    if (selectedRow) {
        selectedRow.classList.add('bg-blue-100', 'selected-row');
    }
    
    // Simpan data baris terpilih
    selectedRowTrxUid = trxUid;
    selectedRowDocNo = docNo;
    selectedRowStatus = status || null;
    
    // Disable tombol Edit jika status Verified
    const btnEdit = document.getElementById('btn-edit');
    const btnEditMobile = document.getElementById('btn-edit-mobile');
    
    const isLocked = isLockedAfterPrint(status);
    
    // Update desktop button
    if (btnEdit) {
        if (isLocked) {
            btnEdit.disabled = true;
            btnEdit.classList.add('opacity-50', 'cursor-not-allowed');
            btnEdit.classList.remove('hover:bg-blue-50', 'hover:border-blue-400', 'hover:text-blue-700');
            btnEdit.title = 'Edit tidak tersedia untuk status: ' + status;
        } else {
            btnEdit.disabled = false;
            btnEdit.classList.remove('opacity-50', 'cursor-not-allowed');
            btnEdit.classList.add('hover:bg-blue-50', 'hover:border-blue-400', 'hover:text-blue-700');
            btnEdit.title = 'Edit selected document';
        }
    }
    
    // Update mobile button
    if (btnEditMobile) {
        if (isLocked) {
            btnEditMobile.disabled = true;
            btnEditMobile.classList.add('opacity-50', 'cursor-not-allowed');
            btnEditMobile.classList.remove('hover:bg-gray-200', 'hover:border-gray-400');
            btnEditMobile.title = 'Edit tidak tersedia untuk status: ' + status;
        } else {
            btnEditMobile.disabled = false;
            btnEditMobile.classList.remove('opacity-50', 'cursor-not-allowed');
            btnEditMobile.classList.add('hover:bg-gray-200', 'hover:border-gray-400');
            btnEditMobile.title = 'Edit selected document';
        }
    }
}

// Fungsi untuk edit row yang dipilih (sama dengan double click)
function editSelectedRow() {
    if (!selectedRowDocNo) {
        customAlert('Please select data first!', 'Warning');
        return;
    }

    if (isLockedAfterPrint(selectedRowStatus)) {
        customAlert('Dokumen yang sudah di-print tidak dapat diedit.', 'Warning');
        return;
    }
    
    // Panggil fungsi openDetail yang sama dengan double click
    openDetail(selectedRowDocNo);
}

// Wrapper untuk double click dengan validasi status
function openDetailWithStatusCheck(docNo, status) {
    if (isLockedAfterPrint(status)) {
        customAlert('Dokumen yang sudah di-print tidak dapat diedit.', 'Warning');
        return;
    }
    
    openDetail(docNo);
}

async function openDetailWithDocType(docType = null) {
    try {
        const viewList = document.getElementById('view-list');
        const viewDetail = document.getElementById('view-detail');
        const filterSection = document.getElementById('filter-search-section');
        
        if (!viewList || !viewDetail || !filterSection) {
            console.error('Required DOM elements not found!', { viewList: !!viewList, viewDetail: !!viewDetail, filterSection: !!filterSection });
            await customAlert('Error: Page elements not found. Please refresh the page.', 'Error');
            return;
        }
        
        // Set callback for detail view close
        ModalHistory.setDetailViewCloseCallback(closeDetailViewUI);
        
        // Push state and mark as open
        ModalHistory.openDetailView();
        
        viewList.style.display = 'none';
        viewDetail.style.display = 'flex';
        filterSection.style.display = 'none';
        
        await loadDepartments();
        
        currentMode = 'new';
        currentDocNo = null;
        currentDocType = docType;
        currentDocStatus = 1; // Reset to Draft for new document
        currentTRX_UID = null; // Reset TRX_UID for new document
        clearFormData();
        setNewMode();
        updateExcelButton();
        
        if (docType) {
            const docTypeInfo = document.getElementById('docTypeInfo');
            docTypeInfo.innerHTML = `
                <span class="inline-flex items-center px-2.5 py-1 bg-gradient-to-r from-blue-50 to-indigo-50 text-blue-700 border border-blue-300 rounded text-xs font-medium shadow-sm">
                    <span style="font-size: 14px; margin-right: 4px;">${docType.icon}</span>
                    <span class="font-semibold">${docType.name}</span>
                    <span class="mx-1.5 text-blue-400">•</span>
                    <span class="text-[10px] opacity-75">Series: ${docType.series}</span>
                </span>
            `;
        }
        
        if (docType) {
            await generateDocNoForType(docType);
        }
        
        setTimeout(() => captureFormData(), 100);
    } catch (error) {
        console.error('Error in openDetailWithDocType():', error);
        await customAlert('Error opening detail view: ' + error.message, 'Error');
    }
}

async function generateDocNoForType(docType) {
    try {
        const today = new Date();
        const dateStr = today.toISOString().split('T')[0];
        
        const docNoInput = document.getElementById('docNoInput');
        docNoInput.value = 'Generating...';
        docNoInput.disabled = true;
        
        const response = await fetch(window.APP_ROUTES.materialIssuedGenerateDocNo, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({
                series: docType.series,
                type: docType.code,
                date: dateStr
            })
        });
        
        const responseText = await response.text();
        
        let result;
        try {
            result = JSON.parse(responseText);
        } catch (parseError) {
            console.error('Response is not valid JSON:', responseText);
            throw new Error(`Server returned invalid response: ${responseText.substring(0, 100)}...`);
        }
        
        // Validate response
        if (!response.ok || !result.success) {
            throw new Error(result.message || `HTTP ${response.status}: ${response.statusText}`);
        }
        
        if (!result.docNo || result.docNo.trim() === '') {
            throw new Error('DocNo is empty from server');
        }
        
        // Validate DocNo format - should match pattern: PREFIX.MIDFIX.YY-NNNN
        // Examples: MI.I.26-0001, IAGK.L.26-0001, etc.
        const docNoPattern = /^[A-Z]+\.[A-Z]\.\d{2}-\d{4}$/;
        if (!docNoPattern.test(result.docNo)) {
            console.warn('DocNo format may be non-standard:', result.docNo);
            // Allow it to proceed but log warning
        }
        
        // Set generated DocNo
        docNoInput.value = result.docNo;
        
        // Set doc date
        const docDateInput = document.getElementById('docDateInput');
        if (docDateInput) {
            docDateInput.value = dateStr;
        }
        
        // Log success info to console

        
    } catch (error) {
        console.error('Error generating DocNo:', error);
        
        // Clear the field on error
        const docNoInput = document.getElementById('docNoInput');
        docNoInput.value = '';
        
        // Show error alert
        await customAlert(
            `<div class="text-left">
                <div class="font-semibold mb-2 text-red-600">❌ Error Generating Document Number</div>
                <div class="text-sm mb-2">${error.message}</div>
                <div class="text-xs mt-3 p-2 bg-yellow-50 border border-yellow-200 rounded">
                    <strong>Possible causes:</strong><br>
                    • Series ${docType.series} not configured in SP_ZDocNumbering<br>
                    • Database connection issue<br>
                    • Invalid stored procedure parameters
                </div>
                <div class="text-xs mt-2 text-gray-600">
                    <strong>Document Type:</strong> ${docType.name}<br>
                    <strong>Series:</strong> ${docType.series}<br>
                    <strong>Code:</strong> ${docType.code}
                </div>
            </div>`,
            'Error'
        );
    }
}

let currentDocType = null; // Store current document type

// Toast Notification (seperti Material Received)
function showCustomAlert(message, type = 'info') {
    const colors = {
        success: 'bg-green-500',
        error: 'bg-red-500',
        warning: 'bg-yellow-500',
        info: 'bg-blue-500'
    };
    
    const notification = document.createElement('div');
    notification.className = `fixed top-4 right-4 ${colors[type]} text-white px-6 py-3 rounded-lg shadow-lg z-50 transition-all transform`;
    notification.innerHTML = `
        <div class="flex items-center gap-3">
            <span>${message}</span>
            <button onclick="this.parentElement.parentElement.remove()" class="ml-2 text-white hover:text-gray-200">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
    `;
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.style.opacity = '0';
        setTimeout(() => notification.remove(), 300);
    }, 4000);
}

function customAlert(message, title = 'Alert') {
    return Swal.fire({
        title: title,
        html: message.replace(/\n/g, '<br>'),
        icon: 'info',
        confirmButtonColor: '#3b82f6'
    }).then(() => true);
}

function customConfirm(message, title = 'Confirmation') {
    return Swal.fire({
        title: title,
        html: message.replace(/\n/g, '<br>'),
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#3b82f6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes',
        cancelButtonText: 'No'
    }).then((result) => result.isConfirmed);
}

function closeCustomAlert(result) {
    // handled by Swal
}

// Dynamic Loading Indicator
function showDynamicLoading(message = 'Processing...') {
    // Remove existing loading if any
    hideDynamicLoading();
    
    const loadingHtml = `
        <div id="dynamicLoading" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4" style="z-index: 10000;">
            <div class="bg-white rounded-xl shadow-2xl p-6 max-w-sm w-full">
                <div class="flex flex-col items-center justify-center gap-4">
                    <svg class="animate-spin h-12 w-12 text-blue-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 714 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <div class="text-center">
                        <p class="text-gray-800 font-semibold text-lg" id="loadingMessage">${message}</p>
                        <p class="text-gray-500 text-sm mt-1">Please wait, do not close this page...</p>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    document.body.insertAdjacentHTML('beforeend', loadingHtml);
    document.body.classList.add('modal-open');
}

function updateLoadingMessage(message) {
    const loadingMsg = document.getElementById('loadingMessage');
    if (loadingMsg) {
        loadingMsg.textContent = message;
    }
}

function hideDynamicLoading() {
    const loading = document.getElementById('dynamicLoading');
    if (loading) {
        loading.remove();
        document.body.classList.remove('modal-open');
    }
}

// Date filter
function filterByDate() {
    const isDesktop = window.innerWidth >= 768;
    const dateFrom = isDesktop ? document.getElementById('dateFromDesktop')?.value : document.getElementById('dateFromMobile')?.value;
    const dateTo = isDesktop ? document.getElementById('dateToDesktop')?.value : document.getElementById('dateToMobile')?.value;
    
    const mobileSearch = document.getElementById('searchInputMobile');
    const desktopSearch = document.getElementById('searchInput');
    const search = isDesktop ? desktopSearch?.value : mobileSearch?.value;
    
    const params = new URLSearchParams();
    if (dateFrom) params.append('date_from', dateFrom);
    if (dateTo) params.append('date_to', dateTo);
    if (search) params.append('search', search);
    
    const fetchUrl = window.APP_ROUTES.materialIssuedIndex + '?' + params.toString();
    
    fetch(fetchUrl, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
        .then(response => response.text())
        .then(html => {
            const parser = new DOMParser();
            const doc = parser.parseFromString(html, 'text/html');
            
            const currentContainer = document.querySelector('.table-wrapper-scroll');
            const newContainer = doc.querySelector('.table-wrapper-scroll');
            
            if (currentContainer && newContainer) {
                currentContainer.innerHTML = newContainer.innerHTML;
            }
            
            // Update Records Count Badge
            const badgeSelectors = ['.bg-blue-100.text-blue-800.rounded-full'];
            badgeSelectors.forEach(selector => {
                const currentCount = document.querySelector(selector);
                const newCount = doc.querySelector(selector);
                if(currentCount && newCount) currentCount.innerHTML = newCount.innerHTML;
            });
            
            window.history.pushState({}, '', fetchUrl);
            
            // Reset selections
            selectedRowDocNo = null;
            selectedRowTrxUid = null;
            const btnEdit = document.getElementById('btn-edit');
            if(btnEdit) btnEdit.disabled = true;
        })
        .catch(err => {
            console.error('Error fetching data', err);
        });
}

// Search
function doSearch() {
    filterByDate();
}

        // Load departments
        async function loadDepartments() {
            try {
                const response = await fetch(window.APP_ROUTES.materialIssuedDepartments);
                
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                
                const result = await response.json();
                
                if (result.success && result.departments) {
                    const toDeptSelect = document.getElementById('toDeptSelect');
                    const fromDeptSelect = document.getElementById('fromDeptSelect');
                    
                    if (!toDeptSelect || !fromDeptSelect) {
                        console.error('Department select elements not found');
                        return;
                    }
                    
                    toDeptSelect.innerHTML = '<option value="">- Pilih Dept -</option>';
                    fromDeptSelect.innerHTML = '<option value="">- Pilih Dept -</option>';
                    
                    let count = 0;
                    result.departments.forEach(dept => {
                        const optionTo = document.createElement('option');
                        optionTo.value = dept.Id;
                        optionTo.textContent = `${dept.Department}${dept.Initial ? ' (' + dept.Initial + ')' : ''}`;
                        toDeptSelect.appendChild(optionTo);
                        
                        const optionFrom = document.createElement('option');
                        optionFrom.value = dept.Id;
                        optionFrom.textContent = `${dept.Department}${dept.Initial ? ' (' + dept.Initial + ')' : ''}`;
                        fromDeptSelect.appendChild(optionFrom);
                        
                        // Auto-select user's department di From Dept
                        if (window.APP_USER && dept.Id == window.APP_USER.deptId) {
                            fromDeptSelect.value = dept.Id;
                        }
                        
                        count++;
                    });
                } else {
                    console.error('Invalid response format:', result);
                }
            } catch (error) {
                console.error('Error loading departments:', error);
                await customAlert('Failed to load departments. Please refresh the page.', 'Error');
            }
        }

        // Track form changes
        let formChanged = false;
        let originalFormData = {};

        function captureFormData() {
            originalFormData = {
                shipTo: document.getElementById('shipToInput').value,
                vehicle: document.getElementById('vehicleInput').value,
                driver: document.getElementById('driverInput').value,
                remark: document.getElementById('remarkTextarea').value,
                itemCount: document.getElementById('itemTableBody').getElementsByTagName('tr').length
            };
            formChanged = false;
        }

        function checkFormChanged() {
            const currentData = {
                shipTo: document.getElementById('shipToInput').value,
                vehicle: document.getElementById('vehicleInput').value,
                driver: document.getElementById('driverInput').value,
                remark: document.getElementById('remarkTextarea').value,
                itemCount: document.getElementById('itemTableBody').getElementsByTagName('tr').length
            };
            
            return JSON.stringify(originalFormData) !== JSON.stringify(currentData);
        }

        function markFormChanged() {
            formChanged = true;
        }

        // Back button handler
        async function handleBack() {
            if (checkFormChanged() || formChanged) {
                const confirmed = await customConfirm(
                    'You have <strong>unsaved changes</strong>.<br>Are you sure you want to go back?',
                    '⚠️ Unsaved Changes'
                );
                if (confirmed) {
                    handleCloseDetail();
                }
            } else {
                handleCloseDetail();
            }
        }

        // Save button handler
        async function handleSave() {
            const confirmed = await customConfirm(
                'Do you want to <strong>save all changes</strong>?',
                'Save Confirmation'
            );
            
            if (!confirmed) return;
            
            try {
                // Use current document type series
                const seriesNum = currentDocType?.series || 0;
                




                
                // Collect form data
                const formData = {
                    series_num: seriesNum,
                    doc_no: document.getElementById('docNoInput').value.trim(),
                    trx_date: document.getElementById('docDateInput').value,
                    dept_from: parseInt(document.getElementById('fromDeptSelect').value) || 0,
                    dept_to: parseInt(document.getElementById('toDeptSelect').value) || 0,
                    bp_code: '',  // Optional - Business Partner code
                    reff_no: '',  // Reference number if any
                    vehicle_no: document.getElementById('vehicleInput')?.value || '',
                    driver_name: document.getElementById('driverInput')?.value || '',
                    remarks: document.getElementById('remarkTextarea')?.value || '',
                    doc_status: currentDocStatus || 1,
                    items: []
                };

                // Validate required fields
                if (!currentDocType || seriesNum === 0) {
                    await customAlert('Please select a document type first', 'Validation Error');
                    return;
                }
                if (!formData.doc_no) {
                    await customAlert('Doc No is required', 'Validation Error');
                    return;
                }
                if (!formData.trx_date) {
                    await customAlert('Doc Date is required', 'Validation Error');
                    return;
                }
                if (formData.dept_from === 0) {
                    await customAlert('Please select From Dept', 'Validation Error');
                    return;
                }
                if (formData.dept_to === 0) {
                    await customAlert('Please select To Dept', 'Validation Error');
                    return;
                }

                // Collect items from table
                const tbody = document.getElementById('itemTableBody');
                
                if (tbody) {
                    const rows = tbody.querySelectorAll('tr');
                    
                    rows.forEach((row, index) => {
                        // Cell ke-2 (index 2) = Job Order (input text)
                        const jobOrderCell = row.cells[2];
                        const jobOrderInput = jobOrderCell?.querySelector('input[type="text"]');
                        const jobOrder = jobOrderInput?.value?.trim() || '';
                        
                        // Cell ke-3 (index 3) = Item Code
                        const itemCodeCell = row.cells[3];
                        const itemCode = itemCodeCell?.querySelector('span')?.textContent?.trim() || '';
                        
                        // Cell ke-4 (index 4) = Item Name
                        const itemNameCell = row.cells[4];
                        const itemName = itemNameCell?.querySelector('span')?.textContent?.trim() || '';
                        
                        // Cell ke-5 (index 5) = Brand
                        const brandCell = row.cells[5];
                        const brand = brandCell?.querySelector('span')?.textContent?.trim() || '';
                        
                        // Cell ke-6 (index 6) = Qty Out (input number)
                        const qtyCell = row.cells[6];
                        const qtyInput = qtyCell?.querySelector('input[type="number"]');
                        const qtyTotal = parseFloat(qtyInput?.value) || 0;
                        
                        // Cell ke-7 (index 7) = Unit (span)
                        const unitCell = row.cells[7];
                        const unit = unitCell?.querySelector('span')?.textContent?.trim() || 'Pcs';
                        
                        // Cell ke-8 (index 8) = Line Remark (input text)
                        const remarkCell = row.cells[8];
                        const remarkInput = remarkCell?.querySelector('input[type="text"]');
                        const lineRemark = remarkInput?.value?.trim() || '';
                        
                        // Get UomOut ID from row dataset
                        const uomOutId = parseInt(row.dataset.uomOutId) || 1;
                        
                        // Hanya tambahkan jika ada ItemCode dan Qty > 0
                        if (itemCode && itemCode !== '-' && qtyTotal > 0) {
                            formData.items.push({
                                item_code: itemCode,
                                item_name: itemName,
                                line_uid_po: '',
                                qty_pack: 0,
                                uom_pack: '',
                                qty_per_pack: 1,
                                qty_total: qtyTotal,
                                uom_out_id: uomOutId,
                                currency_id: 1,
                                price: 0,
                                line_remark: lineRemark
                            });
                        }
                    });
                }

                if (formData.items.length === 0) {
                    await customAlert('Please add at least one item with Qty > 0.\n\nItems found in table but all have Qty = 0.\nPlease enter Qty for each item.', 'Validation Error');
                    return;
                }

                // Determine if this is create or update
                const isUpdate = currentDocNo && currentDocNo.trim() !== '';
                const url = isUpdate 
                    ? `/material/issued/update/${currentTRX_UID || ''}`
                    : '/material/issued/store';
                const method = isUpdate ? 'PUT' : 'POST';

                // Show dynamic loading (non-blocking)
                const loadingMsg = isUpdate ? 'Updating document...' : 'Creating document...';
                showDynamicLoading(loadingMsg);

                // Send request
                const response = await fetch(url, {
                    method: method,
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify(formData)
                });

                const result = await response.json();

                // Hide loading
                hideDynamicLoading();

                if (result.success) {
                    await customAlert(result.message || 'Document saved successfully', 'Success');
                    
                    // Reset change tracking
                    formChanged = false;
                    
                    // Reload page to show updated data
                    setTimeout(() => {
                        window.location.reload();
                    }, 1500);
                } else {
                    await customAlert(result.message || 'Failed to save document', 'Error');
                    
                    // Show validation errors if any
                    if (result.errors) {
                        let errorMsg = 'Validation errors:\n';
                        Object.keys(result.errors).forEach(key => {
                            errorMsg += `- ${result.errors[key][0]}\n`;
                        });
                        console.error(errorMsg);
                    }
                }
                
            } catch (error) {
                // Hide loading on error
                hideDynamicLoading();
                console.error('Error saving document:', error);
                await customAlert('Network error: ' + error.message, 'Error');
            }
        }

        // Cancel button handler
        async function handleCancel() {
            const confirmed = await customConfirm(
                '<strong>Cancel all changes</strong> and reset form?<br><span style="font-size: 0.9rem; opacity: 0.8;">This action cannot be undone.</span>',
                '❌ Cancel Changes'
            );
            if (confirmed) {
                document.getElementById('shipToInput').value = originalFormData.shipTo;
                document.getElementById('vehicleInput').value = originalFormData.vehicle;
                document.getElementById('driverInput').value = originalFormData.driver;
                document.getElementById('remarkTextarea').value = originalFormData.remark;
                formChanged = false;
                // Form direset tanpa menampilkan modal notification
            }
        }

        // List/Detail navigation
        let currentMode = 'view';
        let currentDocNo = null;

        async function openDetail(docNo) {
            try {
                // If no docNo provided, show document type selector instead
                if (!docNo) {
                    toggleDocTypeDropdown();
                    return;
                }
                
                // Set callback for detail view close
                ModalHistory.setDetailViewCloseCallback(closeDetailViewUI);
                
                // Push state and mark as open
                ModalHistory.openDetailView();
                
                const viewList = document.getElementById('view-list');
                const viewDetail = document.getElementById('view-detail');
                const filterSection = document.getElementById('filter-search-section');
                
                if (!viewList || !viewDetail || !filterSection) {
                    console.error('Required DOM elements not found!', { viewList: !!viewList, viewDetail: !!viewDetail, filterSection: !!filterSection });
                    await customAlert('Error: Page elements not found. Please refresh the page.', 'Error');
                    return;
                }
                
                viewList.style.display = 'none';
                viewDetail.style.display = 'flex';
                filterSection.style.display = 'none';
                
                // Load departments AFTER detail view is visible
                await loadDepartments();
                
                // Mode VIEW - load existing data
                currentMode = 'view';
                currentDocNo = docNo;
                // Don't reset currentDocType here
                setViewMode();
                updateExcelButton(docNo); // Update Excel button with docNo
                
                // Load data from server
                const loaded = await loadDocumentData(docNo);
                if (loaded === false) {
                    return;
                }
                
                // Wait for currentDocType to be set from loaded SeriesNum
                await new Promise(resolve => setTimeout(resolve, 100));
                
                // Save initial form state
                setTimeout(() => captureFormData(), 100);
            } catch (error) {
                console.error('Error in openDetail():', error);
                await customAlert('Error opening detail view: ' + error.message, 'Error');
            }
        }

        async function loadDocumentData(docNo) {
            try {
                const response = await fetch(`/material/issued/${docNo}`);
                const result = await response.json();
                
                if (result.success) {
                    const doc = result.document;
                    const items = result.items || [];
                    
                    // Set current transaction UID for update
                    currentTRX_UID = doc.TRX_UID || null;
                    
                    // Set current document status
                    currentDocStatus = doc.LastDocStatus || 1; // Default 1 jika tidak ada
                    
                    // Set document type based on series number
                    const seriesNumRaw = doc.SeriesNum || doc.DocSeries || 0;
                    const seriesNum = parseInt(seriesNumRaw);
                    
                    currentDocType = documentTypes.find(dt => dt.series == seriesNum) || null;
                    
                    if (currentDocType) {
                        // Update doc type info badge
                        const docTypeInfo = document.getElementById('docTypeInfo');
                        if (docTypeInfo) {
                            docTypeInfo.innerHTML = `
                                <span class="inline-flex items-center px-2.5 py-1 bg-gradient-to-r from-blue-50 to-indigo-50 text-blue-700 border border-blue-300 rounded text-xs font-medium shadow-sm">
                                    <span class="font-semibold">${currentDocType.name}</span>
                                    <span class="mx-1.5 text-blue-400">•</span>
                                    <span class="text-[10px] opacity-75">Series: ${currentDocType.series}</span>
                                </span>
                            `;
                        }
                    }
                    
                    // Isi field header
                    document.getElementById('docNoInput').value = doc.DocNo || '';
                    document.getElementById('docDateInput').value = doc.TRX_Date ? doc.TRX_Date.split('T')[0] : '';
                    
                    // Set source department
                    const fromDeptSelect = document.getElementById('fromDeptSelect');
                    const fromDeptId = doc.DeptIdFrom || doc.DeptFromId || '';
                    const fromDeptName = doc.DeptFrom || '';
                    
                    // Cari berdasarkan DeptId
                    let foundFrom = false;
                    if (fromDeptId) {
                        for (let i = 0; i < fromDeptSelect.options.length; i++) {
                            if (fromDeptSelect.options[i].value == fromDeptId) {
                                fromDeptSelect.selectedIndex = i;
                                foundFrom = true;
                                break;
                            }
                        }
                    }
                    
                    if (!foundFrom && fromDeptName) {
                        // Fallback: cari berdasarkan nama
                        for (let i = 0; i < fromDeptSelect.options.length; i++) {
                            if (fromDeptSelect.options[i].text === fromDeptName) {
                                fromDeptSelect.selectedIndex = i;
                                foundFrom = true;
                                break;
                            }
                        }
                    }
                    
                    if (!foundFrom && (fromDeptId || fromDeptName)) {
                        // Tambahkan sebagai opsi baru jika tidak ditemukan
                        const displayText = fromDeptName || `Dept ${fromDeptId}`;
                        const newOption = new Option(displayText, fromDeptId, true, true);
                        fromDeptSelect.add(newOption);
                    }
                    
                    // Set destination department
                    const toDeptSelect = document.getElementById('toDeptSelect');

                            if (currentDocStatus >= 2) {
                                await customAlert('Dokumen yang sudah di-print tidak dapat diedit.', 'Warning');
                                handleBack();
                                return false;
                            }
                    const toDeptId = doc.DeptIdTo || doc.DeptToId || '';
                    const toDeptName = doc.DeptTo || '';
                    
                    // Cari berdasarkan DeptId
                    let foundTo = false;
                    if (toDeptId) {
                        for (let i = 0; i < toDeptSelect.options.length; i++) {
                            if (toDeptSelect.options[i].value == toDeptId) {
                                toDeptSelect.selectedIndex = i;
                                foundTo = true;
                                break;
                            }
                        }
                    }
                    
                    if (!foundTo && toDeptName) {
                        // Fallback: cari berdasarkan nama
                        for (let i = 0; i < toDeptSelect.options.length; i++) {
                            if (toDeptSelect.options[i].text === toDeptName) {
                                toDeptSelect.selectedIndex = i;
                                foundTo = true;
                                break;
                            }
                        }
                    }
                    
                    if (!foundTo && (toDeptId || toDeptName)) {
                        // Tambahkan sebagai opsi baru jika tidak ditemukan
                        const displayText = toDeptName || `Dept ${toDeptId}`;
                        const newOption = new Option(displayText, toDeptId, true, true);
                        toDeptSelect.add(newOption);
                    }
                    
                    setFieldDisabled('toDeptSelect', false); // Izinkan edit Dept Tujuan
                    
                    // Set field lainnya - semua bisa diedit
                    const shipToInput = document.getElementById('shipToInput');
                    shipToInput.value = doc.ShipTo || '';
                    setFieldDisabled('shipToInput', false);
                    
                    const vehicleInput = document.getElementById('vehicleInput');
                    vehicleInput.value = doc.VehicleNo || '';
                    setFieldDisabled('vehicleInput', false);
                    
                    // Tangani driver - cek berbagai nama field yang mungkin
                    const driverValue = doc.DriverName || doc.Driver || doc.DriverExpedition || '';
                    const driverInput = document.getElementById('driverInput');
                    driverInput.value = driverValue;
                    setFieldDisabled('driverInput', false);
                    
                    // Aktifkan tombol lookup
                    document.getElementById('btnShipTo').disabled = false;
                    document.getElementById('btnVehicle').disabled = false;
                    document.getElementById('btnDriver').disabled = false;
                    
                    // Set badge status
                    const statusBadge = document.getElementById('statusBadge');
                    if (doc.DataStatus === 'Open Data') {
                        statusBadge.className = 'inline-block px-3 py-1.5 bg-green-100 text-green-700 border border-green-300 rounded-lg text-sm font-semibold whitespace-nowrap';
                        statusBadge.textContent = 'Status: ' + doc.DataStatus;
                    } else if (doc.DataStatus === 'Draft') {
                        statusBadge.className = 'inline-block px-3 py-1.5 bg-yellow-100 text-yellow-700 border border-yellow-300 rounded-lg text-sm font-semibold whitespace-nowrap';
                        statusBadge.textContent = 'Status: ' + doc.DataStatus;
                    } else {
                        statusBadge.className = 'inline-block px-3 py-1.5 bg-gray-100 text-gray-700 border border-gray-300 rounded-lg text-sm font-semibold whitespace-nowrap';
                        statusBadge.textContent = 'Status: ' + (doc.DataStatus || 'Unknown');
                    }
                    
                    // Bersihkan dan isi tabel item
                    const tbody = document.getElementById('itemTableBody');
                    tbody.innerHTML = '';
                    
                    if (items.length > 0) {
                        items.forEach(item => {
                            const newRow = tbody.insertRow();
                            newRow.className = 'hover:bg-gray-50 transition-colors';
                            
                            // Store UOM ID in dataset
                            newRow.dataset.uomOutId = item.UomOut || 1;
                            
                            newRow.innerHTML = `
                                <td class="px-3 py-2.5 text-center border-r border-gray-200"><button type="button" class="p-1.5 rounded-md hover:bg-blue-100 text-blue-600 transition-all duration-200" onclick="event.stopPropagation(); openStockRMLookup()" title="Add Item from Stock RM"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg></button></td>
                                <td class="px-3 py-2.5 text-center border-r border-gray-200"><button type="button" class="delete-btn p-1.5 rounded-md hover:bg-red-100 text-red-600 transition-all duration-200" onclick="event.stopPropagation(); deleteRow(this)" title="Delete Row"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg></button></td>
                                <td class="px-3 py-2 border-r border-gray-200"><input type="text" class="table-input w-full" value="" placeholder="Job Order"></td>
                                <td class="px-3 py-2 text-center border-r border-gray-200"><span class="text-blue-600 font-medium">${item.ItemCode || ''}</span></td>
                                <td class="px-3 py-2 border-r border-gray-200"><span class="text-gray-700">${item.ItemName || ''}</span></td>
                                <td class="px-3 py-2 text-center border-r border-gray-200"><span class="text-gray-600">${item.Brand || '--'}</span></td>
                                <td class="px-3 py-2 border-r border-gray-200"><input type="number" class="table-input w-full text-right" value="${item.QtyOut || 0}" step="1" min="0"></td>
                                <td class="px-3 py-2 text-center border-r border-gray-200"><span class="text-gray-700">${item.UnitContent || 'Pcs'}</span></td>
                                <td class="px-3 py-2"><input type="text" class="table-input w-full" value="${item.LineRemark || ''}" placeholder="Add remark..."></td>
                            `;
                        });
                    } else {
                        // Tambah baris kosong jika tidak ada item
                        const newRow = tbody.insertRow();
                        newRow.className = 'hover:bg-gray-50 transition-colors';
                        newRow.innerHTML = `
                            <td class="px-3 py-2.5 text-center border-r border-gray-200"><button type="button" class="p-1.5 rounded-md hover:bg-blue-100 text-blue-600 transition-all duration-200" onclick="event.stopPropagation(); openStockRMLookup()" title="Add Item from Stock RM"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg></button></td>
                            <td class="px-3 py-2.5 text-center border-r border-gray-200"><button type="button" class="delete-btn p-1.5 rounded-md hover:bg-red-100 text-red-600 transition-all duration-200" onclick="event.stopPropagation(); deleteRow(this)" title="Delete Row"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg></button></td>
                            <td class="px-3 py-2 border-r border-gray-200"><input type="text" class="table-input w-full" value="" placeholder="Job Order"></td>
                            <td class="px-3 py-2 text-center border-r border-gray-200"><span class="text-gray-400">-</span></td>
                            <td class="px-3 py-2 border-r border-gray-200"><span class="text-gray-400">-</span></td>
                            <td class="px-3 py-2 text-center border-r border-gray-200"><span class="text-gray-400">--</span></td>
                            <td class="px-3 py-2 border-r border-gray-200"><input type="number" class="table-input w-full text-right" value="1.00" step="1.00" min="0"></td>
                            <td class="px-3 py-2 text-center border-r border-gray-200"><span class="text-gray-700">Pcs</span></td>
                            <td class="px-3 py-2"><input type="text" class="table-input w-full" placeholder="Add remark..."></td>
                        `;
                    }
                    
                    // Load remark ke textarea jika ada
                    const remarkTextarea = document.getElementById('remarkTextarea');
                    if (remarkTextarea) {
                        remarkTextarea.value = doc.Remarks || '';
                    }
                    
                } else {
                    await customAlert('Failed to load document: ' + result.message, '⚠️ Error');
                    closeDetailViewUI();
                }
            } catch (error) {
                console.error('Error loading document:', error);
                await customAlert('Failed to load document data.', '⚠️ Error');
                closeDetailViewUI();
            }
        }

        async function handleCloseDetail() {
            // Check if form has changes
            if (formChanged) {
                const confirmed = await customConfirm('Are you sure you want to go back? Unsaved changes will be lost.', 'Confirm Back');
                if (!confirmed) {
                    ModalHistory.restoreState();
                    return;
                }
            }
            
            ModalHistory.closeDetailView();
            closeDetailViewUI();
        }
        
        function closeDetailViewUI() {
            document.getElementById('view-detail').style.display = 'none';
            document.getElementById('view-list').style.display = 'flex';
            document.getElementById('filter-search-section').style.display = 'block';
            formChanged = false;
            currentDocNo = null;
            updateExcelButton(); // Reset tombol Excel ke mode list
            
            // Reset selected row
            selectedRowTrxUid = null;
            selectedRowDocNo = null;
            
            // Hapus highlight dari semua row
            document.querySelectorAll('.row-selectable').forEach(row => {
                row.classList.remove('bg-blue-100', 'selected-row');
            });
            
            // Disable tombol Edit lagi (desktop dan mobile)
            const btnEdit = document.getElementById('btn-edit');
            const btnEditMobile = document.getElementById('btn-edit-mobile');
            
            if (btnEdit) {
                btnEdit.disabled = true;
                btnEdit.classList.add('opacity-50', 'cursor-not-allowed');
                btnEdit.classList.remove('hover:bg-blue-50', 'hover:border-blue-400', 'hover:text-blue-700');
            }
            
            if (btnEditMobile) {
                btnEditMobile.disabled = true;
                btnEditMobile.classList.add('opacity-50', 'cursor-not-allowed');
                btnEditMobile.classList.remove('hover:bg-gray-200', 'hover:border-gray-400');
            }
        }

        // Mode Baru: Buka kunci input agar bisa dipilih
        function setNewMode() {
            // Doc No tetap disabled karena auto-generated
            setFieldDisabled('docNoInput', true);
            setFieldDisabled('docDateInput', false);
        
            // Set tanggal hari ini
            const today = new Date().toISOString().split('T')[0];
            document.getElementById('docDateInput').value = today;
        
            // ====================================================
            // AUTO-FILL FROM DEPT dari user yang login
            // From Dept tidak bisa diubah (readonly)
            // ====================================================
            const fromDeptSelect = document.getElementById('fromDeptSelect');
            if (window.APP_USER && window.APP_USER.deptId) {
                // Set value ke department user yang login
                fromDeptSelect.value = window.APP_USER.deptId;
            }
            // From Dept selalu disabled (tidak bisa diubah)
            setFieldDisabled('fromDeptSelect', true);
            
            // To Dept tetap bisa dipilih
            setFieldDisabled('toDeptSelect', false);
        
            // Aktifkan input Ship To, Vehicle, Driver
            setFieldDisabled('shipToInput', false);
            setFieldDisabled('vehicleInput', false);
            setFieldDisabled('driverInput', false);
        
            // Update status badge
            document.getElementById('statusBadge').className = 'badge warning-pill';
            document.getElementById('statusBadge').textContent = 'Status: New Document';
        
            // Aktifkan tombol lookup
            document.getElementById('btnShipTo').disabled = false;
            document.getElementById('btnVehicle').disabled = false;
            document.getElementById('btnDriver').disabled = false;
        }

        // Mode View: Kunci input agar tidak bisa diedit
        function setViewMode() {
            // Non-aktifkan field untuk view dokumen yang ada
            setFieldDisabled('docNoInput', true);
            setFieldDisabled('docDateInput', true);

            // ====================================================
            // BAGIAN PENTING: Mematikan Dropdown Dept (Read Only)
            // ====================================================
            setFieldDisabled('fromDeptSelect', true);
            setFieldDisabled('toDeptSelect', true);
        
            // Tombol tetap aktif untuk lookup tapi field readonly
            document.getElementById('btnShipTo').disabled = false; 
            document.getElementById('btnVehicle').disabled = false;
            document.getElementById('btnDriver').disabled = false;
        }

        // Reset Form: Kembalikan pilihan ke placeholder awal
        function clearFormData() {
            // Doc No tidak di-clear karena sudah di-generate
            // document.getElementById('docNoInput').value = ''; // Commented out
            document.getElementById('docDateInput').value = '';
            document.getElementById('shipToInput').value = '';
            document.getElementById('vehicleInput').value = '';
            document.getElementById('driverInput').value = '';
            document.getElementById('remarkTextarea').value = '';
        
            // Reset select ke opsi pertama (Placeholder "- Pilih Dept -")
            document.getElementById('fromDeptSelect').selectedIndex = 0;
            document.getElementById('toDeptSelect').selectedIndex = 0;
        
            const tbody = document.getElementById('itemTableBody');
            tbody.innerHTML = '';
            
            // Clear document type info
            const docTypeInfo = document.getElementById('docTypeInfo');
            if (docTypeInfo) {
                docTypeInfo.innerHTML = '';
            }
        }

        // Customer Lookup Modal
        async function openCustomerLookup() {
            document.getElementById('customerModal').style.display = 'flex';
            ModalHistory.pushModalState('customerModal', 'modal');
            document.getElementById('customerSearch').focus();
            document.body.classList.add('modal-open');
            
            // Load initial data
            await loadShipToData();
        }

        async function loadShipToData(search = '') {
            try {
                const url = '/material/issued/shipto' + (search ? '?search=' + encodeURIComponent(search) : '');
                const response = await fetch(url);
                const result = await response.json();
                
                if (result.success) {
                    const tbody = document.getElementById('customerTableBody');
                    tbody.innerHTML = '';
                    
                    if (result.data.length === 0) {
                        tbody.innerHTML = '<tr><td colspan="3" style="text-align: center; padding: 20px;">No data found</td></tr>';
                        return;
                    }
                    
                    result.data.forEach(customer => {
                        const row = tbody.insertRow();
                        row.onclick = function() { selectCustomer(customer.Name, customer.AddShipTo || ''); };
                        row.style.cursor = 'pointer';
                        row.innerHTML = `
                            <td>${customer.Name || ''}</td>
                            <td>${customer.BP_Code || ''}</td>
                            <td>${customer.AddShipTo || ''}</td>
                        `;
                    });
                }
            } catch (error) {
                console.error('Error loading ship to data:', error);
            }
        }

        function closeCustomerLookup() {
            document.getElementById('customerModal').style.display = 'none';
            ModalHistory.removeFromStack('customerModal');
            clearSearch();
            document.body.classList.remove('modal-open');
        }

        function selectCustomer(name, address) {
            document.getElementById('shipToInput').value = name;
            closeCustomerLookup();
            markFormChanged();
        }

        function clearSearch() {
            document.getElementById('customerSearch').value = '';
            filterCustomers();
        }

        // Search/Filter Function
        async function filterCustomers() {
            const searchValue = document.getElementById('customerSearch').value;
            await loadShipToData(searchValue);
        }

        // Sorting Function
        let sortDirection = [true, true, true]; // true = ascending, false = descending

        function sortTable(columnIndex) {
            const table = document.getElementById('customerTable');
            const tbody = table.getElementsByTagName('tbody')[0];
            const rows = Array.from(tbody.getElementsByTagName('tr'));
            
            // Sort rows
            rows.sort((a, b) => {
                const aText = a.getElementsByTagName('td')[columnIndex].textContent.trim().toLowerCase();
                const bText = b.getElementsByTagName('td')[columnIndex].textContent.trim().toLowerCase();
                
                if (sortDirection[columnIndex]) {
                    return aText > bText ? 1 : -1;
                } else {
                    return aText < bText ? 1 : -1;
                }
            });
            
            // Toggle direction for next click
            sortDirection[columnIndex] = !sortDirection[columnIndex];
            
            // Clear and re-append sorted rows
            while (tbody.firstChild) {
                tbody.removeChild(tbody.firstChild);
            }
            rows.forEach(row => tbody.appendChild(row));
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const customerModal = document.getElementById('customerModal');
            const vehicleModal = document.getElementById('vehicleModal');
            const driverModal = document.getElementById('driverModal');
            const itemModal = document.getElementById('itemModal');
            
            if (event.target === customerModal) {
                closeCustomerLookup();
            } else if (event.target === vehicleModal) {
                closeVehicleLookup();
            } else if (event.target === driverModal) {
                closeDriverLookup();
            } else if (event.target === itemModal) {
                closeItemLookup();
            }
        }

        // ========== VEHICLE LOOKUP ==========
        async function openVehicleLookup() {
            document.getElementById('vehicleModal').style.display = 'flex';
            ModalHistory.pushModalState('vehicleModal', 'modal');
            document.getElementById('vehicleSearch').focus();
            document.body.classList.add('modal-open');
            
            // Load initial data
            await loadVehicleData();
        }

        async function loadVehicleData(search = '') {
            try {
                const url = '/material/issued/vehicles' + (search ? '?search=' + encodeURIComponent(search) : '');
                const response = await fetch(url);
                const result = await response.json();
                
                if (result.success) {
                    const tbody = document.getElementById('vehicleTableBody');
                    tbody.innerHTML = '';
                    
                    if (result.data.length === 0) {
                        tbody.innerHTML = '<tr><td colspan="2" style="text-align: center; padding: 20px;">No data found</td></tr>';
                        return;
                    }
                    
                    result.data.forEach(vehicle => {
                        const row = tbody.insertRow();
                        row.onclick = function() { selectVehicle(vehicle.VehicleNo, vehicle.VehicleNo); };
                        row.style.cursor = 'pointer';
                        row.innerHTML = `
                            <td>${vehicle.VehicleNo || ''}</td>
                            <td>${vehicle.VehicleNo || ''}</td>
                        `;
                    });
                }
            } catch (error) {
                console.error('Error loading vehicle data:', error);
            }
        }

        function closeVehicleLookup() {
            document.getElementById('vehicleModal').style.display = 'none';
            ModalHistory.removeFromStack('vehicleModal');
            clearVehicleSearch();
            document.body.classList.remove('modal-open');
        }

        function selectVehicle(vehicleNo, description) {
            document.getElementById('vehicleInput').value = vehicleNo;
            closeVehicleLookup();
            markFormChanged();
        }

        function clearVehicleSearch() {
            document.getElementById('vehicleSearch').value = '';
            filterVehicles();
        }

        async function filterVehicles() {
            const searchValue = document.getElementById('vehicleSearch').value;
            await loadVehicleData(searchValue);
        }

        let sortVehicleDirection = [true, true];
        function sortVehicleTable(columnIndex) {
            const table = document.getElementById('vehicleTable');
            const tbody = table.getElementsByTagName('tbody')[0];
            const rows = Array.from(tbody.getElementsByTagName('tr'));
            
            rows.sort((a, b) => {
                const aText = a.getElementsByTagName('td')[columnIndex].textContent.trim().toLowerCase();
                const bText = b.getElementsByTagName('td')[columnIndex].textContent.trim().toLowerCase();
                
                if (sortVehicleDirection[columnIndex]) {
                    return aText > bText ? 1 : -1;
                } else {
                    return aText < bText ? 1 : -1;
                }
            });
            
            sortVehicleDirection[columnIndex] = !sortVehicleDirection[columnIndex];
            
            while (tbody.firstChild) {
                tbody.removeChild(tbody.firstChild);
            }
            rows.forEach(row => tbody.appendChild(row));
        }

        // ========== DRIVER LOOKUP ==========
        async function openDriverLookup() {
            document.getElementById('driverModal').style.display = 'flex';
            ModalHistory.pushModalState('driverModal', 'modal');
            document.getElementById('driverSearch').focus();
            document.body.classList.add('modal-open');
            
            // Load initial data
            await loadDriverData();
        }

        async function loadDriverData(search = '') {
            try {
                const url = '/material/issued/drivers' + (search ? '?search=' + encodeURIComponent(search) : '');
                const response = await fetch(url);
                const result = await response.json();
                
                if (result.success) {
                    const tbody = document.getElementById('driverTableBody');
                    tbody.innerHTML = '';
                    
                    if (result.data.length === 0) {
                        tbody.innerHTML = '<tr><td colspan="2" style="text-align: center; padding: 20px;">No data found</td></tr>';
                        return;
                    }
                    
                    result.data.forEach(driver => {
                        const row = tbody.insertRow();
                        row.onclick = function() { selectDriver(driver.EmployeeNo, driver.FullName); };
                        row.style.cursor = 'pointer';
                        row.innerHTML = `
                            <td>${driver.EmployeeNo || ''}</td>
                            <td>${driver.FullName || ''}</td>
                        `;
                    });
                }
            } catch (error) {
                console.error('Error loading driver data:', error);
            }
        }

        function closeDriverLookup() {
            document.getElementById('driverModal').style.display = 'none';
            ModalHistory.removeFromStack('driverModal');
            clearDriverSearch();
            document.body.classList.remove('modal-open');
        }

        function selectDriver(id, driverName) {
            document.getElementById('driverInput').value = driverName;
            closeDriverLookup();
            markFormChanged();
        }

        function clearDriverSearch() {
            document.getElementById('driverSearch').value = '';
            filterDrivers();
        }

        async function filterDrivers() {
            const searchValue = document.getElementById('driverSearch').value;
            await loadDriverData(searchValue);
        }

        let sortDriverDirection = [true, true];
        function sortDriverTable(columnIndex) {
            const table = document.getElementById('driverTable');
            const tbody = table.getElementsByTagName('tbody')[0];
            const rows = Array.from(tbody.getElementsByTagName('tr'));
            
            rows.sort((a, b) => {
                const aText = a.getElementsByTagName('td')[columnIndex].textContent.trim().toLowerCase();
                const bText = b.getElementsByTagName('td')[columnIndex].textContent.trim().toLowerCase();
                
                if (sortDriverDirection[columnIndex]) {
                    return aText > bText ? 1 : -1;
                } else {
                    return aText < bText ? 1 : -1;
                }
            });
            
            sortDriverDirection[columnIndex] = !sortDriverDirection[columnIndex];
            
            while (tbody.firstChild) {
                tbody.removeChild(tbody.firstChild);
            }
            rows.forEach(row => tbody.appendChild(row));
        }

        // ========== ITEM LOOKUP ==========
        function openItemLookup() {
            document.getElementById('itemModal').style.display = 'flex';
            ModalHistory.pushModalState('itemModal', 'modal');
            document.getElementById('itemSearch').focus();
            updateSelectedCount();
            document.body.classList.add('modal-open');
        }

        function closeItemLookup() {
            document.getElementById('itemModal').style.display = 'none';
            ModalHistory.removeFromStack('itemModal');
            clearItemSearch();
            // Uncheck all checkboxes
            const checkboxes = document.querySelectorAll('.item-checkbox');
            checkboxes.forEach(cb => cb.checked = false);
            document.body.classList.remove('modal-open');
        }

        function clearItemSearch() {
            document.getElementById('itemSearch').value = '';
            filterItems();
        }

        function filterItems() {
            const searchValue = document.getElementById('itemSearch').value.toLowerCase();
            const table = document.getElementById('itemSelectionTable');
            const rows = table.getElementsByTagName('tbody')[0].getElementsByTagName('tr');

            for (let i = 0; i < rows.length; i++) {
                const cells = rows[i].getElementsByTagName('td');
                let found = false;
                
                for (let j = 1; j < cells.length; j++) { // Skip checkbox column
                    const cellText = cells[j].textContent || cells[j].innerText;
                    if (cellText.toLowerCase().indexOf(searchValue) > -1) {
                        found = true;
                        break;
                    }
                }
                
                rows[i].style.display = found ? '' : 'none';
            }
        }

        function choiceAllItems() {
            const checkboxes = document.querySelectorAll('.item-checkbox');
            const visibleCheckboxes = Array.from(checkboxes).filter(cb => {
                return cb.closest('tr').style.display !== 'none';
            });
            
            const allChecked = visibleCheckboxes.every(cb => cb.checked);
            visibleCheckboxes.forEach(cb => cb.checked = !allChecked);
            updateSelectedCount();
        }

        function updateSelectedCount() {
            const checkboxes = document.querySelectorAll('.item-checkbox:checked');
            document.getElementById('selectedCount').textContent = `Selected: ${checkboxes.length} items`;
        }

        // Update count when checkbox changes
        document.addEventListener('change', function(e) {
            if (e.target.classList.contains('item-checkbox')) {
                updateSelectedCount();
            }
        });

        let sortItemDirection = [true, true, true, true, true];
        function sortItemTable(columnIndex) {
            const table = document.getElementById('itemSelectionTable');
            const tbody = table.getElementsByTagName('tbody')[0];
            const rows = Array.from(tbody.getElementsByTagName('tr'));
            
            rows.sort((a, b) => {
                const aText = a.getElementsByTagName('td')[columnIndex].textContent.trim().toLowerCase();
                const bText = b.getElementsByTagName('td')[columnIndex].textContent.trim().toLowerCase();
                
                if (sortItemDirection[columnIndex]) {
                    return aText > bText ? 1 : -1;
                } else {
                    return aText < bText ? 1 : -1;
                }
            });
            
            sortItemDirection[columnIndex] = !sortItemDirection[columnIndex];
            
            while (tbody.firstChild) {
                tbody.removeChild(tbody.firstChild);
            }
            rows.forEach(row => tbody.appendChild(row));
        }

        // Add new row to item table
        function addNewRow(button) {
            openStockRMLookup();
        }

        // Delete row from item table
        async function deleteRow(button) {
            const confirmed = await customConfirm(
                'Are you sure you want to <strong>delete this row</strong>?',
                'Delete Row'
            );
            if (confirmed) {
                button.closest('tr').remove();
                markFormChanged();
            }
        }

        async function addSelectedItems() {
            const checkboxes = document.querySelectorAll('.item-checkbox:checked');
            if (checkboxes.length === 0) {
                await customAlert('Please select at least <strong>one item</strong>!', 'No Item Selected');
                return;
            }

            const tbody = document.getElementById('itemTableBody');

            checkboxes.forEach((checkbox) => {
                const itemCode = checkbox.dataset.itemcode;
                const itemName = checkbox.dataset.itemname;
                const docPo = checkbox.dataset.docpo || '';

                const newRow = tbody.insertRow();
                newRow.className = 'hover:bg-gray-50 transition-colors';
                newRow.innerHTML = `
                    <td class="px-3 py-2 text-center border-r border-gray-200"><button class="btn-icon-table" onclick="openStockRMLookup()" title="Add Item from Stock RM"><svg class="w-3.5 h-3.5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg></button></td>
                    <td class="px-3 py-2 text-center border-r border-gray-200"><button class="btn-icon-table delete-btn" onclick="deleteRow(this)" title="Delete Row"><svg class="w-3.5 h-3.5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button></td>
                    <td class="px-3 py-2 text-center border-r border-gray-200"><input type="checkbox" class="cursor-pointer w-4 h-4 text-blue-600 rounded border-gray-300 focus:ring-blue-500"></td>
                    <td class="px-3 py-2 border-r border-gray-200"><input type="text" class="table-input w-full" value="" placeholder="Job Order"></td>
                    <td class="px-3 py-2 text-center border-r border-gray-200"><span class="text-blue-600 font-medium">${itemCode}</span></td>
                    <td class="px-3 py-2 border-r border-gray-200"><span class="text-gray-700">${itemName}</span></td>
                    <td class="px-3 py-2 text-center border-r border-gray-200"><span class="text-gray-600">--</span></td>
                    <td class="px-3 py-2 border-r border-gray-200"><input type="number" class="table-input w-full text-right" value="1.00" step="1.00" min="0"></td>
                    <td class="px-3 py-2 text-center border-r border-gray-200"><span class="text-gray-700">Pcs</span></td>
                    <td class="px-3 py-2"><input type="text" class="table-input w-full" placeholder="Add remark..."></td>
                `;
            });

            closeItemLookup();
            markFormChanged();
            await customAlert(
                `<strong>${checkboxes.length} item(s)</strong> added successfully!`,
                'Items Added'
            );
        }

        async function removeItem(button) {
            const confirmed = await customConfirm(
                'Remove this item?',
                'Remove Item'
            );
            if (confirmed) {
                const row = button.closest('tr');
                row.remove();
                markFormChanged();
            }
        }

        // Update link tombol Excel berdasarkan mode (list atau detail)
        function updateExcelButton(docNo = null) {
            const btnExcel = document.getElementById('btnExcelDetail');
            const btnExcelMobile = document.getElementById('btnExcelDetailMobile');
            
            if (docNo) {
                // Mode detail - export detail items dari dokumen tertentu
                const url = `/material/issued/export-detail/${docNo}`;
                if (btnExcel) btnExcel.href = url;
                if (btnExcelMobile) btnExcelMobile.href = url;
            } else {
                // Mode list - export semua dokumen
                const isDesktop = window.innerWidth >= 768;
                const dateFrom = isDesktop 
                    ? document.getElementById('dateFromDesktop')?.value 
                    : document.getElementById('dateFromMobile')?.value || '';
                const dateTo = isDesktop 
                    ? document.getElementById('dateToDesktop')?.value 
                    : document.getElementById('dateToMobile')?.value || '';
                const search = document.getElementById('searchInput')?.value || '';
                
                const params = new URLSearchParams();
                if (search) params.append('search', search);
                if (dateFrom) params.append('date_from', dateFrom);
                if (dateTo) params.append('date_to', dateTo);
                
                const url = `/material/issued/export?${params.toString()}`;
                if (btnExcel) btnExcel.href = url;
                if (btnExcelMobile) btnExcelMobile.href = url;
            }
        }

        function exportItemsExcel() {
            alert('Exporting items to Excel...\n(Simulasi Export Data)');
        }

        // Toggle Detail Row Function
        async function toggleDetail(event, trxUid) {
            try {
                if (event) {
                    event.stopPropagation();
                    event.preventDefault();
                }
                
                const detailRow = document.getElementById('detail-' + trxUid);
                const expandBtn = event ? event.currentTarget : null;
                const icon = expandBtn ? expandBtn.querySelector('.icon-expand') : null;
                
                if (!detailRow) {
                    console.error('Detail row not found for TRX_UID:', trxUid);
                    return;
                }
                
                if (detailRow.style.display === 'none' || detailRow.style.display === '') {
                    // Show detail
                    detailRow.style.display = 'table-row';
                    if (expandBtn) expandBtn.classList.add('expanded');
                    
                    // Load detail items if not already loaded
                    const container = detailRow.querySelector('.detail-container');
                    
                    if (!container) {
                        console.error('.detail-container not found!');
                        return;
                    }
                    
                    const loadingDiv = container.querySelector('.loading-detail');
                
                    if (loadingDiv) {
                        try {
                            const url = `/material/issued/detail-items/${trxUid}`;
                            const response = await fetch(url);
                            const result = await response.json();
                            
                            if (result.success && result.items.length > 0) {
                            let tableHtml = `
                                <div class="overflow-x-auto border border-gray-300 rounded-lg">
                                <table class="w-full text-xs border-collapse" id="detailTable-${trxUid}">
                                    <thead class="bg-gray-100 border-b-2 border-gray-300">
                                        <tr class="border-b border-gray-300">
                                            <th class="px-2 py-2 text-left font-semibold text-gray-700 border-r border-gray-200 whitespace-nowrap">TRX_UID</th>
                                            <th class="px-2 py-2 text-center font-semibold text-gray-700 border-r border-gray-200 whitespace-nowrap">TRX_Date</th>
                                            <th class="px-2 py-2 text-left font-semibold text-gray-700 border-r border-gray-200 whitespace-nowrap">Item Code</th>
                                            <th class="px-2 py-2 text-left font-semibold text-gray-700 border-r border-gray-200 whitespace-nowrap">Item Name</th>
                                            <th class="px-2 py-2 text-left font-semibold text-gray-700 border-r border-gray-200 whitespace-nowrap">Brand</th>
                                            <th class="px-2 py-2 text-right font-semibold text-gray-700 border-r border-gray-200 whitespace-nowrap">Qty Out</th>
                                            <th class="px-2 py-2 text-center font-semibold text-gray-700 border-r border-gray-200 whitespace-nowrap">Unit Out</th>
                                            <th class="px-2 py-2 text-left font-semibold text-gray-700 border-r border-gray-200 whitespace-nowrap">Line Remark</th>
                                            <th class="px-2 py-2 text-center font-semibold text-gray-700 border-r border-gray-200 whitespace-nowrap">Last Doc Status</th>
                                            <th class="px-2 py-2 text-center font-semibold text-gray-700 border-r border-gray-200 whitespace-nowrap">Period</th>
                                            <th class="px-2 py-2 text-center font-semibold text-gray-700 whitespace-nowrap">Dept Id From</th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white divide-y divide-gray-200">`;
                            
                            result.items.forEach((item, index) => {
                                // Map status badge berdasarkan LastDocStatus
                                let statusBadge = '';
                                let statusText = '';
                                if (item.LastDocStatus == 1) {
                                    statusBadge = '<span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-700 border border-green-200">Open Data</span>';
                                    statusText = '1';
                                } else if (item.LastDocStatus == 3) {
                                    statusBadge = '<span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-700 border border-blue-200">Dept Verified</span>';
                                    statusText = '3';
                                } else {
                                    statusBadge = '<span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-700 border border-gray-200">Unknown</span>';
                                    statusText = item.LastDocStatus || '-';
                                }
                                
                                // Format TRX_Date
                                let trxDate = '-';
                                if (item.TRX_Date) {
                                    try {
                                        const date = new Date(item.TRX_Date);
                                        trxDate = date.toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' });
                                    } catch (e) {
                                        trxDate = item.TRX_Date;
                                    }
                                }
                                
                                tableHtml += `
                                    <tr class="hover:bg-gray-50 transition-colors">
                                        <td class="px-2 py-2 border-r border-gray-200 text-gray-600 whitespace-nowrap">${item.TRX_UID || '-'}</td>
                                        <td class="px-2 py-2 text-center border-r border-gray-200 text-gray-600 whitespace-nowrap">${trxDate}</td>
                                        <td class="px-2 py-2 border-r border-gray-200 whitespace-nowrap"><span class="font-medium text-gray-900">${item.ItemCode || '-'}</span></td>
                                        <td class="px-2 py-2 border-r border-gray-200 text-gray-700" style="max-width: 250px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;" title="${item.ItemName || '-'}">${item.ItemName || '-'}</td>
                                        <td class="px-2 py-2 border-r border-gray-200 text-gray-600 whitespace-nowrap">${item.Brand || '--'}</td>
                                        <td class="px-2 py-2 text-right border-r border-gray-200 font-medium text-gray-900 whitespace-nowrap">${parseFloat(item.QtyOut || 0).toFixed(0)}</td>
                                        <td class="px-2 py-2 text-center border-r border-gray-200 text-gray-700 whitespace-nowrap">${item.UnitContent || 'Pcs'}</td>
                                        <td class="px-2 py-2 border-r border-gray-200 text-gray-600" style="max-width: 200px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;" title="${item.LineRemark || '-'}">${item.LineRemark || '-'}</td>
                                        <td class="px-2 py-2 text-center border-r border-gray-200 whitespace-nowrap">${statusText}</td>
                                        <td class="px-2 py-2 text-center border-r border-gray-200 text-gray-700 whitespace-nowrap">${item.Period || '-'}</td>
                                        <td class="px-2 py-2 text-center text-gray-700 whitespace-nowrap">${item.DeptIdFrom || '-'}</td>
                                    </tr>`;
                            });
                            
                            tableHtml += `
                                    </tbody>
                                </table>
                                </div>`;
                            
                            container.innerHTML = tableHtml;
                        } else {
                            container.innerHTML = `
                                <div class="flex flex-col items-center justify-center py-8">
                                    <svg class="w-16 h-16 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                                    </svg>
                                    <p class="mt-3 text-gray-500 font-medium">No detail items found</p>
                                </div>`;
                        }
                    } catch (error) {
                        console.error('Error loading detail items:', error);
                        container.innerHTML = `
                            <div class="flex flex-col items-center justify-center py-8">
                                <svg class="w-16 h-16 text-red-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <p class="mt-3 text-red-600 font-medium">Failed to load details. Please try again.</p>
                            </div>`;
                    }
                }
            } else {
                // Hide detail
                detailRow.style.display = 'none';
                if (expandBtn) expandBtn.classList.remove('expanded');
            }
        } catch (error) {
            console.error('Error in toggleDetail:', error);
        }
    }

        // Track detail changes
        const detailChanges = {};
        
        function markDetailChanged(trxUid, index, field, value) {
            if (!detailChanges[trxUid]) {
                detailChanges[trxUid] = {};
            }
            if (!detailChanges[trxUid][index]) {
                detailChanges[trxUid][index] = {};
            }
            detailChanges[trxUid][index][field] = value;
        }

        // Sort detail table
        const detailSortDirections = {};
        
        function sortDetailTable(trxUid, columnIndex) {
            const table = document.getElementById('detailTable-' + trxUid);
            if (!table) return;
            
            const tbody = table.getElementsByTagName('tbody')[0];
            const rows = Array.from(tbody.getElementsByTagName('tr'));
            
            // Initialize sort direction for this table if not exists
            if (!detailSortDirections[trxUid]) {
                detailSortDirections[trxUid] = {};
            }
            if (detailSortDirections[trxUid][columnIndex] === undefined) {
                detailSortDirections[trxUid][columnIndex] = true;
            }
            
            // Sort rows
            rows.sort((a, b) => {
                let aValue, bValue;
                const aCells = a.getElementsByTagName('td');
                const bCells = b.getElementsByTagName('td');
                
                // For editable columns (8, 9, 10), get value from input
                if (columnIndex >= 8 && columnIndex <= 10) {
                    const aInput = aCells[columnIndex].querySelector('input');
                    const bInput = bCells[columnIndex].querySelector('input');
                    aValue = aInput ? aInput.value.trim().toLowerCase() : '';
                    bValue = bInput ? bInput.value.trim().toLowerCase() : '';
                } else {
                    aValue = aCells[columnIndex].textContent.trim().toLowerCase();
                    bValue = bCells[columnIndex].textContent.trim().toLowerCase();
                }
                
                // Try to compare as numbers if possible
                const aNum = parseFloat(aValue);
                const bNum = parseFloat(bValue);
                
                if (!isNaN(aNum) && !isNaN(bNum)) {
                    return detailSortDirections[trxUid][columnIndex] ? aNum - bNum : bNum - aNum;
                } else {
                    if (detailSortDirections[trxUid][columnIndex]) {
                        return aValue > bValue ? 1 : -1;
                    } else {
                        return aValue < bValue ? 1 : -1;
                    }
                }
            });
            
            // Toggle direction for next click
            detailSortDirections[trxUid][columnIndex] = !detailSortDirections[trxUid][columnIndex];
            
            // Clear and re-append sorted rows
            while (tbody.firstChild) {
                tbody.removeChild(tbody.firstChild);
            }
            rows.forEach(row => tbody.appendChild(row));
        }
    
// Pastikan fungsi tersedia di global scope
window.openDetail = openDetail;
window.toggleDetail = toggleDetail;
window.doSearch = doSearch;
window.filterByDate = filterByDate;
window.handleBack = handleBack;
window.handleSave = handleSave;
window.handleCancel = handleCancel;
window.openCustomerLookup = openCustomerLookup;
window.closeCustomerLookup = closeCustomerLookup;
window.closeCustomerModal = closeCustomerLookup; // Alias for ModalHistoryManager
window.openVehicleLookup = openVehicleLookup;
window.closeVehicleLookup = closeVehicleLookup;
window.closeVehicleModal = closeVehicleLookup; // Alias for ModalHistoryManager
window.openDriverLookup = openDriverLookup;
window.closeDriverLookup = closeDriverLookup;
window.closeDriverModal = closeDriverLookup; // Alias for ModalHistoryManager
window.openItemLookup = openItemLookup;
window.closeItemLookup = closeItemLookup;
window.closeItemModal = closeItemLookup; // Alias for ModalHistoryManager
window.closeCustomAlert = closeCustomAlert;
window.showDynamicLoading = showDynamicLoading;
window.hideDynamicLoading = hideDynamicLoading;
window.updateLoadingMessage = updateLoadingMessage;
window.toggleDocTypeDropdown = toggleDocTypeDropdown;
window.selectDocumentType = selectDocumentType;
window.openDetailWithDocType = openDetailWithDocType;

// ===== Fungsi Stock RM Lookup =====
let stockRMData = [];
let selectedStockRMItems = new Set();

// Fungsi Helper - Tampilkan Custom Alert
function showCustomAlert(message, type = 'info') {
    // Use existing customAlert function
    customAlert(message, type === 'success' ? 'Success' : type === 'warning' ? 'Warning' : 'Alert');
}

// Fungsi Helper - Tambah Item ke Tabel Detail
function addItemToDetailTable(item) {
    const tbody = document.getElementById('itemTableBody');
    if (!tbody) {
        console.error('Item table body not found');
        return;
    }
    
    // Create new row
    const tr = document.createElement('tr');
    tr.className = 'border-b border-gray-200 hover:bg-gray-50';
    
    const lineUid = item.LINE_UID || item.LineUID || generateUID();
    tr.dataset.lineUid = lineUid;
    
    // Store UOM content ID as UOM Out ID
    // Stock RM returns: UomContent=ID, UnitContent=Name
    tr.dataset.uomOutId = item.UomContent || item.UomOutId || item.UomOut || item.UnitId || 1;
    
    tr.innerHTML = `
        <td class="px-3 py-2.5 text-center border-r border-gray-200"><button type="button" class="p-1.5 rounded-md hover:bg-blue-100 text-blue-600 transition-all duration-200" onclick="event.stopPropagation(); openStockRMLookup()" title="Add Item from Stock RM"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg></button></td>
        <td class="px-3 py-2.5 text-center border-r border-gray-200"><button type="button" class="delete-btn p-1.5 rounded-md hover:bg-red-100 text-red-600 transition-all duration-200" onclick="event.stopPropagation(); deleteRow(this)" title="Delete Row"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg></button></td>
        <td class="px-3 py-2 border-r border-gray-200"><input type="text" class="table-input w-full" value="" placeholder="Job Order"></td>
        <td class="px-3 py-2 text-center border-r border-gray-200"><span class="text-blue-600 font-medium">${item.ItemCode || ''}</span></td>
        <td class="px-3 py-2 border-r border-gray-200"><span class="text-gray-700">${item.ItemName || ''}</span></td>
        <td class="px-3 py-2 text-center border-r border-gray-200"><span class="text-gray-600">${item.Brand || '--'}</span></td>
        <td class="px-3 py-2 border-r border-gray-200"><input type="number" class="table-input w-full text-right" value="1" step="1" min="1" max="${item.StockContent || 999999}" onchange="if(this.value > ${item.StockContent || 999999}) { this.value = ${item.StockContent || 999999}; customAlert('Quantity cannot exceed available stock (' + ${item.StockContent || 999999} + ')', 'Warning'); }"></td>
        <td class="px-3 py-2 text-center border-r border-gray-200"><span class="text-gray-700">${item.UnitContent || 'Pcs'}</span></td>
        <td class="px-3 py-2"><input type="text" class="table-input w-full" value="" placeholder="Add remark..."></td>
    `;
    
    tbody.appendChild(tr);
}

// Fungsi Helper - Generate UID
function generateUID() {
    return 'UID-' + Date.now() + '-' + Math.random().toString(36).substr(2, 9);
}

// Buka Modal Stock RM
async function openStockRMLookup() {
    const modal = document.getElementById('stockRMModal');
    if (!modal) {
        console.error('Stock RM Modal not found');
        return;
    }
    
    modal.style.display = 'flex';
    ModalHistory.pushModalState('stockRMModal', 'modal');
    selectedStockRMItems.clear();
    updateStockRMSelectedCount();
    
    // Load stock data
    await loadStockRMData();
}

// Tutup Modal Stock RM
function closeStockRMLookup() {
    const modal = document.getElementById('stockRMModal');
    if (modal) {
        modal.style.display = 'none';
        ModalHistory.removeFromStack('stockRMModal');
        selectedStockRMItems.clear();
        updateStockRMSelectedCount();
    }
}

// Muat Data Stock RM dari API
async function loadStockRMData(search = '') {
    try {
        const tbody = document.getElementById('stockRMTableBody');
        if (!tbody) return;
        
        // Show loading
        tbody.innerHTML = `
            <tr>
                <td colspan="13" class="px-4 py-8 text-center text-gray-400">
                    <div class="flex items-center justify-center gap-2">
                        <svg class="animate-spin h-5 w-5 text-blue-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <span>Loading stock data...</span>
                    </div>
                </td>
            </tr>`;
        
        const url = window.APP_ROUTES.materialIssuedStockRM + '?search=' + encodeURIComponent(search);
        const response = await fetch(url, {
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            }
        });
        
        if (!response.ok) {
            throw new Error(`HTTP ${response.status}: ${response.statusText}`);
        }
        
        const result = await response.json();
        
        if (result.success && result.data && result.data.length > 0) {
            stockRMData = result.data;
            renderStockRMTable(stockRMData);
        } else {
            
            const searchKeyword = result.search_keyword || search;
            const noDataMessage = searchKeyword && searchKeyword.trim() !== '' 
                ? `No items found matching "${searchKeyword}"`
                : 'No stock data available';
            
            tbody.innerHTML = `
                <tr>
                    <td colspan="13" class="px-4 py-12 text-center text-gray-400">
                        <div class="flex flex-col items-center justify-center gap-3">
                            <svg class="w-16 h-16 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                            </svg>
                            <p class="text-sm font-medium text-gray-500">${noDataMessage}</p>
                            <p class="text-xs text-gray-400">Try adjusting your search criteria or click "Clear" to see all items</p>
                        </div>
                    </td>
                </tr>`;
        }
    } catch (error) {
        console.error('Error loading Stock RM data:', error);
        const tbody = document.getElementById('stockRMTableBody');
        if (tbody) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="13" class="px-4 py-8 text-center text-red-500">
                        <div class="flex flex-col items-center justify-center gap-2">
                            <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <p class="font-medium">Failed to load stock data</p>
                            <p class="text-xs text-gray-500">${error.message}</p>
                        </div>
                    </td>
                </tr>`;
        }
    }
}

function renderStockRMTable(data) {
    const tbody = document.getElementById('stockRMTableBody');
    if (!tbody) return;
    
    if (!data || data.length === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="13" class="px-4 py-12 text-center text-gray-400">No data available</td>
            </tr>`;
        updateStockTotals(0, 0);
        return;
    }
    
    let totalStockPack = 0;
    let totalStockContent = 0;
    
    // Filter out items with 0 stock content
    const validData = data.filter(item => parseFloat(item.StockContent || 0) > 0);
    
    if (validData.length === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="13" class="px-4 py-12 text-center text-gray-400">No items with available stock</td>
            </tr>`;
        updateStockTotals(0, 0);
        return;
    }
    
    tbody.innerHTML = validData.map((item, index) => {
        const rowClass = index % 2 === 0 ? 'bg-white hover:bg-blue-50' : 'bg-gray-50 hover:bg-blue-50';
        // Ensure LineUID exists - handle multiple possible field names from API
        let lineUid = item.LINE_UID || item.LineUID || item.Line_UID || Str.uuid?.() || `item-${index}-${item.ItemCode}`;
        
        // Store in item object for consistency
        item.LineUID = lineUid;
        
        const isSelected = selectedStockRMItems.has(lineUid);
        
        // SP_Cari_StockRM Series 275 returns (verified):
        // StockPack, StockContent, UnitPack (text), UnitContent (text), UomPack (numeric), UomContent (numeric)
        const stockPack = parseFloat(item.StockPack || 0);
        const stockContent = parseFloat(item.StockContent || 0);
        
        // UnitPack and UnitContent are already TEXT from SP ("Pcs", "Mtr", "Unit", etc)
        const unitPack = item.UnitPack || 'Pcs';
        const unitContent = item.UnitContent || 'Pcs';
        
        // UomPack and UomContent are numeric IDs
        const uomPack = item.UomPack || '';
        const uomContent = item.UomContent || '';
        
        // ItemGroup and ItemType
        const itemGroup = item.ItemGroup || '';
        const itemType = item.ItemType || '';
        
        // Brand (desktop shows '--' for empty)
        const brand = (item.Brand && item.Brand.trim() !== '' && item.Brand !== '--') ? item.Brand : '--';
        
        // Add to totals (backend already filtered out unlimited items)
        totalStockPack += stockPack;
        totalStockContent += stockContent;
        
        return `
            <tr class="${rowClass} transition-colors cursor-pointer" 
                data-line-uid="${lineUid}"
                onclick="toggleStockRMSelection('${lineUid}')">
                <td class="px-2 py-1.5 text-center border border-gray-200" onclick="event.stopPropagation()">
                    <input type="checkbox" ${isSelected ? 'checked' : ''} 
                           class="rounded border-gray-300 text-blue-600 focus:ring-blue-500 cursor-pointer"
                           data-line-uid="${lineUid}"
                           onchange="toggleStockRMSelection('${lineUid}')"
                           onclick="event.stopPropagation()">
                </td>
                <td class="px-2 py-1.5 text-center font-medium text-gray-700 border border-gray-200">${item.ItemCode || ''}</td>
                <td class="px-2 py-1.5 text-left text-gray-700 border border-gray-200">${item.ItemName || ''}</td>
                <td class="px-2 py-1.5 text-center text-gray-700 border border-gray-200">${brand}</td>
                <td class="px-2 py-1.5 text-right text-gray-700 border border-gray-200">${stockPack.toFixed(0)}</td>
                <td class="px-2 py-1.5 text-center text-gray-600 border border-gray-200">${unitPack}</td>
                <td class="px-2 py-1.5 text-right text-gray-700 border border-gray-200">${stockContent.toFixed(0)}</td>
                <td class="px-2 py-1.5 text-center text-gray-600 border border-gray-200">${unitContent}</td>
                <td class="px-2 py-1.5 text-center text-gray-600 border border-gray-200">${uomPack}</td>
                <td class="px-2 py-1.5 text-center text-gray-600 border border-gray-200">${uomContent}</td>
                <td class="px-2 py-1.5 text-center text-gray-600 border border-gray-200">${itemGroup}</td>
                <td class="px-2 py-1.5 text-center text-gray-600 border border-gray-200">${itemType}</td>
                <td class="px-2 py-1.5 text-center text-xs text-gray-400 border border-gray-200">${lineUid}</td>
            </tr>`;
    }).join('');
    
    updateStockTotals(totalStockPack, totalStockContent);
}

// Update Total Stock
function updateStockTotals(totalPack, totalContent) {
    const totalPackElement = document.getElementById('totalStockPack');
    const totalContentElement = document.getElementById('totalStockContent');
    
    if (totalPackElement) {
        // Format with thousand separator
        totalPackElement.textContent = totalPack.toLocaleString('en-US', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    }
    if (totalContentElement) {
        // Format with thousand separator
        totalContentElement.textContent = totalContent.toLocaleString('en-US', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    }
}

// Toggle Pilihan Stock RM
function toggleStockRMSelection(lineUid) {
    if (!lineUid || lineUid.trim() === '') {
        console.warn('Invalid lineUid:', lineUid);
        return;
    }
    
    // Toggle selection in Set
    if (selectedStockRMItems.has(lineUid)) {
        selectedStockRMItems.delete(lineUid);
    } else {
        selectedStockRMItems.add(lineUid);
    }
    
    // Update checkbox state and re-render table to reflect changes
    updateStockRMSelectedCount();
    renderStockRMTable(stockRMData);
    
    // Update checkbox visually
    const checkbox = document.querySelector(`input[data-line-uid="${lineUid}"]`);
    if (checkbox) {
        checkbox.checked = selectedStockRMItems.has(lineUid);
    }
}

// Pilih Semua Stock RM
function selectAllStockRM() {
    if (selectedStockRMItems.size === stockRMData.length) {
        // Unselect all
        selectedStockRMItems.clear();
    } else {
        // Select all
        stockRMData.forEach(item => {
            const lineUid = item.LINE_UID || item.LineUID || '';
            if (lineUid) {
                selectedStockRMItems.add(lineUid);
            }
        });
    }
    
    updateStockRMSelectedCount();
    renderStockRMTable(stockRMData);
}

// Update Jumlah Item Terpilih
function updateStockRMSelectedCount() {
    const countElement = document.getElementById('stockRMSelectedCount');
    if (countElement) {
        const count = selectedStockRMItems.size;
        countElement.innerHTML = `Selected: <strong class="text-blue-500">${count}</strong> items`;
    }
}

// Filter Stock RM
async function filterStockRM() {
    const searchInput = document.getElementById('stockRMSearch');
    const search = searchInput ? searchInput.value.trim() : '';
    
    // Show user feedback that search is being performed
    const tbody = document.getElementById('stockRMTableBody');
    if (tbody) {
        tbody.innerHTML = `
            <tr>
                <td colspan="13" class="px-4 py-8 text-center text-blue-500">
                    <div class="flex items-center justify-center gap-2">
                        <svg class="animate-spin h-5 w-5 text-blue-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <span>Searching for "${search}"...</span>
                    </div>
                </td>
            </tr>`;
    }
    
    await loadStockRMData(search);
}

// Bersihkan Pencarian Stock RM
function clearStockRMSearch() {
    const searchInput = document.getElementById('stockRMSearch');
    if (searchInput) {
        searchInput.value = '';
    }
    const hideCheckbox = document.getElementById('hideUnlimitedStock');
    if (hideCheckbox) {
        hideCheckbox.checked = false;
    }
    
    loadStockRMData('');
}

// Tambahkan Stock RM Terpilih ke Detail Items
function addSelectedStockRM() {
    // Validate selection
    if (selectedStockRMItems.size === 0) {
        customAlert('Please <strong>select at least one item</strong> from the list by clicking on the item row or checking the checkbox!', 'No Item Selected');
        return;
    }
    
    // Get selected items data
    const selectedItems = stockRMData.filter(item => {
        const lineUid = item.LineUID || item.LINE_UID || '';
        return selectedStockRMItems.has(lineUid);
    });
    
    if (selectedItems.length === 0) {
        customAlert('Selected items not found in data. Please try again.', 'Error');
        return;
    }
    
    // Add to detail items table
    const tbody = document.getElementById('itemTableBody');
    if (!tbody) {
        console.error('Item table body not found');
        customAlert('Error: Item table not found on the page.', 'Error');
        return;
    }
    
    selectedItems.forEach(item => {
        addItemToDetailTable(item);
    });
    
    closeStockRMLookup();
    markFormChanged();
}

// Urutkan Tabel Stock RM
let stockRMSortDirection = {};
function sortStockRMTable(columnIndex) {
    if (stockRMSortDirection[columnIndex] === undefined) {
        stockRMSortDirection[columnIndex] = true;
    } else {
        stockRMSortDirection[columnIndex] = !stockRMSortDirection[columnIndex];
    }
    
    const ascending = stockRMSortDirection[columnIndex];
    const columnMap = ['', 'ItemCode', 'ItemName', 'Brand', 'StockPack', 'UnitPack', 'StockContent'];
    const field = columnMap[columnIndex];
    
    if (!field) return;
    
    stockRMData.sort((a, b) => {
        let valA = a[field] || '';
        let valB = b[field] || '';
        
        // Convert to numbers if numeric field
        if (['StockPack', 'StockContent'].includes(field)) {
            valA = parseFloat(valA) || 0;
            valB = parseFloat(valB) || 0;
        } else {
            valA = String(valA).toLowerCase();
            valB = String(valB).toLowerCase();
        }
        
        if (valA < valB) return ascending ? -1 : 1;
        if (valA > valB) return ascending ? 1 : -1;
        return 0;
    });
    
    stockRMSortDirection[columnIndex] = !ascending;
    renderStockRMTable(stockRMData);
}

// Tambahkan fungsi Stock RM ke global scope
window.openStockRMLookup = openStockRMLookup;
window.closeStockRMLookup = closeStockRMLookup;
window.closeStockRMModal = closeStockRMLookup; // Alias for ModalHistoryManager
window.filterStockRM = filterStockRM;
window.clearStockRMSearch = clearStockRMSearch;
window.selectRow = selectRow;
window.editSelectedRow = editSelectedRow;
window.openDetailWithStatusCheck = openDetailWithStatusCheck;
window.selectAllStockRM = selectAllStockRM;
window.addSelectedStockRM = addSelectedStockRM;
window.toggleStockRMSelection = toggleStockRMSelection;
window.sortStockRMTable = sortStockRMTable;
window.exportStockRMToExcel = exportStockRMToExcel;
window.showAttachmentInfo = showAttachmentInfo;

// Export Stock RM ke Excel
function exportStockRMToExcel() {
    showCustomAlert('Export to Excel feature will be implemented soon', 'info');
}

// Tampilkan Info Attachment
function showAttachmentInfo() {
    showCustomAlert('Attachment Show feature will be implemented soon', 'info');
}

// ===== Transaction Log Functions =====
let transactionLogData = [];

/**
 * Show transaction log modal for a specific document
 */
async function showTransactionLog(trxUid, docNo) {
    try {
        // Show modal with loading state
        document.getElementById('transactionLogModal').style.display = 'flex';
        ModalHistory.pushModalState('transactionLogModal', 'modal');
        document.body.classList.add('modal-open');

        // Set loading state
        const tbody = document.getElementById('transactionLogBody');
        tbody.innerHTML = `
            <tr>
                <td colspan="3" class="px-4 py-8 text-center text-gray-400">
                    <svg class="w-8 h-8 mx-auto mb-2 text-gray-300 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    Loading transaction log...
                </td>
            </tr>
        `;

        // Fetch transaction log from API
        const url = window.APP_ROUTES.materialIssuedTransactionLog.replace('__ID__', trxUid);

        const response = await fetch(url, {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Content-Type': 'application/json'
            }
        });

        const result = await response.json();

        if (!result.success) {
            throw new Error(result.message || 'Failed to fetch transaction log');
        }

        transactionLogData = result.data;

        // Populate table
        populateTransactionLog(transactionLogData);

    } catch (error) {
        console.error('❌ Error loading transaction log:', error);
        document.getElementById('transactionLogBody').innerHTML = `
            <tr>
                <td colspan="3" class="px-4 py-8 text-center text-red-600">
                    <svg class="w-8 h-8 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    ${error.message || 'Failed to load transaction log'}
                </td>
            </tr>
        `;
    }
}

/**
 * Populate transaction log table
 */
function populateTransactionLog(data) {
    const tbody = document.getElementById('transactionLogBody');

    if (!data || data.length === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="3" class="px-4 py-8 text-center text-gray-400">
                    <svg class="w-8 h-8 mx-auto mb-2 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                    </svg>
                    No transaction log found
                </td>
            </tr>
        `;
        return;
    }

    // Render rows
    tbody.innerHTML = data.map((log, index) => `
        <tr class="hover:bg-gray-50 transition-colors" data-index="${index}">
            <td class="px-3 py-2 text-left text-gray-700">${log.ActionWhat || '-'}</td>
            <td class="px-3 py-2 text-center text-gray-700">${log.ActionDate || '-'}</td>
            <td class="px-3 py-2 text-center text-gray-700">${log.ActionBy || '-'}</td>
        </tr>
    `).join('');
}

/**
 * Search transaction log
 */
function searchTransactionLog() {
    const searchTerm = document.getElementById('logSearchInput').value.toLowerCase().trim();
    
    if (!searchTerm) {
        populateTransactionLog(transactionLogData);
        return;
    }

    const filtered = transactionLogData.filter(log => {
        return (
            (log.ActionWhat || '').toLowerCase().includes(searchTerm) ||
            (log.ActionDate || '').toLowerCase().includes(searchTerm) ||
            (log.ActionBy || '').toLowerCase().includes(searchTerm)
        );
    });

    populateTransactionLog(filtered);

    // Highlight matching rows
    setTimeout(() => {
        document.querySelectorAll('#transactionLogBody tr').forEach(row => {
            row.classList.add('highlight');
        });
    }, 100);
}

/**
 * Clear search and show all logs
 */
function clearLogSearch() {
    document.getElementById('logSearchInput').value = '';
    populateTransactionLog(transactionLogData);
}

/**
 * Close transaction log modal
 */
function closeTransactionLogModal() {
    document.getElementById('transactionLogModal').style.display = 'none';
    ModalHistory.removeFromStack('transactionLogModal');
    document.body.classList.remove('modal-open');
    document.getElementById('logSearchInput').value = '';
    transactionLogData = [];
}

// Export transaction log functions to window
window.showTransactionLog = showTransactionLog;
window.populateTransactionLog = populateTransactionLog;
window.searchTransactionLog = searchTransactionLog;
window.clearLogSearch = clearLogSearch;
window.closeTransactionLogModal = closeTransactionLogModal;

document.addEventListener('DOMContentLoaded', function() {
    const fpFromMobile = flatpickr('#dateFromMobile', {
        dateFormat: 'Y-m-d',
        altInput: true,
        altFormat: 'd M Y',
        allowInput: true,
        onChange: function(selectedDates, dateStr, instance) {
            if(dateStr) fpToMobile.set('minDate', dateStr);
        }
    });

    const fpToMobile = flatpickr('#dateToMobile', {
        dateFormat: 'Y-m-d',
        altInput: true,
        altFormat: 'd M Y',
        allowInput: true,
        onChange: function(selectedDates, dateStr, instance) {
            if(dateStr) fpFromMobile.set('maxDate', dateStr);
        }
    });

    const fpFromDesktop = flatpickr('#dateFromDesktop', {
        dateFormat: 'Y-m-d',
        altInput: true,
        altFormat: 'd M Y',
        allowInput: true,
        onChange: function(selectedDates, dateStr, instance) {
            if(dateStr) fpToDesktop.set('minDate', dateStr);
        }
    });

    const fpToDesktop = flatpickr('#dateToDesktop', {
        dateFormat: 'Y-m-d',
        altInput: true,
        altFormat: 'd M Y',
        allowInput: true,
        onChange: function(selectedDates, dateStr, instance) {
            if(dateStr) fpFromDesktop.set('maxDate', dateStr);
        }
    });

    flatpickr('#docDateInput', { dateFormat: 'Y-m-d', altInput: true, altFormat: 'd M Y', allowInput: true });
});