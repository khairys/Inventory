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
document.addEventListener('DOMContentLoaded', function() {
            const deptSelect = document.getElementById('department');
            const dateFrom = document.getElementById('dateFrom');
            const dateTo = document.getElementById('dateTo');
            
            // Load initial data
            loadStockData();
            
            // Auto-reload on filter changes
            dateFrom.addEventListener('change', validateAndLoadData);
            dateTo.addEventListener('change', validateAndLoadData);
            deptSelect.addEventListener('change', loadStockData);
        });
        
        // Validate date range and load data
        function validateAndLoadData() {
            const dateFrom = document.getElementById('dateFrom').value;
            const dateTo = document.getElementById('dateTo').value;
            
            if (dateFrom && dateTo) {
                const fromDate = new Date(dateFrom);
                const toDate = new Date(dateTo);
                
                if (fromDate > toDate) {
                    alert('Error: "From Date" cannot be greater than "To Date"');
                    // Reset dateTo to dateFrom
                    document.getElementById('dateTo').value = dateFrom;
                    return;
                }
            }
            
            loadStockData();
        }
        
        // Load stock data
        function loadStockData() {
            const dateFrom = document.getElementById('dateFrom').value;
            const dateTo = document.getElementById('dateTo').value;
            const department = document.getElementById('department').value;
            
            // Show loading overlay
            document.getElementById('loadingOverlay').classList.remove('hidden');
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
                    // Hide loading overlay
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
        let currentStockCardItem = '';

        function showStockCard(itemCode, itemName) {
            currentStockCardItem = itemCode;

            const dateFrom = document.getElementById('dateFrom').value;
            const dateTo = document.getElementById('dateTo').value;

            // Update modal info details
            document.getElementById('stockCardItemCode').textContent = itemCode;
            document.getElementById('stockCardItemName').textContent = itemName;
            document.getElementById('stockCardItemName').setAttribute('title', itemName);
            document.getElementById('stockCardPeriod').textContent = `${formatDateShort(dateFrom)} - ${formatDateShort(dateTo)}`;

            // Show modal
            document.getElementById('stockCardModal').style.display = 'flex';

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
            currentPriceHistoryItem = itemCode;
            const dateFrom = document.getElementById('dateFrom').value;
            const dateTo = document.getElementById('dateTo').value;
            
            // Update modal info details
            document.getElementById('priceHistoryItemCode').textContent = itemCode;
            document.getElementById('priceHistoryItemName').textContent = itemName;
            document.getElementById('priceHistoryItemName').setAttribute('title', itemName);
            
            // Show modal
            document.getElementById('priceHistoryModal').style.display = 'flex';
            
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
            document.getElementById('priceHistorySearchField').value = '';
            document.getElementById('priceHistorySearch').value = '';
            priceHistoryData = [];
        }

        // Close price history modal when clicking outside
        document.getElementById('priceHistoryModal')?.addEventListener('click', function(e) {
            if (e.target === this) {
                closePriceHistoryModal();
            }
        });
        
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

        // Export Stock Card to Excel
        function exportStockCard() {
            if (!stockCardData || stockCardData.length === 0) {
                alert('No data to export');
                return;
            }

            const itemCode = document.getElementById('stockCardItemCode').textContent;
            const itemName = document.getElementById('stockCardItemName').textContent;
            const period = document.getElementById('stockCardPeriod').textContent;
            const totalIn = document.getElementById('totalQtyIn').textContent.replace(/,/g, '');
            const totalOut = document.getElementById('totalQtyOut').textContent.replace(/,/g, '');

            // Prepare data for Excel
            const excelData = [];
            
            // Add header information
            excelData.push(['Stock Card Report']);
            excelData.push(['Item Code:', itemCode]);
            excelData.push(['Item Name:', itemName]);
            excelData.push(['Period:', period]);
            excelData.push(['Export Date:', new Date().toLocaleString()]);
            excelData.push([]); // Empty row
            
            // Add table headers
            excelData.push(['Doc No', 'Doc Date', 'Qty IN', 'Qty OUT', 'Balance', 'Cut Off In', 'Cut Off Out']);
            
            // Add data rows
            stockCardData.forEach(item => {
                const docNo = item.DocNo || '-';
                const docDate = item.TglEntry ? formatDateOnly(item.TglEntry) : (item.DocDate ? formatDateOnly(item.DocDate) : '-');
                const qtyIn = item.QtyIN || item.QtyIn || 0;
                const qtyOut = item.QtyOUT || item.QtyOut || 0;
                const balance = item.Balance || 0;
                const cutOffIn = item.CutOffIn || '-';
                const cutOffOut = item.CutOffOut || '-';
                
                excelData.push([docNo, docDate, qtyIn, qtyOut, balance, cutOffIn, cutOffOut]);
            });
            
            // Add totals
            excelData.push([]);
            excelData.push(['TOTAL', '', totalIn, totalOut, '', '', '']);
            
            // Create workbook and worksheet
            const ws = XLSX.utils.aoa_to_sheet(excelData);
            const wb = XLSX.utils.book_new();
            XLSX.utils.book_append_sheet(wb, ws, 'Stock Card');
            
            // Generate and download Excel file
            XLSX.writeFile(wb, `Stock_Card_${itemCode}_${new Date().toISOString().split('T')[0]}.xlsx`);
        }

        // Export Price History to Excel
        function exportPriceHistory() {
            if (!priceHistoryData || priceHistoryData.length === 0) {
                alert('No data to export');
                return;
            }

            const itemCode = document.getElementById('priceHistoryItemCode').textContent;
            const itemName = document.getElementById('priceHistoryItemName').textContent;
            const totalQty = document.getElementById('totalQtyPO').textContent.replace(/,/g, '');
            const totalPrice = document.getElementById('totalItemPrice').textContent.replace(/,/g, '');
            const totalAmount = document.getElementById('totalSubTotalFinal').textContent.replace(/,/g, '');

            // Prepare data for Excel
            const excelData = [];
            
            // Add header information
            excelData.push(['Price History Report']);
            excelData.push(['Item Code:', itemCode]);
            excelData.push(['Item Name:', itemName]);
            excelData.push(['Export Date:', new Date().toLocaleString()]);
            excelData.push([]); // Empty row
            
            // Add table headers
            excelData.push(['Doc No', 'TRX Date', 'Item Code', 'Item Name', 'Item Price', 'Qty PO', 'UOM', 'Sub Total Final', 'Vendor']);
            
            // Add data rows
            priceHistoryData.forEach(item => {
                const docNo = item.DocNo || '-';
                const trxDate = item.TRX_Date ? formatDateOnly(item.TRX_Date) : '-';
                const itmCode = item.ItemCode || '-';
                const itmName = item.ItemName || '-';
                const itemPrice = item.ItemPrice || 0;
                const qtyPO = item.QtyPO || 0;
                const uom = item.Uom || 'PCS';
                const subTotal = item.SubTotalFinal || 0;
                const vendor = item.Vendor || '-';
                
                excelData.push([docNo, trxDate, itmCode, itmName, itemPrice, qtyPO, uom, subTotal, vendor]);
            });
            
            // Add totals
            excelData.push([]);
            excelData.push(['TOTAL', '', '', '', totalPrice, totalQty, '', totalAmount, '']);
            
            // Create workbook and worksheet
            const ws = XLSX.utils.aoa_to_sheet(excelData);
            const wb = XLSX.utils.book_new();
            XLSX.utils.book_append_sheet(wb, ws, 'Price History');
            
            // Generate and download Excel file
            XLSX.writeFile(wb, `Price_History_${itemCode}_${new Date().toISOString().split('T')[0]}.xlsx`);
        }

        // Make functions globally accessible
        window.exportStockCard = exportStockCard;
        window.exportPriceHistory = exportPriceHistory;

