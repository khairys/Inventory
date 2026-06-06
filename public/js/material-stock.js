/** 
 * Material Stock Management - Mengelola data stok barang
 * Fitur: view data stok, export Excel, stock card, price history
 */

/* Variabel Global */
let currentData = [];
let stockCardData = [];
let stockCardTotals = null;
let priceHistoryData = [];
let priceHistoryTotals = null;

/** Inisialisasi halaman saat DOM loaded */
document.addEventListener('DOMContentLoaded', function () {
    const deptSelect = document.getElementById('department');

    // Inisialisasi Flatpickr
    const fpFromMobile = flatpickr("#dateFromMobile", {
        dateFormat: "Y-m-d",
        altInput: true,
        altFormat: "d M Y",
        allowInput: true,
        onChange: function(selectedDates, dateStr, instance) {
            if(dateStr) fpToMobile.set('minDate', dateStr);
            validateAndLoadData();
        }
    });

    const fpToMobile = flatpickr("#dateToMobile", {
        dateFormat: "Y-m-d",
        altInput: true,
        altFormat: "d M Y",
        allowInput: true,
        onChange: function(selectedDates, dateStr, instance) {
            if(dateStr) fpFromMobile.set('maxDate', dateStr);
            validateAndLoadData();
        }
    });

    const fpFromDesktop = flatpickr("#dateFromDesktop", {
        dateFormat: "Y-m-d",
        altInput: true,
        altFormat: "d M Y",
        allowInput: true,
        onChange: function(selectedDates, dateStr, instance) {
            if(dateStr) fpToDesktop.set('minDate', dateStr);
            validateAndLoadData();
        }
    });

    const fpToDesktop = flatpickr("#dateToDesktop", {
        dateFormat: "Y-m-d",
        altInput: true,
        altFormat: "d M Y",
        allowInput: true,
        onChange: function(selectedDates, dateStr, instance) {
            if(dateStr) fpFromDesktop.set('maxDate', dateStr);
            validateAndLoadData();
        }
    });

    // Load initial data
    loadStockData();

    // Dept select change listener
    deptSelect.addEventListener('change', loadStockData);
});

// Helper to get active dates
function getActiveDates() {
    const isDesktop = window.innerWidth >= 768;
    return {
        from: isDesktop ? document.getElementById('dateFromDesktop')?.value : document.getElementById('dateFromMobile')?.value,
        to: isDesktop ? document.getElementById('dateToDesktop')?.value : document.getElementById('dateToMobile')?.value
    };
}

// Validate date range and load data
function validateAndLoadData() {
    const dates = getActiveDates();
    const dateFrom = dates.from;
    const dateTo = dates.to;

    if (dateFrom && dateTo) {
        const fromDate = new Date(dateFrom);
        const toDate = new Date(dateTo);

        if (fromDate > toDate) {
            Swal.fire({
                icon: 'error',
                title: 'Invalid Date',
                text: '"From Date" cannot be greater than "To Date"',
                confirmButtonColor: '#3b82f6'
            });
            // Reset dateTo to dateFrom
            if (window.innerWidth >= 768) {
                document.getElementById('dateToDesktop')._flatpickr.setDate(dateFrom);
            } else {
                document.getElementById('dateToMobile')._flatpickr.setDate(dateFrom);
            }
            return;
        }
    }

    loadStockData();
}

