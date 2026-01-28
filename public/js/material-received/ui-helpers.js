/**
 * Material Received - UI Helpers Module
 * 
 * Contains all UI utility functions: alerts, confirms, toasts, loading indicators,
 * and common formatting functions.
 * 
 * @module ui-helpers
 */

import { state } from './config.js';

/**
 * Custom Alert - Shows alert modal
 * @param {string} message - Alert message
 * @param {string} title - Alert title
 * @returns {Promise<boolean>} - Resolves when user clicks OK
 */
export function customAlert(message, title = 'Alert') {
    return new Promise((resolve) => {
        document.getElementById('alertTitle').innerHTML = `
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
            </svg>
            ${title}
        `;
        document.getElementById('alertMessage').innerHTML = message;
        document.getElementById('alertBtnCancel').style.display = 'none';
        document.getElementById('alertBtnOk').textContent = 'OK';
        document.getElementById('customAlert').style.display = 'flex';
        document.body.classList.add('modal-open');
        
        state.alertCallback = () => {
            resolve(true);
        };
    });
}

/**
 * Custom Confirm - Shows confirmation modal
 * @param {string} message - Confirmation message
 * @param {string} title - Confirmation title
 * @returns {Promise<boolean>} - Resolves with user's choice (true/false)
 */
export function customConfirm(message, title = 'Confirmation') {
    return new Promise((resolve) => {
        document.getElementById('alertTitle').innerHTML = `
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            ${title}
        `;
        document.getElementById('alertMessage').innerHTML = message;
        document.getElementById('alertBtnCancel').style.display = 'inline-block';
        document.getElementById('alertBtnOk').textContent = 'Yes';
        document.getElementById('customAlert').style.display = 'flex';
        document.body.classList.add('modal-open');
        
        state.alertCallback = (result) => {
            resolve(result);
        };
    });
}

/**
 * Close custom alert/confirm modal
 * @param {boolean} result - Result to pass to callback
 */
export function closeCustomAlert(result) {
    document.getElementById('customAlert').style.display = 'none';
    document.body.classList.remove('modal-open');
    
    if (state.alertCallback) {
        state.alertCallback(result);
        state.alertCallback = null;
    }
}

/**
 * Show toast notification
 * @param {string} message - Toast message
 * @param {string} type - Toast type: 'success', 'error', 'warning', 'info'
 * @param {number} duration - Duration in ms (default 3000)
 */
export function showToast(message, type = 'info', duration = 3000) {
    const toastContainer = document.getElementById('toast-container') || createToastContainer();
    
    const toast = document.createElement('div');
    toast.className = `toast toast-${type} animate-slide-in`;
    
    const icons = {
        success: '<svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>',
        error: '<svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>',
        warning: '<svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>',
        info: '<svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/></svg>'
    };
    
    toast.innerHTML = `
        <div class="flex items-center gap-2">
            ${icons[type] || icons.info}
            <span>${message}</span>
        </div>
    `;
    
    toastContainer.appendChild(toast);
    
    setTimeout(() => {
        toast.classList.add('animate-slide-out');
        setTimeout(() => toast.remove(), 300);
    }, duration);
}

/**
 * Create toast container if not exists
 * @returns {HTMLElement} - Toast container element
 */
function createToastContainer() {
    const container = document.createElement('div');
    container.id = 'toast-container';
    container.className = 'fixed top-4 right-4 z-[9999] flex flex-col gap-2';
    document.body.appendChild(container);
    return container;
}

/**
 * Show loading overlay
 * @param {string} message - Loading message
 */
