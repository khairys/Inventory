/**
 * Material Issued - API Communication Module
 * 
 * This module handles all backend communication:
 * - Document CRUD operations
 * - Lookup/search endpoints
 * - Document number generation
 * - Export functions
 */

import { state, endpoints, log, error } from './config.js';
import { customAlert, showCustomAlert } from './ui-helpers.js';

// ================================
// HELPER FUNCTIONS
// ================================

/**
 * Get CSRF token from meta tag
 */
function getCsrfToken() {
    const token = document.querySelector('meta[name="csrf-token"]')?.content;
    if (!token) {
        console.error('CSRF token not found in page');
    }
    return token;
}

/**
 * Generic fetch wrapper with error handling
 */
async function fetchAPI(url, options = {}) {
    try {
        const defaultOptions = {
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': getCsrfToken(),
                ...options.headers
            }
        };

        const response = await fetch(url, { ...defaultOptions, ...options });
        const responseText = await response.text();
        
        let result;
        try {
            result = JSON.parse(responseText);
        } catch (parseError) {
            throw new Error(`Invalid JSON response: ${responseText.substring(0, 100)}`);
        }

        if (!response.ok) {
            throw new Error(result.message || `HTTP ${response.status}: ${response.statusText}`);
        }

        return result;
    } catch (err) {
        error('API Error:', err);
        throw err;
    }
}

// ================================
// DOCUMENT SERIES
// ================================

/**
 * Get available document series
 */
export async function getDocumentSeries() {
    try {
        const result = await fetchAPI(endpoints.documentSeries);
        
        if (result.success && result.series) {
            log('Document series loaded:', result.series.length);
            return result.series;
        }
        
        throw new Error(result.message || 'Failed to load document series');
    } catch (err) {
        await customAlert(`Failed to load document series: ${err.message}`, 'Error');
        return [];
    }
}

// ================================
// DEPARTMENTS
// ================================

/**
 * Load departments for dropdowns
 */
export async function loadDepartments() {
    try {
        const result = await fetchAPI(endpoints.departments);
        
        if (result.success && result.departments) {
            const toDeptSelect = document.getElementById('toDeptSelect');
            const fromDeptSelect = document.getElementById('fromDeptSelect');
            
            if (!toDeptSelect || !fromDeptSelect) {
                console.error('Department select elements not found');
                return;
            }
            
            // Clear existing options
            toDeptSelect.innerHTML = '<option value="">- Pilih Dept -</option>';
            fromDeptSelect.innerHTML = '<option value="">- Pilih Dept -</option>';
            
            // Add department options
            result.departments.forEach(dept => {
                const optionTo = document.createElement('option');
                optionTo.value = dept.Id;
                optionTo.textContent = `${dept.Department}${dept.Initial ? ' (' + dept.Initial + ')' : ''}`;
                toDeptSelect.appendChild(optionTo);
                
                const optionFrom = document.createElement('option');
                optionFrom.value = dept.Id;
                optionFrom.textContent = `${dept.Department}${dept.Initial ? ' (' + dept.Initial + ')' : ''}`;
                fromDeptSelect.appendChild(optionFrom);
                
                // Auto-select user's department in From Dept
                if (window.APP_USER && dept.Id == window.APP_USER.deptId) {
                    fromDeptSelect.value = dept.Id;
                }
            });
            
            log('Departments loaded:', result.departments.length);
            return result.departments;
        }
        
        throw new Error(result.message || 'Failed to load departments');
    } catch (err) {
        await customAlert('Failed to load departments. Please refresh the page.', 'Error');
        return [];
    }
}

// ================================
// SHIP TO (BUSINESS PARTNERS)
// ================================

/**
 * Search ship to (business partners)
 */
export async function searchShipTo(keyword = '') {
    try {
        const url = `${endpoints.shipTo}?search=${encodeURIComponent(keyword)}`;
        const result = await fetchAPI(url);
        
        if (result.success && result.data) {
            log('Ship to search results:', result.data.length);
            return result.data;
        }
        
        return [];
    } catch (err) {
        error('Failed to search ship to:', err);
        return [];
    }
}

// ================================
// VEHICLES
// ================================