// Load stock data
function loadStockData() {
    const dates = getActiveDates();
    const dateFrom = dates.from;
    const dateTo = dates.to;
    const department = document.getElementById('department').value;

    // Show skeleton loader
    const tbody = document.getElementById('tableBody');
    let skeletonHtml = '';
    for (let i = 0; i < 5; i++) {
        skeletonHtml += `
            <tr class="animate-pulse">
                ${Array(12).fill(0).map(() => `
                    <td class="px-2 py-3"><div class="skeleton-text ${Math.random() > 0.5 ? 'short' : ''}"></div></td>
                `).join('')}
            </tr>`;
    }
    tbody.innerHTML = skeletonHtml;
    document.getElementById('errorMessage').classList.remove('show');

    // Make AJAX request
    fetch(`${window.APP_ROUTES.materialStockData}?date_from=${dateFrom}&date_to=${dateTo}&department=${department}`)
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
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
                showError(data.message || 'Failed to load data');
            }
        })
        .catch(error => {
            showError('Failed to load data: ' + error.message);
        })
        .finally(() => {
            // Skeleton is replaced by renderTable, so no need to hide overlay unless it fails completely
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
    stocks.forEach((stock, index) => {
        // Tippy initialization should be done after render, but we add title for fallback
        html += `
                    <tr class="hover:bg-blue-100 border-b border-gray-100 transition-colors" style="background: rgba(59, 131, 246, 0.1);" data-item="${stock.ItemCode}">
                        <td class="px-2 py-2 text-center text-gray-700 font-medium">${index + 1}</td>
                        <td class="px-2 py-2 text-left text-blue-600 font-medium clickable-column" onclick="showStockCard('${stock.ItemCode}', '${stock.ItemName}')">
                            ${stock.ItemCode || ''}
                            <span class="info-icon">i</span>
                        </td>
                        <td class="px-2 py-2 text-left clickable-column" onclick="showStockCard('${stock.ItemCode}', '${stock.ItemName}')" title="${stock.ItemName || ''}">
                            <div class="truncate max-w-[200px] inline-block align-middle">${stock.ItemName || ''}</div>
                            <span class="info-icon">i</span>
                        </td>
                        <td class="px-2 py-2 text-center text-gray-700">${stock.Unit || 'PCS'}</td>
                        <td class="px-2 py-2 text-left text-gray-700">${stock.Category || '-'}</td>
                        <td class="px-2 py-2 text-right text-blue-600 clickable-column" onclick="showPriceHistory('${stock.ItemCode}', '${stock.ItemName}')">
                            ${formatNumber(stock.BasePrice)}
                            <span class="info-icon">i</span>
                        </td>
                        <td class="px-2 py-2 text-center text-gray-700"></td>
                        <td class="px-2 py-2 text-center text-gray-700"></td>
                        <td class="px-2 py-2 text-center text-gray-700"></td>
                        <td class="px-2 py-2 text-right text-gray-700">${formatNumber(stock.Subtotal)}</td>
                        <td class="px-2 py-2 text-right text-gray-700">${formatNumber(stock.PPN)}</td>
                        <td class="px-2 py-2 text-right font-semibold text-gray-900">${formatNumber(stock.Total)}</td>
                    </tr>
                `;
    });

    tbody.innerHTML = html;
}

// Update total
function updateTotals(totals) {
    // Grand Total footer has been removed
    // No need to update footer elements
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
    return parseFloat(num || 0).toLocaleString('id-ID', {
        minimumFractionDigits: 0,
        maximumFractionDigits: 0
    });
}

// Format tanggal ke dd-MMM-yy
function formatDate(dateString) {
    const date = new Date(dateString);
    const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
    const day = String(date.getDate()).padStart(2, '0');
    const month = months[date.getMonth()];
    const year = date.getFullYear();
    return `${day} ${month} ${year}`;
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
    const dates = getActiveDates();
    const dateFrom = dates.from;
    const dateTo = dates.to;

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

// Excel Export
function exportExcel() {
    const dates = getActiveDates();
    const dateFrom = dates.from;
    const dateTo = dates.to;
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

// Toggle visibilitas kolom harga (kolom ke-7 karena ada kolom No di posisi 1)
document.getElementById('priceCheckbox')?.addEventListener('change', function () {
    // Index 6 = Item Price, 11 = Subtotal, 12 = PPN, 13 = Total
    const priceColumns = document.querySelectorAll(
        'table th:nth-child(6), table td:nth-child(6)'
    );
    priceColumns.forEach(col => {
        col.style.display = this.checked ? '' : 'none';
    });
});

// Stock Card Functions
let currentStockCardItem = '';

function showStockCard(itemCode, itemName) {
    const dates = getActiveDates();
    const dateFrom = dates.from;
    const dateTo = dates.to;

    currentStockCardItem = itemCode;

    // Update modal info details
    document.getElementById('stockCardItemCode').textContent = itemCode;
    document.getElementById('stockCardItemName').textContent = itemName;
    document.getElementById('stockCardItemName').setAttribute('title', itemName);
    document.getElementById('stockCardPeriod').textContent = `${formatDateShort(dateFrom)} - ${formatDateShort(dateTo)}`;

    // Show modal
    document.getElementById('stockCardModal').style.display = 'flex';
    ModalHistory.pushModalState('stockCardModal', 'modal');

    // Load stock card data
    loadStockCardData(itemCode, dateFrom, dateTo);
}

function loadStockCardData(itemCode, dateFrom, dateTo) {
    const tbody = document.getElementById('stockCardTableBody');
    tbody.innerHTML = `
                <tr>
                    <td colspan="8" class="px-4 py-12 text-center text-gray-400">
                        <div class="flex flex-col items-center justify-center gap-3">
                            <svg class="animate-spin h-8 w-8 text-blue-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            <span class="text-sm font-medium">Loading data...</span>
                            <span class="text-xs">Please wait</span>
                        </div>
                    </td>
                </tr>
            `;

    fetch(`${window.APP_ROUTES.materialStockStockCard}?item_code=${encodeURIComponent(itemCode)}&date_from=${dateFrom}&date_to=${dateTo}&location=SKI`)
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                stockCardData = data.data;
                stockCardTotals = data.totals || null;
                renderStockCardTable(data.data, stockCardTotals);
            } else {
                tbody.innerHTML = `<tr><td colspan="8" class="px-4 py-12 text-center text-red-500 font-medium">${data.message || 'Failed to load stock card'}</td></tr>`;
            }
        })
        .catch(error => {
            console.error('Stock card error:', error);
            tbody.innerHTML = `<tr><td colspan="8" class="px-4 py-12 text-center text-red-500 font-medium">Error: ${error.message}</td></tr>`;
        });
}

