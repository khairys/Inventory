// Global variable for current data
let currentData = [];

/**
 * ========================================
 * MODAL MANAGER - Solusi Back Button
 * ========================================
 */
class ModalManager {
    constructor() {
        this.activeModals = [];
        this.initEventListeners();
    }
    
    initEventListeners() {
        // Handle browser back button
        window.addEventListener('popstate', () => this.handleBackButton());
        
        // Handle Escape key
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') this.closeTopModal();
        });
    }
    
    open(modalId) {
        const modal = document.getElementById(modalId);
        if (!modal) {
            console.error(`Modal ${modalId} not found`);
            return;
        }
        
        // PREVENT DUPLICATE: Check if modal already open
        if (this.activeModals.includes(modalId)) {
            console.warn(`Modal ${modalId} already open. Stack:`, this.activeModals);
            return; // Don't open again
        }
        
        // PUSH history state untuk back button support
        history.pushState({ modal: modalId }, '', `#${modalId}`);
        
        // Show modal
        modal.style.display = 'flex';
        
        // Track in stack
        this.activeModals.push(modalId);
        
        // Prevent body scroll
        document.body.style.overflow = 'hidden';
        
        console.log('Modal opened:', modalId, 'Stack:', this.activeModals);
    }
    
    close(modalId) {
        const modal = document.getElementById(modalId);
        if (!modal) return;
        
        modal.style.display = 'none';
        
        // Remove from stack
        this.activeModals = this.activeModals.filter(id => id !== modalId);
        
        // Restore body scroll if no modals active
        if (this.activeModals.length === 0) {
            document.body.style.overflow = '';
        }
        
        console.log('Modal closed:', modalId, 'Stack:', this.activeModals);
    }
    
    closeTopModal() {
        if (this.activeModals.length > 0) {
            const topModal = this.activeModals[this.activeModals.length - 1];
            
            // Call specific close function if exists
            if (topModal === 'stockCardModal') {
                closeStockCardModal();
            } else if (topModal === 'priceHistoryModal') {
                closePriceHistoryModal();
            } else {
                this.close(topModal);
            }
        }
    }
    
    closeAll() {
        [...this.activeModals].forEach(modalId => this.close(modalId));
    }
    
    handleBackButton() {
        console.log('Back button pressed, active modals:', this.activeModals.length);
        
        // Jika ada modal aktif, tutup modal
        if (this.activeModals.length > 0) {
            const topModal = this.activeModals[this.activeModals.length - 1];
            
            // Close the top modal WITHOUT calling close() to prevent removing from stack twice
            const modal = document.getElementById(topModal);
            if (modal) {
                modal.style.display = 'none';
            }
            
            // Remove from stack manually
            this.activeModals.pop();
            
            // Restore body scroll if no modals active
            if (this.activeModals.length === 0) {
                document.body.style.overflow = '';
            }
            
            console.log('Modal closed by back button:', topModal, 'Remaining stack:', this.activeModals);
            
            // Clean URL hash jika semua modal sudah tertutup
            if (this.activeModals.length === 0) {
                history.replaceState(null, '', window.location.pathname + window.location.search);
            }
        }
        // Jika tidak ada modal, biarkan browser handle navigation normal
    }
}

// Initialize Modal Manager globally
const modalManager = new ModalManager();

// Muat data saat halaman dimuat
document.addEventListener('DOMContentLoaded', function() {
    console.log('Page loaded, initializing...');
    
    // Cek apakah elemen ada
    const deptSelect = document.getElementById('department');
    const dateFrom = document.getElementById('dateFrom');
    const dateTo = document.getElementById('dateTo');
    
    console.log('Department select found:', deptSelect);
    console.log('Department options count:', deptSelect ? deptSelect.options.length : 0);
    
    // Muat data awal
    loadStockData();
    
    // Auto-reload saat filter berubah
    dateFrom.addEventListener('change', validateAndLoadData);
    dateTo.addEventListener('change', validateAndLoadData);
    deptSelect.addEventListener('change', loadStockData);
    
    console.log('Auto-reload event listeners registered');
});