/**
 * Search vehicles
 */
export async function searchVehicles(keyword = '') {
    try {
        const url = `${endpoints.vehicles}?search=${encodeURIComponent(keyword)}`;
        const result = await fetchAPI(url);
        
        if (result.success && result.data) {
            log('Vehicle search results:', result.data.length);
            return result.data;
        }
        
        return [];
    } catch (err) {
        error('Failed to search vehicles:', err);
        return [];
    }
}

// ================================
// DRIVERS
// ================================

/**
 * Search drivers
 */
export async function searchDrivers(keyword = '') {
    try {
        const url = `${endpoints.drivers}?search=${encodeURIComponent(keyword)}`;
        const result = await fetchAPI(url);
        
        if (result.success && result.data) {
            log('Driver search results:', result.data.length);
            return result.data;
        }
        
        return [];
    } catch (err) {
        error('Failed to search drivers:', err);
        return [];
    }
}

// ================================
// STOCK RM
// ================================

/**
 * Get Stock RM data
 */
export async function getStockRM(itemCode = '') {
    try {
        const url = `${endpoints.stockRM}?item_code=${encodeURIComponent(itemCode)}`;
        const result = await fetchAPI(url);
        
        if (result.success && result.data) {
            log('Stock RM data loaded:', result.data.length);
            return result.data;
        }
        
        return [];
    } catch (err) {
        error('Failed to load stock RM:', err);
        return [];
    }
}

/**
 * Search stock
 */
export async function searchStock(keyword = '') {
    try {
        const url = `${endpoints.searchStock}?search=${encodeURIComponent(keyword)}`;
        const result = await fetchAPI(url);
        
        if (result.success && result.data) {
            log('Stock search results:', result.data.length);
            return result.data;
        }
        
        return [];
    } catch (err) {
        error('Failed to search stock:', err);
        return [];
    }
}

// ================================
// DOCUMENT NUMBER GENERATION
// ================================

/**
 * Generate document number for a specific type
 */
