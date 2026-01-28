/**
 * Material Issued - UI Helper Functions
 * 
 * This module provides:
 * - Field state management (disabled/enabled)
 * - Alert and confirmation dialogs
 * - Toast notifications
 * - Date filters
 * - Form change tracking
 * - Dropdown management
 */

import { state, documentTypes, log, warn } from './config.js';

// ================================
// FIELD STATE MANAGEMENT
// ================================

/**
 * Set field disabled state with consistent styling
 */
export function setFieldDisabled(fieldId, disabled) {
    const field = document.getElementById(fieldId);
    if (!field) {
        warn(`Field not found: ${fieldId}`);
        return;
    }
    
    field.disabled = disabled;
    
    if (disabled) {
        // Apply gray background and not-allowed cursor for disabled fields
        field.classList.remove('bg-white');
        field.classList.add('bg-gray-100', 'cursor-not-allowed');
        field.style.backgroundColor = '#f3f4f6';
        field.style.cursor = 'not-allowed';
    } else {
        // Apply white background and normal cursor for enabled fields
        field.classList.remove('bg-gray-100', 'cursor-not-allowed');
        field.classList.add('bg-white');
        field.style.backgroundColor = '#ffffff';
        field.style.cursor = field.tagName === 'SELECT' ? 'pointer' : 'text';
    }
}

/**
 * Set multiple fields disabled state
 */
export function setFieldsDisabled(fieldIds, disabled) {
    fieldIds.forEach(fieldId => setFieldDisabled(fieldId, disabled));
}

// ================================
// ALERT & CONFIRMATION DIALOGS
// ================================

/**
 * Show custom alert dialog
 */
export function customAlert(message, title = 'Alert') {
    return new Promise((resolve) => {
        const alertTitle = document.getElementById('alertTitle');
        const alertMessage = document.getElementById('alertMessage');
        const alertBtnCancel = document.getElementById('alertBtnCancel');
        const alertBtnOk = document.getElementById('alertBtnOk');
        const customAlertModal = document.getElementById('customAlert');
        
        if (!alertTitle || !alertMessage || !customAlertModal) {
            console.error('Alert elements not found, falling back to native alert');
            alert(message);
            resolve(true);
            return;
        }
        
        alertTitle.innerHTML = title;
        alertMessage.innerHTML = message;
        alertBtnCancel.style.display = 'none';
        alertBtnOk.textContent = 'OK';
        customAlertModal.style.display = 'flex';
        document.body.classList.add('modal-open');
        
        state.alertCallback = () => {
            resolve(true);
        };
    });
}

/**
 * Show custom confirmation dialog
 */
export function customConfirm(message, title = 'Confirmation') {
    return new Promise((resolve) => {
        const alertTitle = document.getElementById('alertTitle');
        const alertMessage = document.getElementById('alertMessage');
        const alertBtnCancel = document.getElementById('alertBtnCancel');
        const alertBtnOk = document.getElementById('alertBtnOk');
        const customAlertModal = document.getElementById('customAlert');
        
        if (!alertTitle || !alertMessage || !customAlertModal) {
            console.error('Alert elements not found, falling back to native confirm');
            resolve(window.confirm(message));
            return;
        }
        
        alertTitle.innerHTML = title;
        alertMessage.innerHTML = message;
        alertBtnCancel.style.display = 'inline-block';
        alertBtnOk.textContent = 'Yes';
        customAlertModal.style.display = 'flex';
        document.body.classList.add('modal-open');
        
        state.alertCallback = (result) => {
            resolve(result);
        };
    });
}

/**
 * Close custom alert/confirm dialog
 */
export function closeCustomAlert(result) {
    const customAlertModal = document.getElementById('customAlert');
    if (customAlertModal) {
        customAlertModal.style.display = 'none';
    }
    document.body.classList.remove('modal-open');
    
    if (state.alertCallback) {
        state.alertCallback(result);
        state.alertCallback = null;
    }
}

// Make closeCustomAlert global for onclick handlers
window.closeCustomAlert = closeCustomAlert;

// ================================
// TOAST NOTIFICATIONS
// ================================

/**
 * Show toast notification
 */
export function showCustomAlert(message, type = 'info') {
    const colors = {
        success: 'bg-green-500',
        error: 'bg-red-500',
        warning: 'bg-yellow-500',
        info: 'bg-blue-500'
    };
    
    const icons = {
        success: '✓',
        error: '✕',
        warning: '⚠',
        info: 'ℹ'
    };
    
    const notification = document.createElement('div');
    notification.className = `fixed top-4 right-4 ${colors[type]} text-white px-6 py-3 rounded-lg shadow-lg z-50 transition-all transform`;
    notification.innerHTML = `
        <div class="flex items-center gap-3">
            <span class="font-bold text-lg">${icons[type]}</span>
            <span>${message}</span>
            <button onclick="this.parentElement.parentElement.remove()" class="ml-2 text-white hover:text-gray-200 font-bold">
                ×
            </button>
        </div>
    `;
    document.body.appendChild(notification);
    
    // Fade in
    setTimeout(() => {
        notification.style.opacity = '1';
    }, 10);
    
    // Auto remove after 4 seconds
    setTimeout(() => {
        notification.style.opacity = '0';
        setTimeout(() => notification.remove(), 300);
    }, 4000);
}

// ================================
// DOCUMENT TYPE DROPDOWN
// ================================

/**
 * Toggle document type dropdown
 */
export function toggleDocTypeDropdown(event) {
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
        
        // Close dropdown when clicking outside
        setTimeout(() => {
            document.addEventListener('click', closeDropdownOnClickOutside);
        }, 100);
    } else {
        dropdown.classList.add('hidden');
        document.removeEventListener('click', closeDropdownOnClickOutside);
    }
}

