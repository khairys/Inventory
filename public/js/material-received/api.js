/**
 * Material Received - API Module
 * 
 * Handles all API communications with backend
 * 
 * @module api
 */

import { API, CSRF_TOKEN } from './config.js';
import { showLoading, hideLoading, customAlert } from './ui-helpers.js';

/**
 * Generic fetch wrapper with error handling
 */
async function fetchAPI(url, options = {}) {
    const defaultOptions = {
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': CSRF_TOKEN,
            'Accept': 'application/json'
        }
    };

    const finalOptions = {
        ...defaultOptions,
        ...options,
        headers: {
            ...defaultOptions.headers,
            ...(options.headers || {})
        }
    };

    try {
        const response = await fetch(url, finalOptions);
        const data = await response.json();
        
        if (!response.ok) {
            throw new Error(data.message || `HTTP error! status: ${response.status}`);
        }
        
        return data;
    } catch (error) {
        console.error('API Error:', error);
        throw error;
    }
}

/**
 * Load document series from server
 */
export async function loadDocumentSeries() {
    try {
        const data = await fetchAPI(API.documentSeries);
        return data.success ? data.series : [];
    } catch (error) {
        console.error('Failed to load document series:', error);
        return [];
    }
}

/**
 * Load departments list
 */
export async function loadDepartments() {
    try {
        const data = await fetchAPI(API.departments);
        return data.success ? data.departments : [];
    } catch (error) {
        console.error('Failed to load departments:', error);
        return [];
    }
}

/**
 * Search items
 */
export async function searchItems(keyword = '') {
    try {
        const url = `${API.searchItems}?search=${encodeURIComponent(keyword)}`;
        const data = await fetchAPI(url);
        return data.success ? data.items : [];
    } catch (error) {
        console.error('Failed to search items:', error);
        return [];
    }
}

/**
 * Get Item PO/PR data
 */
export async function getItemPOPR(searchParams = {}) {
    try {
        const params = new URLSearchParams(searchParams);
        const url = `${API.getItemPOPR}?${params}`;
        const data = await fetchAPI(url);
        return data.success ? data.items : [];
    } catch (error) {
        console.error('Failed to get item PO/PR:', error);
        return [];
    }
}

/**
 * Load suppliers list
 */
export async function loadSuppliers(keyword = '') {
    try {
        const url = `${API.suppliers}?search=${encodeURIComponent(keyword)}`;
        const data = await fetchAPI(url);
        return data.success ? data.suppliers : [];
    } catch (error) {
        console.error('Failed to load suppliers:', error);
        return [];
    }
}

/**
 * Load periods list
 */
export async function loadPeriods(sortBy = 'PeriodCode', sortOrder = 'DESC') {
    try {
        const url = `${API.periods}?sort_by=${sortBy}&sort_order=${sortOrder}`;
        const data = await fetchAPI(url);
        return data.success ? data.periods : [];
    } catch (error) {
        console.error('Failed to load periods:', error);
        return [];
    }
}

/**
 * Save period to session
 */
export async function savePeriod(periodCode, journalPeriod) {
    try {
        const data = await fetchAPI(API.savePeriod, {
            method: 'POST',
            body: JSON.stringify({ period_code: periodCode, journal_period: journalPeriod })
        });
        return data;
    } catch (error) {
        console.error('Failed to save period:', error);
        throw error;
    }
}

/**
 * Generate document number
 */
export async function generateDocNo(type, date) {
    try {
        const url = `${API.generateDocNo}?type=${encodeURIComponent(type)}&date=${encodeURIComponent(date)}`;
        const data = await fetchAPI(url);
        return data;
    } catch (error) {
        console.error('Failed to generate doc no:', error);
        throw error;
    }
}

/**
 * Get next reference number
 */
export async function getNextRefNumber(deptId, trxDate) {
    try {
        const data = await fetchAPI(API.getNextRefNumber, {
            method: 'POST',
            body: JSON.stringify({ dept_id: deptId, trx_date: trxDate })
        });
        return data;
    } catch (error) {
        console.error('Failed to get next ref number:', error);
        throw error;
    }
}

/**
 * Fetch document by DocNo
 */