function renderStockCardTable(data, totals = null) {
    const tbody = document.getElementById('stockCardTableBody');

    if (data.length === 0) {
        tbody.innerHTML = '<tr><td colspan="8" class="px-4 py-12 text-center text-gray-400">No transaction found</td></tr>';
        updateStockCardTotals([], totals);
        return;
    }

    let html = '';
    data.forEach((item, index) => {
        html += `
                    <tr class="hover:bg-blue-50 transition-colors">
                        <td class="px-2 py-2 text-center">
                            <input type="checkbox" class="stock-card-checkbox w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500" data-index="${index}">
                        </td>
                        <td class="px-2 py-2 text-left text-gray-700">${item.DocNo || '-'}</td>
                        <td class="px-2 py-2 text-left text-gray-700">${item.TglEntry ? formatDateOnly(item.TglEntry) : (item.DocDate ? formatDateOnly(item.DocDate) : '-')}</td>
                        <td class="px-2 py-2 text-right text-gray-900 font-medium">${formatNumber(item.QtyIN || item.QtyIn || 0)}</td>
                        <td class="px-2 py-2 text-right text-gray-900 font-medium">${formatNumber(item.QtyOUT || item.QtyOut || 0)}</td>
                        <td class="px-2 py-2 text-right text-gray-900 font-semibold">${formatNumber(item.Balance)}</td>
                        <td class="px-2 py-2 text-left text-gray-700 text-xs">${item.CutOffIn || '-'}</td>
                        <td class="px-2 py-2 text-left text-gray-700 text-xs">${item.CutOffOut || '-'}</td>
                    </tr>
                `;
    });

    tbody.innerHTML = html;
    updateStockCardTotals(data, totals);
}

function updateStockCardTotals(data, totals = null) {
    // Use backend totals if available, otherwise calculate from data
    let totalIn, totalOut;

    if (totals && totals.qtyIn !== undefined && totals.qtyOut !== undefined) {
        // Backend already calculated totals, use them directly
        totalIn = totals.qtyIn;
        totalOut = totals.qtyOut;
    } else {
        // Fallback to frontend calculation - support both QtyIN/QtyIn naming
        totalIn = data.reduce((sum, item) => sum + (parseFloat(item.QtyIN || item.QtyIn || 0)), 0);
        totalOut = data.reduce((sum, item) => sum + (parseFloat(item.QtyOUT || item.QtyOut || 0)), 0);
    }

    document.getElementById('stockCardCount').textContent = `${data.length} entries`;
    document.getElementById('totalQtyIn').textContent = formatNumber(totalIn);
    document.getElementById('totalQtyOut').textContent = formatNumber(totalOut);
}

function searchStockCard() {
    const searchText = document.getElementById('stockCardSearch').value.toLowerCase();

    if (!searchText) {
        renderStockCardTable(stockCardData, stockCardTotals);
        return;
    }

    const filtered = stockCardData.filter(item =>
        (item.DocNo && item.DocNo.toLowerCase().includes(searchText)) ||
        (item.Remarks && item.Remarks.toLowerCase().includes(searchText))
    );

    renderStockCardTable(filtered, stockCardTotals);
}