/**
 * Close dropdown when clicking outside
 */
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

// Make toggleDocTypeDropdown global for onclick handlers
window.toggleDocTypeDropdown = toggleDocTypeDropdown;

// ================================
// DATE FILTERS
// ================================

/**
 * Filter data by date range
 */
export function filterByDate() {
    const dateFrom = document.getElementById('dateFrom')?.value;
    const dateTo = document.getElementById('dateTo')?.value;
    const search = document.getElementById('searchInput')?.value;
    
    const params = new URLSearchParams();
    if (dateFrom) params.append('date_from', dateFrom);
    if (dateTo) params.append('date_to', dateTo);
    if (search) params.append('search', search);
    
    const baseUrl = window.APP_ROUTES?.materialIssuedIndex || '/material/issued';
    window.location.href = baseUrl + '?' + params.toString();
}

/**
 * Perform search (alias for filterByDate)
 */
export function doSearch() {
    filterByDate();
}

// Make filter functions global for onclick handlers
window.filterByDate = filterByDate;
window.doSearch = doSearch;

// ================================
// FORM CHANGE TRACKING
// ================================

let originalFormData = {};

/**
 * Capture current form data as baseline
 */
export function captureFormData() {
    const itemTableBody = document.getElementById('itemTableBody');
    
    originalFormData = {
        shipTo: document.getElementById('shipToInput')?.value || '',
        vehicle: document.getElementById('vehicleInput')?.value || '',
        driver: document.getElementById('driverInput')?.value || '',
        remark: document.getElementById('remarkTextarea')?.value || '',
        itemCount: itemTableBody?.getElementsByTagName('tr').length || 0
    };
    
    state.isDirty = false;
    log('Form data captured:', originalFormData);
}

/**
 * Check if form has been changed
 */
export function checkFormChanged() {
    const itemTableBody = document.getElementById('itemTableBody');
    
    const currentData = {
        shipTo: document.getElementById('shipToInput')?.value || '',
        vehicle: document.getElementById('vehicleInput')?.value || '',
        driver: document.getElementById('driverInput')?.value || '',
        remark: document.getElementById('remarkTextarea')?.value || '',
        itemCount: itemTableBody?.getElementsByTagName('tr').length || 0
    };
    
    const changed = JSON.stringify(originalFormData) !== JSON.stringify(currentData);
    
    if (changed) {
        state.isDirty = true;
    }
    
    return changed;
}

/**
 * Mark form as changed
 */
export function markFormChanged() {
    state.isDirty = true;
    log('Form marked as changed');
}

// Make markFormChanged global for onchange handlers
window.markFormChanged = markFormChanged;

// ================================
// ROW SELECTION
// ================================

/**
 * Select row in grid
 */
export function selectRow(trxUid, docNo, status) {
    // Remove selection from all rows
    document.querySelectorAll('.row-selectable').forEach(row => {
        row.classList.remove('bg-blue-100', 'selected-row');
    });
    
    // Add selection to clicked row
    const selectedRow = document.getElementById('row-' + trxUid);
    if (selectedRow) {
        selectedRow.classList.add('bg-blue-100', 'selected-row');
    }
    
    // Save selected row data
    state.selectedRowTrxUid = trxUid;
    state.selectedRowDocNo = docNo;
    
    // Disable Edit button if status is Verified
    const btnEdit = document.getElementById('btn-edit');
    if (btnEdit) {
        const isVerified = status && (status.includes('Verified') || status.includes('verified'));
        
        if (isVerified) {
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
    
    log('Row selected:', { trxUid, docNo, status });
}

// Make selectRow global for onclick handlers
window.selectRow = selectRow;

// ================================
// VIEW MANAGEMENT
// ================================

/**
 * Toggle between list and detail views
 */
export function toggleViews(showDetail = false) {
    const viewList = document.getElementById('view-list');
    const viewDetail = document.getElementById('view-detail');
    const filterSection = document.getElementById('filter-search-section');
    
    if (!viewList || !viewDetail) {
        console.error('View elements not found');
        return;
    }
    
    if (showDetail) {
        viewList.style.display = 'none';
        viewDetail.style.display = 'flex';
        if (filterSection) filterSection.style.display = 'none';
    } else {
        viewList.style.display = 'block';
        viewDetail.style.display = 'none';
        if (filterSection) filterSection.style.display = 'block';
    }
}

// ================================
// UTILITY FUNCTIONS
// ================================

/**
 * Format number with thousand separator
 */
export function formatNumber(value, decimals = 2) {
    if (!value && value !== 0) return '';
    
    const num = parseFloat(value);
    if (isNaN(num)) return value;
    
    return num.toLocaleString('en-US', {
        minimumFractionDigits: decimals,
        maximumFractionDigits: decimals
    });
}

/**
 * Parse formatted number back to float
 */
export function parseFormattedNumber(value) {
    if (typeof value === 'number') return value;
    if (!value) return 0;
    
    // Remove thousand separators and parse
    return parseFloat(value.toString().replace(/,/g, '')) || 0;
}

/**
 * Format date to YYYY-MM-DD
 */
export function formatDate(date) {
    if (!date) return '';
    
    const d = new Date(date);
    if (isNaN(d.getTime())) return '';
    
    const year = d.getFullYear();
    const month = String(d.getMonth() + 1).padStart(2, '0');
    const day = String(d.getDate()).padStart(2, '0');
    
    return `${year}-${month}-${day}`;
}

/**
 * Get today's date in YYYY-MM-DD format
 */
export function getTodayDate() {
    return formatDate(new Date());
}