export async function generateDocNoForType(docType) {
    try {
        const today = new Date();
        const dateStr = today.toISOString().split('T')[0];
        
        const docNoInput = document.getElementById('docNoInput');
        if (docNoInput) {
            docNoInput.value = 'Generating...';
            docNoInput.disabled = true;
        }
        
        const result = await fetchAPI(endpoints.generateDocNo, {
            method: 'POST',
            body: JSON.stringify({
                series: docType.series,
                type: docType.code,
                date: dateStr
            })
        });
        
        if (!result.success || !result.docNo || result.docNo.trim() === '') {
            throw new Error(result.message || 'DocNo is empty from server');
        }
        
        // Validate DocNo format (optional warning)
        const docNoPattern = /^[A-Z]+\.[A-Z]\.\d{2}-\d{4}$/;
        if (!docNoPattern.test(result.docNo)) {
            console.warn('DocNo format may be non-standard:', result.docNo);
        }
        
        // Set generated DocNo
        if (docNoInput) {
            docNoInput.value = result.docNo;
            docNoInput.disabled = false;
        }
        
        // Set doc date
        const docDateInput = document.getElementById('docDateInput');
        if (docDateInput) {
            docDateInput.value = dateStr;
        }
        
        log('DocNo generated:', result.docNo);
        return result.docNo;
        
    } catch (err) {
        // Clear the field on error
        const docNoInput = document.getElementById('docNoInput');
        if (docNoInput) {
            docNoInput.value = '';
            docNoInput.disabled = false;
        }
        
        // Show detailed error
        await customAlert(
            `<div class="text-left">
                <div class="font-semibold mb-2 text-red-600">❌ Error Generating Document Number</div>
                <div class="text-sm mb-2">${err.message}</div>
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
        
        return null;
    }
}

// ================================
// DOCUMENT OPERATIONS
// ================================

/**
 * Load document data by DocNo
 */
export async function loadDocumentData(docNo) {
    try {
        const result = await fetchAPI(endpoints.show(docNo));
        
        if (result.success && result.document) {
            log('Document loaded:', docNo);
            return {
                document: result.document,
                items: result.items || []
            };
        }
        
        throw new Error(result.message || 'Document not found');
    } catch (err) {
        await customAlert(`Failed to load document: ${err.message}`, 'Error');
        return null;
    }
}

/**
 * Get detail items by TRX_UID
 */
export async function getDetailItems(trxUid) {
    try {
        const result = await fetchAPI(endpoints.detailItems(trxUid));
        
        if (result.success && result.items) {
            log('Detail items loaded:', result.items.length);
            return result.items;
        }
        
        return [];
    } catch (err) {
        error('Failed to load detail items:', err);
        return [];
    }
}

/**
 * Save document (create or update)
 */
export async function saveDocument(formData, isUpdate = false) {
    try {
        const url = isUpdate ? endpoints.update(state.currentTRX_UID) : endpoints.store;
        const method = isUpdate ? 'PUT' : 'POST';
        
        const result = await fetchAPI(url, {
            method: method,
            body: JSON.stringify(formData)
        });
        
        if (result.success) {
            log('Document saved successfully:', result.data);
            showCustomAlert(result.message || 'Document saved successfully', 'success');
            return result;
        }
        
        throw new Error(result.message || 'Failed to save document');
    } catch (err) {
        if (err.message.includes('Validation failed')) {
            await customAlert(
                `<div class="text-left">
                    <div class="font-semibold mb-2">Validation Error</div>
                    <div class="text-sm">${err.message}</div>
                </div>`,
                'Validation Error'
            );
        } else {
            await customAlert(`Failed to save document: ${err.message}`, 'Error');
        }
        return null;
    }
}

/**
 * Delete document
 */
export async function deleteDocument(trxUid, docNo) {
    try {
        const result = await fetchAPI(endpoints.destroy(trxUid), {
            method: 'DELETE'
        });
        
        if (result.success) {
            log('Document deleted:', docNo);
            showCustomAlert('Document deleted successfully', 'success');
            return true;
        }
        
        throw new Error(result.message || 'Failed to delete document');
    } catch (err) {
        await customAlert(`Failed to delete document: ${err.message}`, 'Error');
        return false;
    }
}

/**
 * Print document
 */
export async function printDocument(trxUid) {
    try {
        const result = await fetchAPI(endpoints.print(trxUid), {
            method: 'POST'
        });
        
        if (result.success) {
            log('Document printed:', trxUid);
            showCustomAlert(result.message || 'Document printed successfully', 'success');
            return result;
        }
        
        throw new Error(result.message || 'Failed to print document');
    } catch (err) {
        await customAlert(`Failed to print document: ${err.message}`, 'Error');
        return null;
    }
}

/**
 * Approve department
 */
export async function approveDept(trxUid) {
    try {
        const result = await fetchAPI(endpoints.approveDept(trxUid), {
            method: 'POST'
        });
        
        if (result.success) {
            log('Document approved:', trxUid);
            showCustomAlert('Document approved successfully', 'success');
            return result;
        }
        
        throw new Error(result.message || 'Failed to approve document');
    } catch (err) {
        await customAlert(`Failed to approve document: ${err.message}`, 'Error');
        return null;
    }
}

// ================================
// EXPORT FUNCTIONS
// ================================

/**
 * Export list to Excel
 */
export function exportToExcel() {
    const dateFrom = document.getElementById('dateFrom')?.value;
    const dateTo = document.getElementById('dateTo')?.value;
    const search = document.getElementById('searchInput')?.value;
    
    const params = new URLSearchParams();
    if (dateFrom) params.append('date_from', dateFrom);
    if (dateTo) params.append('date_to', dateTo);
    if (search) params.append('search', search);
    
    const url = endpoints.export + '?' + params.toString();
    window.location.href = url;
    
    showCustomAlert('Exporting data to Excel...', 'info');
    log('Export initiated:', url);
}

/**
 * Export document detail to Excel
 */
export function exportDetailToExcel(docNo) {
    if (!docNo) {
        customAlert('Document number is required for export', 'Warning');
        return;
    }
    
    const url = endpoints.exportDetail(docNo);
    window.location.href = url;
    
    showCustomAlert(`Exporting document ${docNo} to Excel...`, 'info');
    log('Export detail initiated:', docNo);
}