function clearStockCardSearch() {
    document.getElementById('stockCardSearch').value = '';
    renderStockCardTable(stockCardData, stockCardTotals);
}

function confirmStockCard() {
    const checkedItems = document.querySelectorAll('.stock-card-checkbox:checked');

    closeStockCardModal();
}

function exportStockCard() {

    // Implement Excel export logic here
    alert('Export functionality will be implemented');
}

function closeStockCardModal() {
    document.getElementById('stockCardModal').style.display = 'none';
    ModalHistory.removeFromStack('stockCardModal');
    document.getElementById('stockCardSearch').value = '';
    stockCardData = [];
}

function formatDateShort(dateString) {
    const date = new Date(dateString);
    const day = String(date.getDate()).padStart(2, '0');
    const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
    const month = months[date.getMonth()];
    const year = date.getFullYear();
    return `${day} ${month} ${year}`;
}

function formatDateOnly(dateString) {
    const date = new Date(dateString);
    const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
    const day = String(date.getDate()).padStart(2, '0');
    const month = months[date.getMonth()];
    const year = date.getFullYear();
    const hours = String(date.getHours()).padStart(2, '0');
    const minutes = String(date.getMinutes()).padStart(2, '0');
    const seconds = String(date.getSeconds()).padStart(2, '0');
    return `${day} ${month} ${year} ${hours}:${minutes}:${seconds}`;
}

// Close modal when clicking outside
document.getElementById('stockCardModal')?.addEventListener('click', function (e) {
    if (e.target === this) {
        closeStockCardModal();
    }
});

document.getElementById('priceHistoryModal')?.addEventListener('click', function (e) {
    if (e.target === this) {
        closePriceHistoryModal();
    }
});

// Close modal with ESC key
document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') {
        const stockModal = document.getElementById('stockCardModal');
        const priceModal = document.getElementById('priceHistoryModal');

        if (stockModal && stockModal.style.display === 'flex') {
            closeStockCardModal();
        }
        if (priceModal && priceModal.style.display === 'flex') {
            closePriceHistoryModal();
        }
    }
});

// Price History Functions
let currentPriceHistoryItem = '';

function showPriceHistory(itemCode, itemName) {
    const dates = getActiveDates();
    const dateFrom = dates.from;
    const dateTo = dates.to;

    currentPriceHistoryItem = itemCode;

    // Update modal info details
    document.getElementById('priceHistoryItemCode').textContent = itemCode;
    document.getElementById('priceHistoryItemName').textContent = itemName;
    document.getElementById('priceHistoryItemName').setAttribute('title', itemName);

    // Show modal
    document.getElementById('priceHistoryModal').style.display = 'flex';
    ModalHistory.pushModalState('priceHistoryModal', 'modal');

    // Load price history data
    loadPriceHistoryData(itemCode, dateFrom, dateTo);
}

function loadPriceHistoryData(itemCode, dateFrom, dateTo) {
    const tbody = document.getElementById('priceHistoryTableBody');
    tbody.innerHTML = `
                <tr>
                    <td colspan="9" class="px-4 py-12 text-center text-gray-400">
                        <div class="flex flex-col items-center justify-center gap-3">
                            <svg class="animate-spin h-8 w-8 text-blue-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            <span class="text-sm font-medium">Loading price history...</span>
                            <span class="text-xs">Please wait</span>
                        </div>
                    </td>
                </tr>
            `;

    fetch(`${window.APP_ROUTES.materialStockPriceHistory}?item_code=${encodeURIComponent(itemCode)}&date_from=${dateFrom}&date_to=${dateTo}`)
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                priceHistoryData = data.data;
                priceHistoryTotals = data.totals || null;
                renderPriceHistoryTable(data.data, priceHistoryTotals);
            } else {
                tbody.innerHTML = `<tr><td colspan="9" class="px-4 py-12 text-center text-red-500 font-medium">${data.message || 'Failed to load price history'}</td></tr>`;
            }
        })
        .catch(error => {
            console.error('Price history error:', error);
            tbody.innerHTML = `<tr><td colspan="9" class="px-4 py-12 text-center text-red-500 font-medium">Error: ${error.message}</td></tr>`;
        });
}