// Validasi rentang tanggal dan muat data
function validateAndLoadData() {
    const dateFrom = document.getElementById('dateFrom').value;
    const dateTo = document.getElementById('dateTo').value;
    
    if (dateFrom && dateTo) {
        const fromDate = new Date(dateFrom);
        const toDate = new Date(dateTo);
        
        if (fromDate > toDate) {
            alert('Error: "From Date" tidak boleh lebih besar dari "To Date"');
            // Reset dateTo ke dateFrom
            document.getElementById('dateTo').value = dateFrom;
            return;
        }
    }
    
    loadStockData();
}

// Muat data stok
function loadStockData() {
    const dateFrom = document.getElementById('dateFrom').value;
    const dateTo = document.getElementById('dateTo').value;
    const department = document.getElementById('department').value;
    
    console.log('Loading data with filters:', { dateFrom, dateTo, department });
    
    // Show loading overlay
    document.getElementById('loadingOverlay').classList.remove('hidden');
    document.getElementById('errorMessage').classList.remove('show');
    
    // Make AJAX request
    fetch(window.stockDataRoute + `?date_from=${dateFrom}&date_to=${dateTo}&department=${department}`)
        .then(response => {
            console.log('Response status:', response.status);
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            console.log('Data received:', data);
            if (data.success) {
                currentData = data.data;
                renderTable(data.data);
                updateTotals(data.totals);
                updateHeaders(data.dateFrom, data.dateTo);
                document.getElementById('entryCount').textContent = `Showing ${data.totals.count} entries`;
                
                // Show filter info if exists
                const filterInfo = document.getElementById('filterInfoMessage');
                const filterInfoText = document.getElementById('filterInfoText');
                if (data.filterInfo && data.filterInfo.message) {
                    filterInfoText.textContent = data.filterInfo.message;
                    filterInfo.style.display = 'block';
                } else {
                    filterInfo.style.display = 'none';
                }
            } else {
                console.error('Server returned success:false', data.message);
                showError(data.message || 'Failed to load data');
            }
        })
        .catch(error => {
            console.error('Fetch error:', error);
            showError('Failed to load data: ' + error.message);
        })
        .finally(() => {
            // Sembunyikan loading overlay
            document.getElementById('loadingOverlay').classList.add('hidden');
        });
}