export function showLoading(message = 'Processing...') {
    hideLoading(); // Remove existing if any
    
    const overlay = document.createElement('div');
    overlay.id = 'loading-overlay';
    overlay.className = 'fixed inset-0 bg-black bg-opacity-75 z-[100] flex items-center justify-center';
    overlay.innerHTML = `
        <div class="bg-white rounded-xl p-8 max-w-sm shadow-2xl animate-fade-in">
            <div class="flex flex-col items-center gap-4">
                <div class="animate-spin rounded-full h-16 w-16 border-4 border-blue-500 border-t-transparent"></div>
                <div class="text-center">
                    <p class="text-gray-800 font-semibold text-lg">${message}</p>
                    <p class="text-gray-500 text-sm mt-1">Please wait...</p>
                </div>
            </div>
        </div>
    `;
    document.body.appendChild(overlay);
    document.body.classList.add('modal-open');
}

/**
 * Hide loading overlay
 */
export function hideLoading() {
    const overlay = document.getElementById('loading-overlay');
    if (overlay) {
        overlay.remove();
        document.body.classList.remove('modal-open');
    }
}

/**
 * Format date to Indonesian format (DD/MM/YYYY)
 * @param {string|Date} date - Date to format
 * @returns {string} - Formatted date
 */
export function formatDate(date) {
    if (!date) return '-';
    const d = new Date(date);
    const day = String(d.getDate()).padStart(2, '0');
    const month = String(d.getMonth() + 1).padStart(2, '0');
    const year = d.getFullYear();
    return `${day}/${month}/${year}`;
}

/**
 * Format datetime to Indonesian format (DD/MM/YYYY HH:MM:SS)
 * @param {string|Date} datetime - DateTime to format
 * @returns {string} - Formatted datetime
 */
export function formatDateTime(datetime) {
    if (!datetime) return '-';
    const d = new Date(datetime);
    const day = String(d.getDate()).padStart(2, '0');
    const month = String(d.getMonth() + 1).padStart(2, '0');
    const year = d.getFullYear();
    const hours = String(d.getHours()).padStart(2, '0');
    const minutes = String(d.getMinutes()).padStart(2, '0');
    const seconds = String(d.getSeconds()).padStart(2, '0');
    return `${day}/${month}/${year} ${hours}:${minutes}:${seconds}`;
}

/**
 * Format number with thousand separators
 * @param {number} num - Number to format
 * @param {number} decimals - Number of decimal places
 * @returns {string} - Formatted number
 */
export function formatNumber(num, decimals = 0) {
    if (num === null || num === undefined || num === '') return '0';
    const n = parseFloat(num);
    if (isNaN(n)) return '0';
    return n.toLocaleString('id-ID', {
        minimumFractionDigits: decimals,
        maximumFractionDigits: decimals
    });
}

/**
 * Format currency (IDR)
 * @param {number} amount - Amount to format
 * @returns {string} - Formatted currency
 */
export function formatCurrency(amount) {
    if (amount === null || amount === undefined || amount === '') return 'Rp 0';
    const n = parseFloat(amount);
    if (isNaN(n)) return 'Rp 0';
    return 'Rp ' + n.toLocaleString('id-ID', {
        minimumFractionDigits: 0,
        maximumFractionDigits: 0
    });
}

/**
 * Parse formatted number back to float
 * @param {string} str - Formatted number string
 * @returns {number} - Parsed number
 */
export function parseFormattedNumber(str) {
    if (!str) return 0;
    return parseFloat(String(str).replace(/[^\d.-]/g, '')) || 0;
}

/**
 * Debounce function
 * @param {Function} func - Function to debounce
 * @param {number} wait - Wait time in ms
 * @returns {Function} - Debounced function
 */
export function debounce(func, wait = 500) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

/**
 * Escape HTML to prevent XSS
 * @param {string} text - Text to escape
 * @returns {string} - Escaped text
 */
export function escapeHtml(text) {
    const map = {
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    };
    return String(text).replace(/[&<>"']/g, m => map[m]);
}

// Make functions globally accessible for onclick handlers
window.closeCustomAlert = closeCustomAlert;

export default {
    customAlert,
    customConfirm,
    closeCustomAlert,
    showToast,
    showLoading,
    hideLoading,
    formatDate,
    formatDateTime,
    formatNumber,
    formatCurrency,
    parseFormattedNumber,
    debounce,
    escapeHtml
};