function renderPriceHistoryTable(data, totals = null) {
    const tbody = document.getElementById('priceHistoryTableBody');

    if (data.length === 0) {
        tbody.innerHTML = '<tr><td colspan="9" class="px-4 py-12 text-center text-gray-400">No purchase order found</td></tr>';
        updatePriceHistoryTotals([], totals);
        return;
    }

    let html = '';
    data.forEach((item, index) => {
        html += `
                    <tr class="hover:bg-blue-50 transition-colors">
                        <td class="px-2 py-2 text-left text-gray-700">${item.DocNo || '-'}</td>
                        <td class="px-2 py-2 text-left text-gray-700">${item.TRX_Date ? formatDateOnly(item.TRX_Date) : '-'}</td>
                        <td class="px-2 py-2 text-center text-gray-500 font-mono text-xs">${index + 1}</td>
                        <td class="px-2 py-2 text-left text-gray-700">${item.ItemCode || '-'}</td>
                        <td class="px-2 py-2 text-left text-gray-700">${item.ItemName || '-'}</td>
                        <td class="px-2 py-2 text-right text-blue-600 font-semibold">${formatNumber(item.ItemPrice)}</td>
                        <td class="px-2 py-2 text-right text-gray-900 font-medium">${formatNumber(item.QtyPO)}</td>
                        <td class="px-2 py-2 text-left text-gray-700">${item.Uom || 'PCS'}</td>
                        <td class="px-2 py-2 text-right text-green-600 font-semibold">${formatNumber(item.SubTotalFinal)}</td>
                        <td class="px-2 py-2 text-left text-gray-700">${item.Vendor || '-'}</td>
                    </tr>
                `;
    });


    tbody.innerHTML = html;
    updatePriceHistoryTotals(data, totals);
}

function updatePriceHistoryTotals(data, totals = null) {
    // Use backend totals if available, otherwise calculate from data
    let totalQty, totalAmount, totalItemPrice;

    if (totals && totals.totalPrice !== undefined && totals.totalSubTotal !== undefined) {
        // Backend already calculated totals, use them directly
        totalQty = data.reduce((sum, item) => sum + (parseFloat(item.QtyPO) || 0), 0);
        totalItemPrice = totals.totalPrice;
        totalAmount = totals.totalSubTotal;
    } else {
        // Fallback to frontend calculation
        totalQty = data.reduce((sum, item) => sum + (parseFloat(item.QtyPO) || 0), 0);
        totalItemPrice = data.reduce((sum, item) => sum + (parseFloat(item.ItemPrice) || 0), 0);
        totalAmount = data.reduce((sum, item) => sum + (parseFloat(item.SubTotalFinal) || 0), 0);
    }

    document.getElementById('priceHistoryCount').textContent = `${data.length} entries`;
    document.getElementById('totalQtyPO').textContent = formatNumber(totalQty);
    document.getElementById('totalItemPrice').textContent = formatNumber(totalItemPrice);
    document.getElementById('totalSubTotalFinal').textContent = formatNumber(totalAmount);
}

function searchPriceHistory() {
    const searchField = document.getElementById('priceHistorySearchField').value;
    const searchText = document.getElementById('priceHistorySearch').value.toLowerCase();

    if (!searchField || !searchText) {
        alert('Please select a field and enter search text');
        return;
    }

    const filtered = priceHistoryData.filter(item => {
        const fieldValue = item[searchField];
        return fieldValue && fieldValue.toString().toLowerCase().includes(searchText);
    });

    renderPriceHistoryTable(filtered, priceHistoryTotals);
}

function clearPriceHistorySearch() {
    document.getElementById('priceHistorySearchField').value = '';
    document.getElementById('priceHistorySearch').value = '';
    renderPriceHistoryTable(priceHistoryData, priceHistoryTotals);
}

function closePriceHistoryModal() {
    document.getElementById('priceHistoryModal').style.display = 'none';
    ModalHistory.removeFromStack('priceHistoryModal');
    document.getElementById('priceHistorySearchField').value = '';
    document.getElementById('priceHistorySearch').value = '';
    priceHistoryData = [];
}

// Close price history modal when clicking outside
document.getElementById('priceHistoryModal')?.addEventListener('click', function (e) {
    if (e.target === this) {
        closePriceHistoryModal();
    }
});

// Expose close functions to window for ModalHistoryManager
window.closeStockCardModal = closeStockCardModal;
window.closePriceHistoryModal = closePriceHistoryModal;

// Global fetch handler untuk 403 errors
const originalFetch = window.fetch;
window.fetch = function (...args) {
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