// Render tabel
function renderTable(stocks) {
    const tbody = document.getElementById('tableBody');
    
    if (stocks.length === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="12" style="text-align: center; padding: 30px; color: #888;">
                    No stock data available
                </td>
            </tr>
        `;
        return;
    }
    
    let html = '';
    stocks.forEach(stock => {
        const hasStock = (stock.EndStock > 0);
        const bgColor = hasStock ? '#e8f5e9' : 'transparent';
        const checked = hasStock ? 'checked' : '';
        
        html += `
            <tr style="background: ${bgColor};" data-item="${stock.ItemCode}">
                <td style="text-align: center;">
                    <input type="checkbox" class="stock-checkbox" ${checked}>
                </td>
                <td class="clickable-column" style="text-align: center;" onclick="showStockCard('${stock.ItemCode}', '${stock.ItemName}')">
                    ${stock.ItemCode || ''}
                    <span class="info-icon">i</span>
                </td>
                <td class="clickable-column" style="text-align: center;" onclick="showStockCard('${stock.ItemCode}', '${stock.ItemName}')">
                    ${stock.ItemName || ''}
                    <span class="info-icon">i</span>
                </td>
                <td style="text-align: center;">${stock.Unit || 'PCS'}</td>
                <td style="text-align: center;">${stock.Category || '-'}</td>
                <td class="clickable-column" style="text-align: center;" onclick="showPriceHistory('${stock.ItemCode}', '${stock.ItemName}')">
                    ${formatNumber(stock.BasePrice)}
                    <span class="info-icon">i</span>
                </td>
                <td style="text-align: center;"></td>
                <td style="text-align: center; background-color: #e3f2fd;"></td>
                <td style="text-align: center; background-color: #e8f5e9;"></td>
                <td style="text-align: center;">${formatNumber(stock.Subtotal)}</td>
                <td style="text-align: center;">${formatNumber(stock.PPN)}</td>
                <td style="text-align: center; font-weight: 600;">${formatNumber(stock.Total)}</td>
            </tr>
        `;
    });
    
    tbody.innerHTML = html;
}

// Update total
function updateTotals(totals) {
    document.getElementById('footerSubtotal').textContent = formatNumber(totals.subtotal);
    document.getElementById('footerPPN').textContent = formatNumber(totals.ppn);
    document.getElementById('footerTotal').textContent = formatNumber(totals.total);
}

// Update header
function updateHeaders(dateFrom, dateTo) {
    const formattedDateFrom = formatDate(dateFrom);
    const formattedDateTo = formatDate(dateTo);
    document.getElementById('headerEndUntil').textContent = `End Until: ${formattedDateFrom}`;
    document.getElementById('headerEndFor').textContent = `End For: ${formattedDateTo}`;
}

// Format angka
function formatNumber(num) {
    return parseFloat(num || 0).toLocaleString('en-US', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    });
}

// Format tanggal ke dd-MMM-yy
function formatDate(dateString) {
    const date = new Date(dateString);
    const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
    const day = String(date.getDate()).padStart(2, '0');
    const month = months[date.getMonth()];
    const year = String(date.getFullYear()).slice(-2);
    return `${day}-${month}-${year}`;
}

// Tampilkan pesan error
function showError(message) {
    document.getElementById('errorText').textContent = message;
    document.getElementById('errorMessage').classList.add('show');
    document.getElementById('tableBody').innerHTML = `
        <tr>
            <td colspan="12" style="text-align: center; padding: 30px; color: #ff6b6b;">
                Error loading data. Please try again.
            </td>
        </tr>
    `;
}

// Terapkan filter
function applyFilter() {
    const dateFrom = document.getElementById('dateFrom').value;
    const dateTo = document.getElementById('dateTo').value;
    
    if (!dateFrom || !dateTo) {
        alert('Please select both From and To dates');
        return;
    }
    
    loadStockData();
}

// Search functionality
function doSearch() {
    // Get value from visible input (mobile or desktop)
    const mobileInput = document.getElementById('searchInputMobile');
    const desktopInput = document.getElementById('searchInputDesktop');
    const keyword = (mobileInput.offsetParent !== null ? mobileInput.value : desktopInput.value).toLowerCase();
    
    const rows = document.querySelectorAll('#tableBody tr');
    
    let visibleCount = 0;
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        const isVisible = text.includes(keyword);
        row.style.display = isVisible ? '' : 'none';
        if (isVisible) visibleCount++;
    });
    
    document.getElementById('entryCount').textContent = `Showing ${visibleCount} entries`;
}

function clearSearch() {
    // Clear both inputs
    document.getElementById('searchInputMobile').value = '';
    document.getElementById('searchInputDesktop').value = '';
    const rows = document.querySelectorAll('#tableBody tr');
    rows.forEach(row => row.style.display = '');
    document.getElementById('entryCount').textContent = `Showing ${currentData.length} entries`;
}

function exportExcel() {
    const dateFrom = document.getElementById('dateFrom').value;
    const dateTo = document.getElementById('dateTo').value;
    const department = document.getElementById('department').value;
    
    // Get search value from visible input (mobile or desktop)
    const mobileInput = document.getElementById('searchInputMobile');
    const desktopInput = document.getElementById('searchInputDesktop');
    const searchInput = (mobileInput.offsetParent !== null ? mobileInput.value : desktopInput.value);
    
    // Build URL with parameters
    const params = new URLSearchParams({
        date_from: dateFrom,
        date_to: dateTo,
        department: department,
        search: searchInput
    });
    
    // Redirect ke endpoint export
    window.location.href = `/material/stock/export?${params.toString()}`;
}

// Toggle visibilitas kolom harga
document.getElementById('priceCheckbox')?.addEventListener('change', function() {
    const priceColumns = document.querySelectorAll('table th:nth-child(6), table td:nth-child(6)');
    priceColumns.forEach(col => {
        col.style.display = this.checked ? '' : 'none';
    });
});

// Stock Card Functions
let stockCardData = [];
let currentStockCardItem = '';

function showStockCard(itemCode, itemName) {
    currentStockCardItem = itemCode;
    const dateFrom = document.getElementById('dateFrom').value;
    const dateTo = document.getElementById('dateTo').value;
    
    // Show modal using ModalManager
    modalManager.open('stockCardModal');
    
    // Load stock card data
    loadStockCardData(itemCode, dateFrom, dateTo);
}

function loadStockCardData(itemCode, dateFrom, dateTo) {
    const tbody = document.getElementById('stockCardTableBody');
    tbody.innerHTML = `
        <tr>
            <td colspan="8" class="px-2 py-8 text-center text-gray-400">
                <div class="text-sm">Loading stock card data...</div>
            </td>
        </tr>
    `;
    
    fetch(window.stockCardRoute + `?item_code=${encodeURIComponent(itemCode)}&date_from=${dateFrom}&date_to=${dateTo}&location=SKI`)
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                stockCardData = data.data;
                renderStockCardTable(data.data);
            } else {
                tbody.innerHTML = `<tr><td colspan="8" class="px-2 py-8 text-center text-red-500">${data.message || 'Failed to load stock card'}</td></tr>`;
            }
        })
        .catch(error => {
            console.error('Stock card error:', error);
            tbody.innerHTML = `<tr><td colspan="8" class="px-2 py-8 text-center text-red-500">Error: ${error.message}</td></tr>`;
        });
}

function renderStockCardTable(data) {
    const tbody = document.getElementById('stockCardTableBody');
    
    if (data.length === 0) {
        tbody.innerHTML = '<tr><td colspan="8" class="px-2 py-8 text-center text-gray-400">No data found</td></tr>';
        return;
    }
    
    let html = '';
    data.forEach((item, index) => {
        html += `
            <tr>
                <td class="px-2 py-2 text-center">${index + 1}</td>
                <td class="px-2 py-2 text-left">${item.Tanggal || '-'}</td>
                <td class="px-2 py-2 text-left">${item.Keterangan || '-'}</td>
                <td class="px-2 py-2 text-center">${formatNumber(item.QtyMasuk)}</td>
                <td class="px-2 py-2 text-center">${formatNumber(item.QtyKeluar)}</td>
                <td class="px-2 py-2 text-center">${formatNumber(item.Saldo)}</td>
                <td class="px-2 py-2 text-center">${formatNumber(item.Harga)}</td>
                <td class="px-2 py-2 text-center">${formatNumber(item.Total)}</td>
            </tr>
        `;
    });
    
    tbody.innerHTML = html;
}

function searchStockCard() {
    const searchText = document.getElementById('stockCardSearch').value.toLowerCase();
    
    if (!searchText) {
        renderStockCardTable(stockCardData);
        return;
    }
    
    const filtered = stockCardData.filter(item => 
        (item.Keterangan && item.Keterangan.toLowerCase().includes(searchText))
    );
    
    renderStockCardTable(filtered);
}

function closeStockCardModal() {
    modalManager.close('stockCardModal');
    document.getElementById('stockCardSearch').value = '';
    stockCardData = [];
}

function formatDateShort(dateString) {
    const date = new Date(dateString);
    const day = String(date.getDate()).padStart(2, '0');
    const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
    const month = months[date.getMonth()];
    const year = String(date.getFullYear()).slice(-2);
    return `${day}-${month}-${year}`;
}

function formatDateOnly(dateString) {
    const date = new Date(dateString);
    const day = String(date.getDate()).padStart(2, '0');
    const month = String(date.getMonth() + 1).padStart(2, '0');
    const year = date.getFullYear();
    const hours = String(date.getHours()).padStart(2, '0');
    const minutes = String(date.getMinutes()).padStart(2, '0');
    const seconds = String(date.getSeconds()).padStart(2, '0');
    return `${day}/${month}/${year} ${hours}:${minutes}:${seconds}`;
}

// Close modal when clicking outside
document.getElementById('stockCardModal')?.addEventListener('click', function(e) {
    if (e.target === this) {
        closeStockCardModal();
    }
});

document.getElementById('priceHistoryModal')?.addEventListener('click', function(e) {
    if (e.target === this) {
        closePriceHistoryModal();
    }
});

// Close modal with ESC key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        const stockModal = document.getElementById('stockCardModal');
        const priceModal = document.getElementById('priceHistoryModal');
        
        if (stockModal && stockModal.style.display !== 'none') {
            closeStockCardModal();
        }
        if (priceModal && priceModal.style.display !== 'none') {
            closePriceHistoryModal();
        }
    }
});

// Price History Functions
let priceHistoryData = [];
let currentPriceHistoryItem = '';

function showPriceHistory(itemCode, itemName) {
    currentPriceHistoryItem = itemCode;
    const dateFrom = document.getElementById('dateFrom').value;
    const dateTo = document.getElementById('dateTo').value;
    
    // Show modal using ModalManager
    modalManager.open('priceHistoryModal');
    
    // Load price history data
    loadPriceHistoryData(itemCode, dateFrom, dateTo);
}

function loadPriceHistoryData(itemCode, dateFrom, dateTo) {
    const tbody = document.getElementById('priceHistoryTableBody');
    tbody.innerHTML = `
        <tr>
            <td colspan="7" class="px-2 py-8 text-center text-gray-400">
                <div class="text-sm">Loading price history data...</div>
            </td>
        </tr>
    `;
    
    fetch(window.priceHistoryRoute + `?item_code=${encodeURIComponent(itemCode)}&date_from=${dateFrom}&date_to=${dateTo}`)
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                priceHistoryData = data.data;
                renderPriceHistoryTable(data.data);
            } else {
                tbody.innerHTML = `<tr><td colspan="7" class="px-2 py-8 text-center text-red-500">${data.message || 'Failed to load price history'}</td></tr>`;
            }
        })
        .catch(error => {
            console.error('Price history error:', error);
            tbody.innerHTML = `<tr><td colspan="7" class="px-2 py-8 text-center text-red-500">Error: ${error.message}</td></tr>`;
        });
}

function renderPriceHistoryTable(data) {
    const tbody = document.getElementById('priceHistoryTableBody');
    
    if (data.length === 0) {
        tbody.innerHTML = '<tr><td colspan="7" class="px-2 py-8 text-center text-gray-400">No data found</td></tr>';
        return;
    }
    
    let html = '';
    data.forEach((item, index) => {
        html += `
            <tr>
                <td class="px-2 py-2 text-center">${index + 1}</td>
                <td class="px-2 py-2 text-left">${item.PONo || '-'}</td>
                <td class="px-2 py-2 text-left">${item.PODate || '-'}</td>
                <td class="px-2 py-2 text-left">${item.Vendor || '-'}</td>
                <td class="px-2 py-2 text-center">${formatNumber(item.Quantity)}</td>
                <td class="px-2 py-2 text-center">${formatNumber(item.Price)}</td>
                <td class="px-2 py-2 text-center">${formatNumber(item.Total)}</td>
            </tr>
        `;
    });
    
    tbody.innerHTML = html;
}

function closePriceHistoryModal() {
    modalManager.close('priceHistoryModal');
    priceHistoryData = [];
}

// Global fetch handler untuk 403 errors
const originalFetch = window.fetch;
window.fetch = function(...args) {
    return originalFetch.apply(this, args).then(response => {
        if (response.status === 403) {
            response.clone().json().then(data => {
                showNotPermittedModal(data.message || 'You do not have permission to perform this action');
            }).catch(() => {
                showNotPermittedModal('You do not have permission to perform this action');
            });
        }
        return response;
    });
};