export async function fetchDocument(docNo) {
    try {
        const url = API.show.replace('__ID__', '') + '/' + encodeURIComponent(docNo);
        const data = await fetchAPI(url);
        return data;
    } catch (error) {
        console.error('Failed to fetch document:', error);
        throw error;
    }
}

/**
 * Fetch document details (items)
 */
export async function fetchDocumentDetails(trxUid) {
    try {
        const url = API.details.replace('__ID__', '') + '/' + trxUid;
        const data = await fetchAPI(url);
        return data;
    } catch (error) {
        console.error('Failed to fetch document details:', error);
        throw error;
    }
}

/**
 * Get document details (alias for fetchDocumentDetails)
 */
export async function getDocumentDetails(trxUid) {
    return fetchDocumentDetails(trxUid);
}

/**
 * Update document details
 */
export async function updateDocumentDetails(trxUid, changes) {
    try {
        const data = await fetchAPI(API.updateDetails, {
            method: 'POST',
            body: JSON.stringify({ trx_uid: trxUid, changes })
        });
        return data;
    } catch (error) {
        console.error('Failed to update details:', error);
        throw error;
    }
}

/**
 * Create new document
 */
export async function createDocument(formData) {
    try {
        showLoading('Creating document...');
        const data = await fetchAPI(API.store, {
            method: 'POST',
            body: JSON.stringify(formData)
        });
        hideLoading();
        return data;
    } catch (error) {
        hideLoading();
        console.error('Failed to create document:', error);
        throw error;
    }
}

/**
 * Update existing document
 */
export async function updateDocument(trxUid, formData) {
    try {
        showLoading('Updating document...');
        const url = API.update.replace('__ID__', '') + '/' + trxUid;
        const data = await fetchAPI(url, {
            method: 'PUT',
            body: JSON.stringify(formData)
        });
        hideLoading();
        return data;
    } catch (error) {
        hideLoading();
        console.error('Failed to update document:', error);
        throw error;
    }
}

/**
 * Delete document
 */
export async function deleteDocument(trxUid) {
    try {
        showLoading('Deleting document...');
        const url = API.destroy.replace('__ID__', '') + '/' + trxUid;
        const data = await fetchAPI(url, {
            method: 'DELETE'
        });
        hideLoading();
        return data;
    } catch (error) {
        hideLoading();
        console.error('Failed to delete document:', error);
        throw error;
    }
}

/**
 * Print document
 */
export async function printDocument(trxUid) {
    try {
        showLoading('Generating document...');
        const url = API.actionPrint.replace('__TRXUID__', trxUid);
        const data = await fetchAPI(url, { method: 'POST' });
        hideLoading();
        return data;
    } catch (error) {
        hideLoading();
        console.error('Failed to print document:', error);
        throw error;
    }
}

/**
 * Approve document (dept)
 */
export async function approveDocument(trxUid) {
    try {
        showLoading('Approving document...');
        const url = API.actionAppDept.replace('__TRXUID__', trxUid);
        const data = await fetchAPI(url, { method: 'POST' });
        hideLoading();
        return data;
    } catch (error) {
        hideLoading();
        console.error('Failed to approve document:', error);
        throw error;
    }
}

/**
 * Fetch transaction log
 */
export async function fetchTransactionLog(trxUid) {
    try {
        const url = API.transactionLog.replace('__ID__', '') + '/' + trxUid;
        const data = await fetchAPI(url);
        return data;
    } catch (error) {
        console.error('Failed to fetch transaction log:', error);
        throw error;
    }
}

/**
 * Get transaction log (alias for fetchTransactionLog)
 */
export async function getTransactionLog(trxUid) {
    return fetchTransactionLog(trxUid);
}

/**
 * Export to Excel
 */
export function exportToExcel(filters = {}) {
    const params = new URLSearchParams(filters);
    window.location.href = `${API.export}?${params}`;
}

export default {
    loadDocumentSeries,
    loadDepartments,
    searchItems,
    getItemPOPR,
    loadSuppliers,
    loadPeriods,
    savePeriod,
    generateDocNo,
    getNextRefNumber,
    fetchDocument,
    fetchDocumentDetails,
    updateDocumentDetails,
    createDocument,
    updateDocument,
    deleteDocument,
    printDocument,
    approveDocument,
    fetchTransactionLog,
    exportToExcel
};
